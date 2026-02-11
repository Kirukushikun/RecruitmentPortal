<?php

namespace App\Http\Livewire\Location;

use Livewire\Component;

use App\Models\Location as LC;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\AuditController as AC;
use App\Http\Controllers\GeneralController as GC;
use Illuminate\Validation\ValidationException;

class Location extends Component
{
    public $location;
    public $abbreviation;
    public $listeners = [];

    protected function rules()
    {
        $all_data = LC::where('active_status', 1)->get();
        return [
            'location' => [
                'required',
                'string',
                'min:0',
                'max:100',
                function ($attribute, $value, $fail) use ($all_data) {
                    foreach ($all_data as $field_value) {
                        if (strtolower($field_value->location) == strtolower($value)) {
                            $fail("This Location Division Already Exist");
                            break;
                        }
                    }
                },
            ],
            'abbreviation' => 'required|string|min:0|max:255',
        ];
    }

    public function messages()
    {
        return [
            'location.required' => 'The field "Location:" is Required',
            'abbreviation.required' => 'The field "Location Code:" is Required',
        ];
    }

    public function mount($formData = null)
    {
        // call functionCreateNewRecord
        $this->listeners=  ['createNewRecord'];
    }

    public function createNewRecord()
    {

        // test if validator fails
        try{
            // validate inputs here
            $this->validate();

            // create new record in the database
            $location = new LC();

            $similarity_percentage = GC::compare_strings(strtoupper($this->location),'locations','location');

            if ($similarity_percentage !== false && $similarity_percentage >= 95) {
                session()->flash('already_exist', '<i>"' . strtoupper($this->location) . '"</i> Already Exists or has Similar Data in the List.');
                return redirect('/department');
            }

            $location->location = $this->location;
            $location->abbreviation = $this->abbreviation;
            $location->active_status = true;
            $location->deleted_status = false;
            $location->save();
            // create log for the data
            $log_entry = [
                'Create',
                'Department Division',
                '',
                $location,
            ];
            AC::logEntry($log_entry);

            // display success message to user
            session()->flash('success', 'New Location Succesfully Created!');
            return redirect('/location');

        }catch (ValidationException $e) {

            // Validation failed, handle the error
            session()->flash('failed', 'Failed to Create Location!');
            return redirect('/location');
        }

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

    public function render()
    {
        return view('livewire.location.location');
    }
}
