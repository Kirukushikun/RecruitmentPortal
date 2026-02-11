<?php

namespace App\Http\Livewire\Public;

use App\Models\Candidates;
use App\Models\ApplicantData;
use App\Models\JobTitle as JT;
use App\Models\HiringManager as HM;
use App\Models\RecruitmentStages as RS;
use App\Models\RecruitmentStatus as RST;
use App\Models\DepartmentDivision as DD;
use Livewire\Component;
use Livewire\WithFileUploads;

class ApplicantForm extends Component
{
    use WithFileUploads;

    public $first_name, $last_name, $middle_name, $sex, $suffix, $email, $phone_number;
    public $job_title_id, $department_id, $hiring_manager_id;
    public $resume;

    public function mount()
    {
        $this->job_title_list = JT::where('active_status', 1)->get();
        $this->date_opened = now()->format('Y-m-d');
    }

    public function submit()
    {
        $this->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'job_title_id' => 'required',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:4096', // 2MB
        ]);

        $resumePath = $this->resume ? $this->resume->store('resumes', 'public') : null;

        $appData = ApplicantData::create([
            'job_title_id' => $this->job_title_id,
        ]);

        $candidate = Candidates::create([
            'applicant_data_id' => $appData->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'suffix' => $this->suffix,
            'application_date' => now(),
            'resume' => $resumePath,
            'recruitment_stage_id' => 1, // default stage
            'recruitment_status_id' => 1, // default status
            'encoded_by_id' => 1,
        ]);

        return redirect()->route('applicant.form', ['id' => $candidate->id]);
    }

    public function render()
    {
        return view('livewire.public.applicant-form');
    }
}

