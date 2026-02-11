<?php

namespace App\Http\Livewire\HiringManager;

use Livewire\Component;

use App\Models\HiringManager as HM;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\AuditController as AC;
use App\Http\Controllers\GeneralController as GC;
use Crypt;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class HiringManagerUpdate extends Component
{
    public $honorifics, $first_name, $middle_name, $last_name, $suffix;
    public $listeners = [];

    public $hiring_manager_id;

    protected function rules()
    {
        $all_data = HM::where('active_status', 1)->where('id', '!=', $this->hiring_manager_id)->get();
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

        $this->hiring_manager_id = $id;
        $hiring_manager = HM::findorfail($id);

        $this->honorifics = $hiring_manager->honorifics;
        $this->first_name = $hiring_manager->first_name;
        $this->middle_name = $hiring_manager->middle_name;
        $this->last_name = $hiring_manager->last_name;
        $this->suffix = $hiring_manager->suffix;

    }

    public function editRecord()
    {

        // test if validator fails
        try{
            // validate inputs here
            $this->validate();

            // edit record in the database
            $hiring_manager = HM::findorfail($this->hiring_manager_id);
            $hiring_manager_old = HM::findorfail($this->hiring_manager_id);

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
                'Update',
                'Hiring Managers',
                $hiring_manager_old,
                $hiring_manager,
            ];
            AC::logEntry($log_entry);

            // display success message to user
            session()->flash('success', 'Hiring Manager Succesfully Updated!');

            return redirect('/hiring-managers/list')->with('success', 'New Hiring Manager Succesfully Updated!');

        }catch (ValidationException $e) {

            // Validation failed, handle the error
            session()->flash('failed', 'Failed to Update Hiring Manager!');
            return redirect('/hiring-managers/list')->with('failed', 'Failed to Update Hiring Manager!');
        }
    }

    public function render()
    {
        return view('livewire.hiring-manager.hiring-manager-update');
    }
}
