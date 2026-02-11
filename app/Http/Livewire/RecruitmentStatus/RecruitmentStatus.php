<?php

namespace App\Http\Livewire\RecruitmentStatus;

use Livewire\Component;

use App\Models\RecruitmentStatus as RS;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\AuditController as AC;
use App\Http\Controllers\GeneralController as GC;
use Auth;
use Illuminate\Validation\ValidationException;

class RecruitmentStatus extends Component
{
    public $status;
    public $color, $description;
    public $listeners = [];
    public $via_item = null;

    protected function rules()
    {
        $all_data = RS::where('active_status', 1)->get();
        return [
            'status' => [
                'required',
                'string',
                'min:1',
                'max:100',
                function ($attribute, $value, $fail) use ($all_data) {
                    foreach ($all_data as $field_value) {
                        if (strtolower($field_value->status) == strtolower($value)) {
                            $fail("This Recruitment Status Already Exist");
                            break;
                        }
                    }
                },
            ],
            'color' => 'required|string|min:1|max:100|unique:recruitment_statuses,color',
            'description' => 'nullable|string|min:0|max:255',
        ];
    }

    public function messages()
    {
        return [
            'status.required' => 'The field "Recruitment Status:" is Required',
            'status.unique' => 'The field "Recruitment Status:" must be unique',
            'status.min' => 'The field "Recruitment Status:" must be at least 1 character',
            'status.max' => 'The field "Recruitment Status:" must not exceed 100 characters',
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
            $recruitment_status = new RS();

            $similarity_percentage = GC::compare_strings(strtoupper($this->status), 'recruitment_statuses', 'status');

            if ($similarity_percentage !== false && $similarity_percentage >= 95) {
                session()->flash('already_exist', '<i>"' . strtoupper($this->status) . '"</i> Already Exists or has Similar Data in the List.');
                return redirect('/recruitment-statuses');
            }

            $recruitment_status->status = $this->status;
            $recruitment_status->color = $this->color;
            $recruitment_status->description = $this->description;
            $recruitment_status->active_status = true;
            $recruitment_status->deleted_status = false;
            $recruitment_status->encoded_by_id = Auth::id();
            $recruitment_status->save();

            // create log for the data
            $log_entry = [
                'Create',
                'Recruitment Status',
                '',
                $recruitment_status,
            ];
            AC::logEntry($log_entry);

            if ($this->via_item == 'item') {
                session()->flash('success_two', 'New Recruitment Status Succesfully Created!');
                return redirect('/recruitment-statuses');
            }
            session()->flash('success', 'New Recruitment Status Succesfully Created!');
            return redirect('/recruitment-statuses');

        }catch (ValidationException $e) {

            // Validation failed, handle the error
            session()->flash('failed', 'Failed to Create New Recruitment Status!');
            return redirect('/recruitment-statuses');
        }
    }

    public function render()
    {
        return view('livewire.recruitment-status.recruitment-status');
    }
}
