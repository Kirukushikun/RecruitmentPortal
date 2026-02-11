<?php

namespace App\Http\Livewire\JobVacancy;

use Livewire\Component;

use App\Models\ApplicantData as AD;
use App\Models\JobVacancy as JV;
use App\Models\JobTitle as JT;
use App\Models\HiringManager as HM;
use App\Models\RecruitmentStatus as RST;
use App\Models\JobVacancyTrackerStatus as VTS;
use App\Models\DepartmentDivision as DD;
use App\Models\Location as LC;
use App\Models\Candidates as CND;
use App\Models\Category as CT;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\AuditController as AC;
use App\Http\Controllers\GeneralController as GC;
use Illuminate\Validation\ValidationException;
use Auth;

class JobVacancy extends Component
{
    public $job_title_id,
        $hiring_manager_id,
        $tracker_status_id,
        $department_id,
        $location_id;


    public $job_title_list,
        $hiring_manager_list,
        $tracker_status_list,
        $department_list;
    public $location_list;

    public $date_opened, $target_fill_date, $days_open, $remarks;

    public $deadline, $job_type, $job_level, $salary, $date_closed;

    public $urgent = false;
    public $hiring_multiple_candidates = false;
    public $listeners = [];
    public $via_item = null;

    protected function rules()
    {
        $rules = [

            'job_title_id' => 'required|integer|exists:job_titles,id',
            'hiring_manager_id' => 'required|integer|exists:hiring_managers,id',
            'department_id' => 'required|integer|exists:department_divisions,id',
            'date_opened' => 'required|date',
            'target_fill_date' => 'nullable|date',
            'days_open' => 'nullable|integer|min:0',
            'tracker_status_id' => 'nullable|integer|exists:job_vacancy_tracker_statuses,id',
            'remarks' => 'nullable|string|min:0',
            'location_id' => 'required|integer|exists:locations,id',
            'deadline' => 'nullable|date',
            'job_type' => 'nullable|string|max:255',
            'job_level' => 'nullable|string|max:255',
            'salary' => 'nullable|string|max:255',
            'date_closed' => 'nullable|date',
            'urgent' => 'boolean',
            'hiring_multiple_candidates' => 'boolean',

        ];
        return $rules;

    }

    public function messages()
    {
        $messages = [
            'job_title_id.required' => 'The field "Job Title:" is Required',
            'hiring_manager_id.required' => 'The field "Hiring Manager:" is Required',
            'department_id.required' => 'The field "Department:" is Required',
            'date_opened.required' => 'The field "Posting Date:" is Required',
            'date_opened.date' => 'The field "Posting Date:" must be a valid date',
            'remarks.string' => 'The field "Remarks:" must be a string',
            'remarks.min' => 'The field "Remarks:" must be at least 0 characters',
            'target_fill_date.date' => 'The field "Target Fill Date:" must be a valid date',
            'days_open.integer' => 'The field "Days Open:" must be an integer',
            'days_open.min' => 'The field "Days Open:" must be at least 0',
            'tracker_status_id.integer' => 'The field "Status:" must be an integer',
            'tracker_status_id.exists' => 'The selected "Status:" is invalid',
            'location_id.required' => 'The field "Location:" is Required',
            'location_id.integer' => 'The field "Location:" must be an integer',
            'location_id.exists' => 'The selected "Location:" is invalid',
            'deadline.date' => 'The field "Deadline:" must be a valid date',
            'job_type.string' => 'The field "Job Type:" must be a string',
            'job_type.max' => 'The field "Job Type:" must not exceed 255 characters',
            'job_level.string' => 'The field "Job Level:" must be a string',
            'job_level.max' => 'The field "Job Level:" must not exceed 255 characters',
            'salary.string' => 'The field "Salary:" must be a string',
            'salary.max' => 'The field "Salary:" must not exceed 255 characters',
            'date_closed.date' => 'The field "Date Closed:" must be a valid date',
            'urgent.boolean' => 'The field "Urgent:" must be a boolean value',
            'hiring_multiple_candidates.boolean' => 'The field "Hiring Multiple Candidates:" must be a boolean value',


        ];
        return $messages;
    }

    public function mount($formData = null)
    {
        // call functionCreateNewRecord
        $this->listeners=  ['createNewRecord'];
        $this->job_title_list = JT::where('active_status', 1)->get();
        $this->hiring_manager_list = HM::where('active_status', 1)->get();
        $this->tracker_status_list = VTS::where('active_status', 1)->get();
        $this->department_list = DD::where('active_status', 1)->get();
        $this->location_list = LC::where('active_status', 1)->get();
        $this->date_opened = now()->format('Y-m-d');
        $this->target_fill_date = null;
        $this->days_open = 0;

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
            $job_vacancy_tracker = new JV();

            $job_vacancy_tracker->job_title_id = $this->job_title_id;
            $job_vacancy_tracker->hiring_manager_id = $this->hiring_manager_id;
            $job_vacancy_tracker->department_id = $this->department_id;
            $job_vacancy_tracker->date_opened = $this->date_opened;
            $job_vacancy_tracker->target_fill_date = $this->target_fill_date;
            $job_vacancy_tracker->days_open = $this->days_open;
            $job_vacancy_tracker->location_id = $this->location_id;
            $job_vacancy_tracker->deadline = $this->deadline;
            $job_vacancy_tracker->job_type = $this->job_type;
            $job_vacancy_tracker->job_level = $this->job_level;
            $job_vacancy_tracker->salary = $this->salary;
            $job_vacancy_tracker->date_closed = $this->date_closed;
            $job_vacancy_tracker->urgent = $this->urgent;
            $job_vacancy_tracker->hiring_multiple_candidates = $this->hiring_multiple_candidates;

            $job_vacancy_tracker->tracker_status_id = $this->tracker_status_id; // default status is 'Open'
            $job_vacancy_tracker->remarks = $this->remarks;
            $job_vacancy_tracker->active_status = true;
            $job_vacancy_tracker->deleted_status = false;
            $job_vacancy_tracker->encoded_by_id = Auth::id();
            $job_vacancy_tracker->save();

            $applicant_data = new AD();

            $applicant_data->job_vacancy_id = $job_vacancy_tracker->id;
            $applicant_data->remarks = $this->remarks;
            $applicant_data->active_status = true;
            $applicant_data->deleted_status = false;
            $applicant_data->encoded_by_id = Auth::id();
            $applicant_data->save();

            // create log for the data
            $log_entry = [
                'Create',
                'Job Vacancy Tracker',
                '',
                $job_vacancy_tracker,
            ];
            AC::logEntry($log_entry);

            if ($this->via_item == 'item') {
                session()->flash('success_two', 'New Job Vacancy Tracker Succesfully Created!');
                return redirect('/job-vacancy');
            }
            session()->flash('success', 'New Job Vacancy Tracker Succesfully Created!');
            return redirect('/job-vacancy');

        }catch (ValidationException $e) {

            // Validation failed, handle the error
            session()->flash('failed', 'Failed to Create Job Vacancy Tracker!');
            return redirect('/job-vacancy');
        }
    }

    public function render()
    {
        return view('livewire.job-vacancy.job-vacancy');
    }
}
