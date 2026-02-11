<?php

namespace App\Http\Livewire\JobTitle;

use Livewire\Component;

use App\Models\JobTitle as JT;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\AuditController as AC;
use App\Http\Controllers\GeneralController as GC;
use Crypt;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class JobTitleUpdate extends Component
{
    public $title;
    public $description;
    public $listeners = [];

    public $job_title_id;

    protected function rules()
    {
        $all_data = JT::where('active_status', 1)->where('id', '!=', $this->job_title_id)->get();
        return [
            'title' => [
                'required',
                'string',
                'min:0',
                'max:100',
                function ($attribute, $value, $fail) use ($all_data) {
                    foreach ($all_data as $field_value) {
                        if (strtolower($field_value->title) == strtolower($value)) {
                            $fail("This Job Title Name Already Exist");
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

        $this->job_title_id = $id;
        $job_title = JT::findorfail($id);
        $this->title = $job_title->title;
        $this->description = $job_title->description;
    }

    public function editRecord()
    {

        // test if validator fails
        try{
            // validate inputs here
            $this->validate();

            // edit record in the database
            $job_title = JT::findorfail($this->job_title_id);
            $job_title_old = JT::findorfail($this->job_title_id);

            $similarity_percentage = GC::compare_strings(strtoupper($this->title), 'job_titles', 'title', $job_title->id);

            if ($similarity_percentage !== false && $similarity_percentage >= 95) {
                session()->flash('already_exist', '<i>"' . strtoupper($this->title) . '"</i> Already Exists or has Similar Data in the List.');
                return redirect()->route('job.title.div.show', ['id' => Crypt::encryptString($job_title->id)]);
            }

            $job_title->title = $this->title;
            $job_title->description = $this->description;
            $job_title->active_status = true;
            $job_title->deleted_status = false;
            $job_title->encoded_by_id = Auth::id();

            $job_title->save();
            // create log for the data
            $log_entry = [
                'Update',
                'Job Titles',
                $job_title_old,
                $job_title,
            ];
            AC::logEntry($log_entry);

            // display success message to user
            session()->flash('success', 'Job Title Succesfully Updated!');

            return redirect('/job-titles/list')->with('success', 'New Job Title Succesfully Updated!');

        }catch (ValidationException $e) {

            // Validation failed, handle the error
            session()->flash('failed', 'Failed to Update Job Title!');
            return redirect('/job-titles/list')->with('failed', 'Failed to Update Job Title!');
        }
    }

    public function render()
    {
        return view('livewire.job-title.job-title-update');
    }
}
