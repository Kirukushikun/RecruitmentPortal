<?php

namespace App\Http\Livewire\HiringManager;

use Livewire\Component;

use App\Models\HiringManager as HM;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\AuditController as AC;
use App\Http\Controllers\GeneralController as GC;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class HiringManager extends Component
{
    public $honorifics;
    public $first_name;
    public $middle_name;
    public $last_name;
    public $suffix;
    public $listeners = [];
    public $via_item = null;

    protected function rules()
    {
        $all_data = HM::where('active_status', 1)->get();
        return [
            'honorifics' => [
                'nullable',
                'string',
                'min:0',
                'max:255',
            ],
            'first_name' => [
                'required',
                'string',
                'min:1',
                'max:100',
            ],
            'middle_name' => [
                'nullable',
                'string',
                'min:0',
                'max:100',
            ],
            'last_name' => [
                'required',
                'string',
                'min:1',
                'max:100',
            ],
            'suffix' => [
                'nullable',
                'string',
                'min:0',
                'max:100',
            ],
        ];
    }

    public function messages()
    {
        return [
            'honorifics.max' => 'The field "Honorific:" must not exceed 255 characters',
            'first_name.required' => 'The field "First Name:" is Required',
            'first_name.min' => 'The field "First Name:" must be at least 1 character',
            'first_name.max' => 'The field "First Name:" must not exceed 100 characters',
            'middle_name.max' => 'The field "Middle Name:" must not exceed 100 characters',
            'last_name.required' => 'The field "Last Name:" is Required',
            'last_name.min' => 'The field "Last Name:" must be at least 1 character',
            'last_name.max' => 'The field "Last Name:" must not exceed 100 characters',
            'suffix.max' => 'The field "Suffix:" must not exceed 100 characters',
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
            $hiring_manager = new HM();

            $hiring_manager->honorifics = $this->honorifics;
            $hiring_manager->first_name = $this->first_name;
            $hiring_manager->middle_name = $this->middle_name;
            $hiring_manager->last_name = $this->last_name;
            $hiring_manager->suffix = $this->suffix;
            $hiring_manager->active_status = true;
            $hiring_manager->deleted_status = false;
            $hiring_manager->encoded_by_id = Auth::id();
            $hiring_manager->save();

            // create log for the data
            $log_entry = [
                'Create',
                'Job Titles',
                '',
                $hiring_manager,
            ];
            AC::logEntry($log_entry);

            if ($this->via_item == 'item') {
                session()->flash('success_two', 'New Hiring Manager Succesfully Created!');
                redirect('/hiring-managers');
            }
            session()->flash('success', 'New Hiring Manager Succesfully Created!');
            redirect('/hiring-managers');

        }catch (ValidationException $e) {

            // Validation failed, handle the error
            session()->flash('failed', 'Failed to Create Hiring Manager!');
            redirect('/hiring-managers');
        }
    }

    public function render()
    {
        return view('livewire.hiring-manager.hiring-manager');
    }
}
