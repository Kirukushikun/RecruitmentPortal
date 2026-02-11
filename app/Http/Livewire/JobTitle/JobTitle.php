<?php

namespace App\Http\Livewire\JobTitle;

use Livewire\Component;

use App\Models\JobTitle as JT;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\AuditController as AC;
use App\Http\Controllers\GeneralController as GC;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class JobTitle extends Component
{
    public $title;
    public $description;
    public $listeners = [];
    public $via_item = null;

    protected function rules()
    {
        $all_data = JT::where('active_status', 1)->get();
        return [
            'title' => [
                'required',
                'string',
                'min:1',
                'max:100',
                function ($attribute, $value, $fail) use ($all_data) {
                    foreach ($all_data as $field_value) {
                        if (strtolower($field_value->title) == strtolower($value)) {
                            $fail("This Job Title Already Exist");
                            break;
                        }
                    }
                },
            ],
            'description' => 'nullable|string|min:0|max:255',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'The field "Job Title:" is Required',
            'title.unique' => 'This Job Title Already Exist',
            'description.max' => 'The field "Description:" must not exceed 255 characters',
            'title.min' => 'The field "Job Title:" must be at least 1 character',
            'title.max' => 'The field "Job Title:" must not exceed 100 characters',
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
            $job_title = new JT();

            $similarity_percentage = GC::compare_strings(strtoupper($this->title), 'job_titles', 'title');

            if ($similarity_percentage !== false && $similarity_percentage >= 95) {
                session()->flash('already_exist', '<i>"' . strtoupper($this->title) . '"</i> Already Exists or has Similar Data in the List.');
                return redirect('/job-title');
            }

            $job_title->title = $this->title;
            $job_title->description = $this->description;
            $job_title->active_status = true;
            $job_title->deleted_status = false;
            $job_title->encoded_by_id = Auth::id();
            $job_title->save();

            // create log for the data
            $log_entry = [
                'Create',
                'Job Titles',
                '',
                $job_title,
            ];
            AC::logEntry($log_entry);

            if ($this->via_item == 'item') {
                session()->flash('success_two', 'New Job Title Succesfully Created!');
                redirect('/job-titles');
            }
            session()->flash('success', 'New Job Title Succesfully Created!');
            redirect('/job-titles');

        }catch (ValidationException $e) {

            // Validation failed, handle the error
            session()->flash('failed', 'Failed to Create Job Title!');
            redirect('/job-titles');
        }
    }

    public function render()
    {
        return view('livewire.job-title.job-title');
    }
}
