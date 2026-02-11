<?php

namespace App\Http\Livewire\ApplicantData;

use Livewire\Component;

use App\Models\ApplicantData as AD;
use App\Models\JobVacancy as JV;
use App\Models\JobTitle as JT;
use App\Models\HiringManager as HM;
use App\Models\RecruitmentStages as RS;
use App\Models\RecruitmentStatus as RST;
use App\Models\DepartmentDivision as DD;
use App\Models\Candidates as CND;
use App\Http\Controllers\AuditController as AC;
use Illuminate\Validation\ValidationException;
use Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;

class ApplicantDataUpdate extends Component
{
    use WithFileUploads;
    public $applicant_data_id;

    public $job_vacancy_id,
        $recruitment_stage_id,
        $recruitment_status_id;

    public $job_vacancy_list = [],
        $job_title = null,
        $hiring_manager = null,
        $department_division = null,
        $location = null,
        $date_opened = null,
        $target_fill_date = null,
        $deadline = null,
        $job_type = null,
        $job_level = null,
        $salary = null,
        $date_closed = null,
        $days_open = null,
        $status = null, $status_color = null;

    public $regions = [];
    public $candidateProvinces = [];
    public $candidateCities = [];
    public $candidateBarangays = [];

    public $candidates = [
        [
            'last_name' => null,
            'first_name' => null,
            'middle_name' => null,
            'suffix' => null,
            'email' => null,
            'phone_number' => null,
            'date_of_birth' => null,
            'sex' => null,
            'marital_status' => null,
            'citizenship' => null,
            'educational_attainment' => null,
            'programme' => null,
            'school' => null,
            'region' => null,
            'province' => null,
            'city' => null,
            'barangay' => null,
            'street_address' => null,
            'zip_code' => null,
            'recruitment_stage_id' => null,
            'recruitment_status_id' => null,
            'application_date' => null,
            'date_hired' => null,
            'resume' => null,
        ]
    ];

    public $currentPage = 1;
    public $perPage = 2; // Or any number you prefer

    public $remarks;
    public $listeners = [];
    public $via_item = null;

    protected function rules()
    {
        $all_data = AD::where('active_status', 1)->get();

        $rules = [

            'job_vacancy_id' => 'required|integer|exists:job_vacancies,id',
            'remarks' => 'nullable|string|min:0',

        ];

        foreach ($this->candidates as $index => $candidate) {
            $rules["candidates.$index.last_name"] = 'required|string|min:0|max:100';
            $rules["candidates.$index.first_name"] = 'required|string|min:0|max:100';
            $rules["candidates.$index.middle_name"] = 'nullable|string|min:0|max:100';
            $rules["candidates.$index.suffix"] = 'nullable|string|min:0|max:10';
            $rules["candidates.$index.sex"] = 'required|string|min:0|max:7';
            $rules["candidates.$index.email"] = 'nullable|email|max:255';
            $rules["candidates.$index.phone_number"] = 'required|string|min:0|max:14';
            $rules["candidates.$index.date_of_birth"] = 'required|date';
            $rules["candidates.$index.marital_status"] = 'required|string|min:0|max:20';
            $rules["candidates.$index.citizenship"] = 'required|string|min:0|max:100';
            $rules["candidates.$index.educational_attainment"] = 'required|string|min:0|max:100';
            $rules["candidates.$index.programme"] = 'nullable|string|min:0|max:100';
            $rules["candidates.$index.school"] = 'nullable|string|min:0|max:100';
            $rules["candidates.$index.region"] = 'required|string|min:0|max:100';
            $rules["candidates.$index.province"] = 'nullable|string|min:0|max:100';
            $rules["candidates.$index.city"] = 'required|string|min:0|max:100';
            $rules["candidates.$index.barangay"] = 'required|string|min:0|max:100';
            $rules["candidates.$index.street_address"] = 'nullable|string|min:0|max:255';
            $rules["candidates.$index.zip_code"] = 'nullable|string|min:0|max:20';
            $rules["candidates.$index.recruitment_stage_id"] = 'required|integer|exists:recruitment_stages,id';
            $rules["candidates.$index.recruitment_status_id"] = 'required|integer|exists:recruitment_statuses,id';
            $rules["candidates.$index.application_date"] = 'nullable|date';
            $rules["candidates.$index.date_hired"] = 'nullable|date';
            // $rules["candidates.$index.resume"] = 'nullable|file|mimes:pdf|max:2048';
            if (isset($candidate['resume']) && $candidate['resume'] instanceof \Livewire\TemporaryUploadedFile) {
                $rules["candidates.$index.resume"] = 'file|mimes:pdf,doc,docx|max:4096';
            }
        }

        return $rules;

    }

    public function messages()
    {
        $messages = [
            'job_vacancy_id.required' => 'The field "Job Vacancy:" is Required',
            'job_vacancy_id.integer' => 'The field "Job Vacancy:" must be an integer',
            'job_vacancy_id.exists' => 'The selected Job Vacancy does not exist.',
            'remarks.string' => 'The field "Remarks:" must be a string',
        ];

        foreach ($this->candidates as $index => $candidate) {
            $messages["candidates.$index.last_name.required"] = 'Last Name is Required.';
            $messages["candidates.$index.first_name.required"] = 'First Name is Required.';
            $messages["candidates.$index.middle_name.string"] = 'Middle Name must be a string.';
            $messages["candidates.$index.suffix.string"] = 'Suffix must be a string.';
            $messages["candidates.$index.sex.required"] = 'Sex:" is Required.';
            $messages["candidates.$index.email.email"] = 'Email must be a valid email address.';
            $messages["candidates.$index.phone_number.required"] = 'Phone Number is Required.';
            $messages["candidates.$index.phone_number.string"] = 'Phone Number must be a string.';
            $messages["candidates.$index.date_of_birth.required"] = 'Date of Birth is Required.';
            $messages["candidates.$index.marital_status.required"] = 'Marital Status is Required.';
            $messages["candidates.$index.citizenship.required"] = 'Citizenship is Required.';
            $messages["candidates.$index.educational_attainment.required"] = 'Educational Attainment is Required.';
            $messages["candidates.$index.programme.string"] = 'Programme must be a string.';
            $messages["candidates.$index.school.string"] = 'School must be a string.';
            $messages["candidates.$index.region.required"] = 'Region is Required.';
            $messages["candidates.$index.province.string"] = 'Province must be a string.';
            $messages["candidates.$index.city.required"] = 'City is Required.';
            $messages["candidates.$index.barangay.required"] = 'Barangay is Required.';
            $messages["candidates.$index.street_address.string"] = 'Street Address must be a string.';
            $messages["candidates.$index.zip_code.string"] = 'Zip Code must be a string.';
            $messages["candidates.$index.recruitment_stage_id.integer"] = 'Recruitment Stage must be an integer.';
            $messages["candidates.$index.recruitment_status_id.integer"] = 'Recruitment Status must be an integer.';
            $messages["candidates.$index.application_date.date"] = 'Application Date must be a valid date.';
            $messages["candidates.$index.date_hired.date"] = 'Date Hired must be a valid date.';
            $messages["candidates.$index.last_name.string"] = 'Last Name must be a string.';
            $messages["candidates.$index.first_name.string"] = 'First Name must be a string.';
            $messages["candidates.$index.middle_name.string"] = 'Middle Name must be a string.';
            $messages["candidates.$index.suffix.string"] = 'Suffix must be a string.';
            $messages["candidates.$index.recruitment_stage_id.required"] = 'Recruitment Stage is Required.';
            $messages["candidates.$index.recruitment_status_id.required"] = 'Recruitment Status is Required.';

            $messages["candidates.$index.resume.file"] = 'Resume must be a file.';
            $messages["candidates.$index.resume.mimes"] = 'Resume must be a PDF, DOC, or DOCX file.';
            $messages["candidates.$index.resume.max"] = 'Resume must not exceed 2MB.';
        }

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

    public function updatedJobVacancyId($value)
    {
        $job_vacancy = JV::with('jobTitle', 'hiringManager', 'departmentDivision', 'location', 'trackerStatus')
            ->where('id', $value)
            ->first();

        if ($job_vacancy) {
            $this->job_title = $job_vacancy->jobTitle->title ?? null;
            $this->hiring_manager = $job_vacancy->hiringManager->full_name ?? null;
            $this->department_division = $job_vacancy->departmentDivision->department_division ?? null;
            $this->location = $job_vacancy->location->location ?? null;
            $this->date_opened = $job_vacancy->date_opened ? now()->format('Y-m-d') : null;
            $this->target_fill_date = $job_vacancy->target_fill_date ? now()->format('Y-m-d') : null;
            $this->deadline = $job_vacancy->deadline ? now()->format('Y-m-d') : null;
            $this->job_type = $job_vacancy->job_type;
            $this->job_level = $job_vacancy->job_level;
            $this->salary = $job_vacancy->salary;
            $this->date_closed = $job_vacancy->date_closed ? now()->format('Y-m-d') : null;
            $this->status = $job_vacancy->trackerStatus->status ?? "Not Specified";
            $this->status_color = $job_vacancy->trackerStatus->color ?? "#000000";
            // Calculate days open
            if ($this->date_opened) {
                $days_open = now()->diffInDays($this->date_opened);
                if ($days_open < 0) {
                    // If the date opened is in the future, set days open to 0
                    $days_open = 0;
                }
                $this->days_open = $days_open;
            } else {
                // If date opened is not set, set days open to 0
                $this->days_open = 0;
            }
        }
    }

    public function mount($id)
    {
        // call functionCreateNewRecord
        $this->regions = Http::get('https://psgc.gitlab.io/api/regions/')->json();
        $this->listeners = ['editRecord'];

        $this->applicant_data_id = $id;
        $applicant_data = AD::findorfail($id);
        $this->job_vacancy_id = $applicant_data->job_vacancy_id;
        $this->job_title = $applicant_data->jobVacancy->jobTitle->title ?? null;
        $this->hiring_manager = $applicant_data->jobVacancy->hiringManager->full_name ?? null;
        $this->department_division = $applicant_data->jobVacancy->departmentDivision->department_division ?? null;
        $this->location = $applicant_data->jobVacancy->location->location ?? null;
        $this->date_opened = $applicant_data->jobVacancy->date_opened ? now()->format('Y-m-d') : null;
        $this->target_fill_date = $applicant_data->jobVacancy->target_fill_date ? now()->format('Y-m-d') : null;
        $this->deadline = $applicant_data->jobVacancy->deadline ? now()->format('Y-m-d') : null;
        $this->job_type = $applicant_data->jobVacancy->job_type;
        $this->job_level = $applicant_data->jobVacancy->job_level;
        $this->salary = $applicant_data->jobVacancy->salary;
        $this->date_closed = $applicant_data->jobVacancy->date_closed ? now()->format('Y-m-d') : null;
        $this->status = $applicant_data->jobVacancy->trackerStatus->status ?? "Not Specified";
        $this->status_color = $applicant_data->jobVacancy->trackerStatus->color ?? "#000000";
        $this->remarks = $applicant_data->remarks;
        // Calculate days open
        if ($this->date_opened) {
            $days_open = now()->diffInDays($this->date_opened);
            if ($days_open < 0) {
                // If the date opened is in the future, set days open to 0
                $days_open = 0;
            }
            $this->days_open = $days_open;
        } else {
            // If date opened is not set, set days open to 0
            $this->days_open = 0;
        }
        // Load regions, provinces, cities, and barangays for dropdowns


        // Load lists for dropdowns
        $this->job_vacancy_list = JV::where('active_status', 1)->get();
        $this->stage_list = RS::where('active_status', 1)->get();
        $this->status_list = RST::where('active_status', 1)->get();

        // Load candidates associated with the applicant data
        $this->candidates = $applicant_data->candidates()->get()->toArray();

        // Initialize candidateProvinces, candidateCities, and candidateBarangays
        foreach ($this->candidates as $key => $candidate) {
            $this->candidateProvinces[$key] = [];
            $this->candidateCities[$key] = [];
            $this->candidateBarangays[$key] = [];

            if (!empty($candidate['region'])) {
                $this->handleRegionChange($key);
            }

            if (!empty($candidate['province'])) {
                $this->handleProvinceChange($key);
            }

            if (!empty($candidate['city'])) {
                $this->handleCityChange($key);
            }
        }

    }

    public function updatedCandidates($value, $key)
    {
        // Split the input like: candidates.0.region
        $segments = explode('.', $key);
        $index = $segments[0];
        $field = $segments[1] ?? null;

        if (!$field) return;

        match ($field) {
            'region' => $this->handleRegionChange($index),
            'province' => $this->handleProvinceChange($index),
            'city' => $this->handleCityChange($index),
            default => null,
        };
    }

    protected function handleRegionChange($key)
    {
        $regionCode = $this->candidates[$key]['region'] ?? null;

        $this->candidateProvinces[$key] = [];
        $this->candidateCities[$key] = [];
        $this->candidateBarangays[$key] = [];

        if (!$regionCode) return;

        if ($regionCode === '130000000') {
            $this->candidateCities[$key] = Http::get("https://psgc.gitlab.io/api/regions/{$regionCode}/cities-municipalities/")->json();
        } else {
            $this->candidateProvinces[$key] = Http::get("https://psgc.gitlab.io/api/regions/{$regionCode}/provinces/")->json();
        }
    }

    protected function handleProvinceChange($key)
    {
        $provinceCode = $this->candidates[$key]['province'] ?? null;

        $this->candidateCities[$key] = [];
        $this->candidateBarangays[$key] = [];

        if ($provinceCode) {
            $this->candidateCities[$key] = Http::get("https://psgc.gitlab.io/api/provinces/{$provinceCode}/cities-municipalities/")->json();
        }
    }

    protected function handleCityChange($key)
    {
        $cityCode = $this->candidates[$key]['city'] ?? null;

        $this->candidateBarangays[$key] = [];

        if ($cityCode) {
            $this->candidateBarangays[$key] = Http::get("https://psgc.gitlab.io/api/cities-municipalities/{$cityCode}/barangays/")->json();
        }
    }

    public function addCandidate()
    {
        $this->candidates[] = [
            'last_name' => null,
            'first_name' => null,
            'middle_name' => null,
            'suffix' => null,
            'email' => null,
            'phone_number' => null,
            'date_of_birth' => null,
            'sex' => null,
            'marital_status' => null,
            'citizenship' => null,
            'educational_attainment' => null,
            'programme' => null,
            'school' => null,
            'region' => null,
            'province' => null,
            'city' => null,
            'barangay' => null,
            'street_address' => null,
            'zip_code' => null,
            'recruitment_stage_id' => null,
            'recruitment_status_id' => null,
            'application_date' => null,
            'date_hired' => null,
            'resume' => null,
        ];

        $key = array_key_last($this->candidates);
        $this->candidateProvinces[$key] = [];
        $this->candidateCities[$key] = [];
        $this->candidateBarangays[$key] = [];
    }

    public function removeCandidate($index)
    {
        if (count($this->candidates) > 1) {
            unset($this->candidates[$index]);
            $this->candidates = array_values($this->candidates); // Re-index the array
        }

        // re-index the currentPage if the page hass no candidates
        if (empty($this->getPaginatedCandidatesProperty())) {
            if ($this->currentPage > 1) {
                $this->currentPage--;
            }
        }
    }

    public function editRecord()
    {
        // Validate inputs
        try {
            $this->validate();

            // Update the applicant data record
            $applicant_data = AD::findorfail($this->applicant_data_id);
            $applicant_data_old = clone $applicant_data; // Clone for logging

            $applicant_data->job_vacancy_id = $this->job_vacancy_id;
            $applicant_data->remarks = $this->remarks;
            $applicant_data->save();

            // Loop through candidates and update them
            foreach ($this->candidates as $candidate) {
                $candidateId = $candidate['id'] ?? null;

                // Fetch old candidate if exists
                $existingCandidate = $candidateId ? CND::find($candidateId) : null;

                // If new resume uploaded
                if (
                    isset($candidate['resume']) &&
                    $candidate['resume'] instanceof \Illuminate\Http\UploadedFile
                ) {
                    // Optionally delete the old file
                    if ($existingCandidate && $existingCandidate->resume) {
                        Storage::disk('public')->delete($existingCandidate->resume);
                    }

                    // Upload new resume
                    $candidate_resume = $candidate['resume'] instanceof \Illuminate\Http\UploadedFile ? $candidate['resume']->store('resumes', 'public') : null;
                    $resumePath = $candidate_resume;
                } elseif (isset($candidate['resume']) && is_string($candidate['resume'])) {
                    // If resume is already a string (path), keep it
                    $resumePath = $candidate['resume'];
                } else {
                    // Keep existing resume if not changed
                    $resumePath = isset($existingCandidate) && $existingCandidate ? $existingCandidate->resume : null;
                }

                $applicant_data->candidates()->updateOrCreate(
                    ['id' => $candidateId],
                    array_merge($candidate, [
                        'resume' => $resumePath,
                        'active_status' => true,
                        'deleted_status' => false,
                        'encoded_by_id' => Auth::id(),
                    ])
                );
            }


            // Log the update action
            $log_entry = [
                'Update',
                'Applicant Data',
                $applicant_data_old,
                $applicant_data,
            ];
            AC::logEntry($log_entry);

            // display success message to user
            session()->flash('success', 'Applicant Data Successfully Updated!');

            return redirect()->route('applicant.data.div.show', ['id' => Crypt::encryptString($applicant_data->id)]);

        }catch (ValidationException $e) {

            // Validation failed, handle the error
            session()->flash('failed', 'Failed to Update Applicant Data!');
            return redirect('/applicant-data/list')->with('failed', 'Failed to Update Applicant Data!');

            // dd($e->validator->errors());
        }
    }

    public function getPaginatedCandidatesProperty()
    {
        $start = ($this->currentPage - 1) * $this->perPage;
        return array_slice($this->candidates, $start, $this->perPage);
    }

    public function getTotalPagesProperty()
    {
        return (int) ceil(count($this->candidates) / $this->perPage);
    }

    public function nextPage()
    {
        if ($this->currentPage < $this->totalPages) {
            $this->currentPage++;
        }
    }

    public function previousPage()
    {
        if ($this->currentPage > 1) {
            $this->currentPage--;
        }
    }

    public function goToPage($page)
    {
        if ($page >= 1 && $page <= $this->totalPages) {
            $this->currentPage = $page;
        }
    }

    /**
     * Render the component view
     *
     * @return \Illuminate\View\View
     */
    public function render()
    {
        return view('livewire.applicant-data.applicant-data-update');
    }
}
