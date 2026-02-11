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
use Illuminate\Support\Facades\Crypt;
use Auth;

class JobVacancyUpdate extends Component
{
    public $job_vacancy_id;

    public $job_title_id,
        $hiring_manager_id,
        $tracker_status_id,
        $department_id;

    public $job_title_list,
        $hiring_manager_list,
        $tracker_status_list,
        $department_list;
    public $location_list;

    public $date_opened, $target_fill_date, $days_open, $remarks;

    public $deadline, $job_type, $job_level, $salary, $date_closed;

    public $urgent = false;
    public $hiring_multiple_candidates = false;

    public $listeners = ['updateJobVacancy'];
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

        $this->job_vacancy_id = $id;
        $job_vacancy = JV::findorfail($id);
        $this->job_title_id = $job_vacancy->job_title_id;
        $this->hiring_manager_id = $job_vacancy->hiring_manager_id;
        $this->department_id = $job_vacancy->department_id;
        $this->date_opened = $job_vacancy->date_opened;
        $this->target_fill_date = $job_vacancy->target_fill_date;
        $this->days_open = $job_vacancy->days_open;
        $this->tracker_status_id = $job_vacancy->tracker_status_id;
        $this->remarks = $job_vacancy->remarks;
        $this->deadline = $job_vacancy->deadline;
        $this->job_type = $job_vacancy->job_type;
        $this->job_level = $job_vacancy->job_level;
        $this->salary = $job_vacancy->salary;
        $this->date_closed = $job_vacancy->date_closed;
        $this->urgent = $job_vacancy->urgent;
        $this->hiring_multiple_candidates = $job_vacancy->hiring_multiple_candidates;
        $this->location_id = $job_vacancy->location_id;

        // Load lists for dropdowns
        $this->job_title_list = JT::where('active_status', 1)->get();
        $this->hiring_manager_list = HM::where('active_status', 1)->get();
        $this->tracker_status_list = VTS::where('active_status', 1)->get();
        $this->department_list = DD::where('active_status', 1)->get();
        $this->location_list = LC::where('active_status', 1)->get();

    }

    public function editRecord()
    {
        // Validate inputs
        try {
            $this->validate();

            // Update the applicant data record
            $job_vacancy = JV::findorfail($this->job_vacancy_id);
            $job_vacancy_old = clone $job_vacancy; // Clone for logging

            $job_vacancy->job_title_id = $this->job_title_id;
            $job_vacancy->hiring_manager_id = $this->hiring_manager_id;
            $job_vacancy->department_id = $this->department_id;
            $job_vacancy->date_opened = $this->date_opened;
            $job_vacancy->remarks = $this->remarks;
            $job_vacancy->location_id = $this->location_id;
            $job_vacancy->deadline = $this->deadline;
            $job_vacancy->job_type = $this->job_type;
            $job_vacancy->job_level = $this->job_level;
            $job_vacancy->salary = $this->salary;
            $job_vacancy->date_closed = $this->date_closed;
            $job_vacancy->urgent = $this->urgent;
            $job_vacancy->hiring_multiple_candidates = $this->hiring_multiple_candidates;
            $job_vacancy->target_fill_date = $this->target_fill_date;
            $job_vacancy->days_open = $this->days_open;
            $job_vacancy->tracker_status_id = $this->tracker_status_id;
            $job_vacancy->active_status = true;
            $job_vacancy->deleted_status = false;
            $job_vacancy->encoded_by_id = Auth::id();
            $job_vacancy->save();

            // Log the update action
            $log_entry = [
                'Update',
                'Applicant Data',
                $job_vacancy_old,
                $job_vacancy,
            ];
            AC::logEntry($log_entry);

            // display success message to user
            session()->flash('success', 'Job Vacancy Successfully Updated!');

            return redirect()->route('job.vacancy.div.show', ['id' => Crypt::encryptString($job_vacancy->id)]);

        }catch (ValidationException $e) {

            // Validation failed, handle the error
            session()->flash('failed', 'Failed to Update Job Vacancy!');
            return redirect('/job-vacancy/list')->with('failed', 'Failed to Update Applicant Data!');
        }
    }

    /**
     * Render the component view
     *
     * @return \Illuminate\View\View
     */

    public function render()
    {
        return view('livewire.job-vacancy.job-vacancy-update');
    }
}
