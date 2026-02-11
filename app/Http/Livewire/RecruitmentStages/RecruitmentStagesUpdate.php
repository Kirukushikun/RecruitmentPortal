<?php

namespace App\Http\Livewire\RecruitmentStages;

use Livewire\Component;
use App\Models\RecruitmentStages as RS;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\AuditController as AC;
use App\Http\Controllers\GeneralController as GC;
use Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Crypt;

class RecruitmentStagesUpdate extends Component
{
    public $stage, $color, $description, $recruitment_stage_id;
    public $listeners = ['updateRecruitmentStages'];
    public $via_item = null;

    protected function rules()
    {
        $all_data = RS::where('active_status', 1)->where('id', '!=', $this->recruitment_stage_id)->get();
        return [
            'stage' => [
                'required',
                'string',
                'min:1',
                'max:100',
                function ($attribute, $value, $fail) use ($all_data) {
                    foreach ($all_data as $field_value) {
                        if (strtolower($field_value->stage) == strtolower($value)) {
                            $fail("This Recruitment Stage Already Exist");
                            break;
                        }
                    }
                },
            ],
            'color' => 'required|string|min:1|max:100|unique:recruitment_statuses,color,' . $this->recruitment_stage_id,
            'description' => 'nullable|string|min:1|max:255',
        ];
    }

    public function messages()
    {
        return [
            'stage.required' => 'The field "Recruitment Stage:" is Required',
            'stage.unique' => 'This Recruitment Stage Already Exist',
            'stage.min' => 'The field "Recruitment Stage:" must be at least 1 character',
            'stage.max' => 'The field "Recruitment Stage:" must not exceed 100 characters',
            'color.required' => 'The field "Color:" is Required',
            'color.unique' => 'The field "Color:" must be unique',
            'color.min' => 'The field "Color:" must be at least 1 character',
            'color.max' => 'The field "Color:" must not exceed 100 characters',
            'description.max' => 'The field "Description:" must not exceed 255 characters',
        ];
    }

    /**
     * Real-time Validation
     * updated
     * @param   $propertyName
     * @return  void
     */
    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function mount($id)
    {
        // call functionCreateNewRecord
        $this->listeners = ['editRecord'];

        $this->recruitment_stage_id = $id;
        $stage = RS::findorfail($id);
        $this->stage = $stage->stage;
        $this->color = $stage->color;
        $this->description = $stage->description;
    }

    public function editRecord()
    {

        // test if validator fails
        try{
            // validate inputs here
            $this->validate();

            // edit record in the database
            $stage = RS::findorfail($this->recruitment_stage_id);
            $stage_old = RS::findorfail($this->recruitment_stage_id);

            $similarity_percentage = GC::compare_strings(strtoupper($this->stage), 'recruitment_stages', 'stage', $stage->id);

            if ($similarity_percentage !== false && $similarity_percentage >= 95) {
                session()->flash('already_exist', '<i>"' . strtoupper($this->stage) . '"</i> Already Exists or has Similar Data in the List.');
                return redirect()->route('recruitment.stage.div.show', ['id' => Crypt::encryptString($stage->id)]);
            }

            $stage->stage = $this->stage;
            $stage->color = $this->color;
            $stage->description = $this->description;
            $stage->active_status = true;
            $stage->deleted_status = false;
            $stage->encoded_by_id = Auth::id();

            $stage->save();
            // create log for the data
            $log_entry = [
                'Update',
                'Recruitment Stages',
                $stage_old,
                $stage,
            ];
            AC::logEntry($log_entry);

            // display success message to user
            session()->flash('success', 'Recruitment Stage Successfully Updated!');

            return redirect()->route('recruitment.stage.div.show', ['id' => Crypt::encryptString($stage->id)]);

        }catch (ValidationException $e) {

            // Validation failed, handle the error
            session()->flash('failed', 'Failed to Update Recruitment Stage!');
            return redirect('/recruitment-stages/list')->with('failed', 'Failed to Update Recruitment Stage!');
        }
    }

    public function render()
    {
        return view('livewire.recruitment-stages.recruitment-stages-update');
    }
}
