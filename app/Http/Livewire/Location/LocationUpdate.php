<?php

namespace App\Http\Livewire\Location;

use Livewire\Component;

use App\Models\Location as LC;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\AuditController as AC;
use App\Http\Controllers\GeneralController as GC;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\ValidationException;

class LocationUpdate extends Component
{
    public $location;
    public $abbreviation;
    public $listeners = [];

    public $location_id;


    protected function rules()
    {
        $all_data = LC::where('active_status', 1)->where('id', '!=', $this->location_id)->get();
        return [
            'location' => [
                'required',
                'string',
                'min:0',
                'max:100',
                function ($attribute, $value, $fail) use ($all_data) {
                    foreach ($all_data as $field_value) {
                        if (strtolower($field_value->location) == strtolower($value)) {
                            $fail("This Location Already Exist");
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
            'location.unique' => 'This Location Already Exist',
            'abbreviation.required' => 'The field "Location Code:" is Required',
        ];
    }

    public function mount($id)
    {
        // call functioneditRecord
        $this->listeners = ['editRecord'];

        $this->location_id = $id;

        $location = LC::findOrFail($id);
        $this->location = $location->location;
        $this->abbreviation = $location->abbreviation;
    }

    public function editRecord()
    {

        // test if validator fails
        try{
            // validate inputs here
            $this->validate();

            // create new record in the database
            $location = LC::findOrFail($this->location_id);
            $location_old = $location;
            $similarity_percentage = GC::compare_strings(strtoupper($this->location), 'locations', 'location', $this->location_id);

            if ($similarity_percentage !== false && $similarity_percentage >= 95) {
                session()->flash('already_exist', '<i>"' . strtoupper($this->location) . '"</i> Already Exists or has Similar Data in the List.');
                return redirect()->route('dept.div.show', ['id' => Crypt::encryptString($this->location_id)]);
            }

            $location->location = $this->location;
            $location->abbreviation = $this->abbreviation;
            $location->active_status = true;
            $location->deleted_status = false;

            $location->save();
            // create log for the data
            $log_entry = [
                'Update',
                'Location',
                $location_old,
                $location,
            ];
            AC::logEntry($log_entry);

            // display success message to user
            session()->flash('success', 'Location Succesfully Updated!');
            return redirect('/location/list');

        }catch (ValidationException $e) {

            // Validation failed, handle the error
            session()->flash('failed', 'Failed to Update Location!');
            return redirect('/location/list');
        }

    }

    public function render()
    {
        return view('livewire.location.location-update');
    }
}
