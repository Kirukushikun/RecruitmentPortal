<?php

namespace App\Http\Livewire\JobVacancyTrackerStatus;

use Livewire\Component;
use App\Models\JobVacancyTrackerStatus as JS;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\AuditController as AC;
use App\Http\Controllers\GeneralController as GC;
use Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Crypt;

class JobVacancyTrackerStatusUpdate extends Component
{
    public $status, $color, $description, $job_vacancy_tracker_status_id;
    public $listeners = [];
    public $via_item = null;

    protected function rules()
    {
        $all_data = JS::where('active_status', 1)->where('id', '!=', $this->job_vacancy_tracker_status_id)->get();
        return [
            'status' => [
                'required',
                'string',
                'min:1',
                'max:100',
                function ($attribute, $value, $fail) use ($all_data) {
                    foreach ($all_data as $field_value) {
                        if (strtolower($field_value->status) == strtolower($value)) {
                            $fail("This Job Vacancy Tracker Status Already Exist");
                            break;
                        }
                    }
                },
            ],
            'color' => 'required|string|min:1|max:100|unique:recruitment_statuses,color,' . $this->job_vacancy_tracker_status_id,
            'description' => 'nullable|string|min:0|max:255',
        ];
    }

    public function messages()
    {
        return [
            'status.required' => 'The field "Job Vacancy Tracker Status:" is Required',
            'status.unique' => 'The field "Job Vacancy Tracker Status:" must be unique',
            'status.min' => 'The field "Job Vacancy Tracker Status:" must be at least 1 character',
            'status.max' => 'The field "Job Vacancy Tracker Status:" must not exceed 100 characters',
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

        $this->job_vacancy_tracker_status_id = $id;
        $job_vacancy_tracker_status = JS::findorfail($id);
        $this->status = $job_vacancy_tracker_status->status;
        $this->color = $job_vacancy_tracker_status->color;
        $this->description = $job_vacancy_tracker_status->description;
    }

    public function editRecord()
    {

        // test if validator fails
        try{
            // validate inputs here
            $this->validate();

            // edit record in the database
            $job_vacancy_tracker_status = JS::findorfail($this->job_vacancy_tracker_status_id);
            $job_vacancy_tracker_status_old = JS::findorfail($this->job_vacancy_tracker_status_id);

            $similarity_percentage = GC::compare_strings(strtoupper($this->status), 'job_vacancy_tracker_statuses', 'status', $job_vacancy_tracker_status->id);

            if ($similarity_percentage !== false && $similarity_percentage >= 95) {
                session()->flash('already_exist', '<i>"' . strtoupper($this->status) . '"</i> Already Exists or has Similar Data in the List.');
                return redirect()->route('job.vacancy.tracker.status.div.show', ['id' => Crypt::encryptString($job_vacancy_tracker_status->id)]);
            }

            $job_vacancy_tracker_status->status = $this->status;
            $job_vacancy_tracker_status->color = $this->color;
            $job_vacancy_tracker_status->description = $this->description;
            $job_vacancy_tracker_status->active_status = true;
            $job_vacancy_tracker_status->deleted_status = false;
            $job_vacancy_tracker_status->encoded_by_id = Auth::id();

            $job_vacancy_tracker_status->save();
            // create log for the data
            $log_entry = [
                'Update',
                'Job Vacancy Tracker Status',
                $job_vacancy_tracker_status_old,
                $job_vacancy_tracker_status,
            ];
            AC::logEntry($log_entry);

            // display success message to user
            session()->flash('success', 'Job Vacancy Tracker Status Successfully Updated!');

            return redirect()->route('job.vacancy.tracker.status.div.show', ['id' => Crypt::encryptString($job_vacancy_tracker_status->id)]);

        }catch (ValidationException $e) {

            // Validation failed, handle the error
            session()->flash('failed', 'Failed to Update Job Vacancy Tracker Status!');
            return redirect('/job-vacancy-tracker-status/list')->with('failed', 'Failed to Update Job Vacancy Tracker Status!');
        }
    }

    public function render()
    {
        return view('livewire.job-vacancy-tracker-status.job-vacancy-tracker-status-update');
    }
}
