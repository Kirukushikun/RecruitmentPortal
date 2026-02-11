<?php

namespace App\Http\Livewire\RecruitmentStages;

use Livewire\Component;

use App\Models\RecruitmentStages as RS;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\AuditController as AC;
use App\Http\Controllers\GeneralController as GC;
use Auth;
use Illuminate\Validation\ValidationException;

class RecruitmentStages extends Component
{
    public $stage;
    public $color, $description;
    public $listeners = [];
    public $via_item = null;

    protected function rules()
    {
        $all_data = RS::where('active_status', 1)->get();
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
            'color' => 'required|string|min:1|max:100|unique:recruitment_stages,color',
            'description' => 'nullable|string|min:0|max:255',
        ];
    }

    public function messages()
    {
        return [
            'stage.required' => 'The field "Recruitment Stage:" is Required',
            'stage.unique' => 'The field "Recruitment Stage:" must be unique',
            'stage.min' => 'The field "Recruitment Stage:" must be at least 1 character',
            'stage.max' => 'The field "Recruitment Stage:" must not exceed 100 characters',
            'color.required' => 'The field "Color:" is Required',
            'color.unique' => 'The field "Color:" must be unique',
            'color.min' => 'The field "Color:" must be at least 1 character',
            'color.max' => 'The field "Color:" must not exceed 100 characters',
            'description.max' => 'The field "Description:" must not exceed 255 characters',
        ];
    }

    public function mount($formData = null)
    {
        // call functionCreateNewRecord
        $this->listeners=  ['createNewRecord'];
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

    public function createNewRecord()
    {

        // test if validator fails
        try{
            // validate inputs here
            $this->validate();

            // create new record in the database
            $recruitment_stage = new RS();

            $similarity_percentage = GC::compare_strings(strtoupper($this->stage), 'recruitment_stages', 'stage');

            if ($similarity_percentage !== false && $similarity_percentage >= 95) {
                session()->flash('already_exist', '<i>"' . strtoupper($this->stage) . '"</i> Already Exists or has Similar Data in the List.');
                return redirect('/recruitment-stages');
            }

            $recruitment_stage->stage = $this->stage;
            $recruitment_stage->color = $this->color;
            $recruitment_stage->description = $this->description;
            $recruitment_stage->active_status = true;
            $recruitment_stage->deleted_status = false;
            $recruitment_stage->encoded_by_id = Auth::id();
            $recruitment_stage->save();

            // create log for the data
            $log_entry = [
                'Create',
                'Recruitment Stages',
                '',
                $recruitment_stage,
            ];
            AC::logEntry($log_entry);

            if ($this->via_item == 'item') {
                session()->flash('success_two', 'New Recruitment Stages Succesfully Created!');
                return redirect('/recruitment-stages');
            }
            session()->flash('success', 'New Recruitment Stages Succesfully Created!');
            return redirect('/recruitment-stages');

        }catch (ValidationException $e) {

            // Validation failed, handle the error
            session()->flash('failed', 'Failed to Create New Recruitment Stages!');
            return redirect('/recruitment-stages');
        }
    }
    public function render()
    {
        return view('livewire.recruitment-stages.recruitment-stages');
    }
}
