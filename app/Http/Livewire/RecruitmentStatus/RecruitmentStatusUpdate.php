<?php

namespace App\Http\Livewire\RecruitmentStatus;

use Livewire\Component;
use App\Models\RecruitmentStatus as RS;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\AuditController as AC;
use App\Http\Controllers\GeneralController as GC;
use Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Crypt;


class RecruitmentStatusUpdate extends Component
{
    public $status, $color, $description, $recruitment_status_id;
    public $listeners = ['updateRecruitmentStatus'];
    public $via_item = null;

    protected function rules()
    {
        $all_data = RS::where('active_status', 1)->where('id', '!=', $this->recruitment_status_id)->get();
        return [
            'status' => [
                'required',
                'string',
                'min:1',
                'max:100',
                function ($attribute, $value, $fail) use ($all_data) {
                    foreach ($all_data as $field_value) {
                        if (strtolower($field_value->category_name) == strtolower($value)) {
                            $fail("This Recruitment Status Already Exist");
                            break;
                        }
                    }
                },
            ],
            'color' => 'required|string|min:1|max:100|unique:recruitment_statuses,color,' . $this->recruitment_status_id,
            'description' => 'nullable|string|min:1|max:255',
        ];
    }

    public function messages()
    {
        return [
            'status.required' => 'The field "Recruitment Status:" is Required',
            'status.unique' => 'This Recruitment Status Already Exist',
            'status.min' => 'The field "Recruitment Status:" must be at least 1 character',
            'status.max' => 'The field "Recruitment Status:" must not exceed 100 characters',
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

        $this->recruitment_status_id = $id;
        $status = RS::findorfail($id);
        $this->status = $status->status;
        $this->color = $status->color;
        $this->description = $status->description;
    }

    public function editRecord()
    {

        // test if validator fails
        try{
            // validate inputs here
            $this->validate();

            // edit record in the database
            $status = RS::findorfail($this->recruitment_status_id);
            $status_old = RS::findorfail($this->recruitment_status_id);

            $similarity_percentage = GC::compare_strings(strtoupper($this->status), 'recruitment_statuses', 'status', $status->id);

            if ($similarity_percentage !== false && $similarity_percentage >= 95) {
                session()->flash('already_exist', '<i>"' . strtoupper($this->status) . '"</i> Already Exists or has Similar Data in the List.');
                return redirect()->route('recruitment.status.div.show', ['id' => Crypt::encryptString($status->id)]);
            }

            $status->status = $this->status;
            $status->color = $this->color;
            $status->description = $this->description;
            $status->active_status = true;
            $status->deleted_status = false;
            $status->encoded_by_id = Auth::id();

            $status->save();
            // create log for the data
            $log_entry = [
                'Update',
                'Recruitment Status',
                $status_old,
                $status,
            ];
            AC::logEntry($log_entry);

            // display success message to user
            session()->flash('success', 'Recruitment Status Successfully Updated!');

            return redirect()->route('recruitment.status.div.show', ['id' => Crypt::encryptString($status->id)]);

        }catch (ValidationException $e) {

            // Validation failed, handle the error
            session()->flash('failed', 'Failed to Update Recruitment Status!');
            return redirect('/recruitment-status/list')->with('failed', 'Failed to Update Recruitment Status!');
        }
    }

    public function render()
    {
        return view('livewire.recruitment-status.recruitment-status-update');
    }
}
