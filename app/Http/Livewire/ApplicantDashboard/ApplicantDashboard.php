<?php

namespace App\Http\Livewire\ApplicantDashboard;

use App\Models\Candidates;
use Illuminate\Console\Application;
use Illuminate\Validation\Rules\Can;
use Livewire\Component;
use App\Models\JobVacancy;
use App\Models\Applicants;
use App\Models\ApplicantData;
use App\Models\SavedJob;
use App\Models\DepartmentDivision;
use App\Models\Location;
use App\Http\Controllers\AuditController as AC;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;

use Auth;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;

class ApplicantDashboard extends Component
{
    use WithPagination, WithFileUploads;

    protected $paginationTheme = 'bootstrap';
    public $search = '';
    public $department = 'All';
    public $location = 'All';
    public $applicant, $applicant_old;
    public $initials, $firstName = null, $fullName, $greeting;
    public $selectedJob, $showModal = false;
    public $countOfJobVacancies;
    public $countOfAppliedJobs;
    public $countOfPendingApplications;

    public $departmentList = [], $locationList = [];
    public $activePage = 'dashboard';
    protected $queryString = ['activePage'];

    public $regions = [];
    public $candidateProvinces = [];
    public $candidateCities = [];
    public $candidateBarangays = [];
    public $listeners = [];

    public
        $last_name = null,
        $first_name = null,
        $middle_name = null,
        $suffix = null,
        $email = null,
        $phone_number = null,
        $date_of_birth = null,
        $sex = null,
        $marital_status = null,
        $citizenship = null,
        $educational_attainment = null,
        $programme = null,
        $school = null,
        $region = null,
        $province = null,
        $city = null,
        $barangay = null,
        $street_address = null,
        $zip_code = null,
        $resume,
        $resumePath
    ;

    public $password = null, $new_password = null, $new_password_confirmation = null;

    public $regionList = [], $provinceList = [], $cityList = [], $barangayList = [];

    protected function rules()
    {
        $rules = [
            'last_name' => 'required|string|min:0|max:100',
            'first_name' => 'required|string|min:0|max:100',
            'middle_name' => 'nullable|string|min:0|max:100',
            'suffix' => 'nullable|string|min:0|max:10',
            'sex' => 'required|string|min:0|max:7',
            'email' => 'nullable|email|max:255',
            'phone_number' => 'required|string|min:0|max:14',
            'date_of_birth' => 'required|date',
            'marital_status' => 'required|string|min:0|max:20',
            'citizenship' => 'required|string|min:0|max:100',
            'educational_attainment' => 'required|string|min:0|max:100',
            'programme' => 'nullable|string|min:0|max:100',
            'school' => 'nullable|string|min:0|max:100',
            'region' => 'required|string|min:0|max:100',
            'province' => 'nullable|string|min:0|max:100',
            'city' => 'required|string|min:0|max:100',
            'barangay' => 'required|string|min:0|max:100',
            'street_address' => 'nullable|string|min:0|max:255',
            'zip_code' => 'nullable|string|min:0|max:20',
            'password' => 'nullable|string|min:8|max:255',
            'new_password' => 'nullable|string|min:8|max:255',
            'new_password_confirmation' => 'nullable|string|min:8|max:255',

        ];

        if (isset($this->resume) && $this->resume instanceof \Livewire\TemporaryUploadedFile) {
            $rules['resume'] = 'required|mimetypes:application/pdf';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'last_name.required' => 'Last name is required.',
            'first_name.required' => 'First name is required.',
            'sex.required' => 'Sex is required.',
            'date_of_birth.required' => 'Date of birth is required.',
            'marital_status.required' => 'Marital status is required.',
            'citizenship.required' => 'Citizenship is required.',
            'educational_attainment.required' => 'Educational attainment is required.',
            'region.required' => 'Region is required.',
            'province.required' => 'Province is required.',
            'city.required' => 'City is required.',
            'barangay.required' => 'Barangay is required.',
            'resume.required' => 'Resume is required.',
            'resume.mimetypes' => 'Resume must be a PDF file.',
            'email.email' => 'Email must be a valid email address.',
            'phone_number.string' => 'Phone number must be a string.',
            'zip_code.string' => 'Zip code must be a string.',
            'street_address.string' => 'Street address must be a string.',
            'programme.string' => 'Programme must be a string.',
            'school.string' => 'School must be a string.',
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function mount()
    {
        $this->listeners = ['editRecord', 'editPassword', 'applyNow'];
        $this->firstName = Auth::user()->first_name;
        $this->fullName = Auth::user()->fullName;
        $this->initials = Auth::user()->initials;

        $this->departmentList = DepartmentDivision::where('active_status', true)->pluck('department_division')->toArray();
        $this->locationList = Location::where('active_status', true)->pluck('location')->toArray();

        // count of job vacancies that are open
        $this->countOfJobVacancies = JobVacancy::where('active_status', true)
            ->whereIn('tracker_status_id', [7, 2])
            ->count();

        $this->countOfAppliedJobs = $this->getCountOfAppliedJobs();

        $this->countOfPendingApplications = $this->getCountOfAppliedJobs(); //Sample

        $this->greeting = $this->getGreetingMessage();

        $this->applicant = Applicants::find(Auth::id());
        $this->applicant_old = clone $this->applicant;

        $this->first_name = Auth::user()->first_name;
        $this->last_name = $this->applicant->last_name;
        $this->middle_name = $this->applicant->middle_name;
        $this->suffix = $this->applicant->suffix;
        $this->email = $this->applicant->email;
        $this->phone_number = $this->applicant->phone_number;
        $this->date_of_birth = $this->applicant->date_of_birth;
        $this->sex = $this->applicant->sex;
        $this->marital_status = $this->applicant->marital_status;
        $this->citizenship = $this->applicant->citizenship;
        $this->educational_attainment = $this->applicant->educational_attainment;
        $this->programme = $this->applicant->programme;
        $this->school = $this->applicant->school;
        $this->region = $this->applicant->region;
        $this->province = $this->applicant->province;
        $this->city = $this->applicant->city;
        $this->barangay = $this->applicant->barangay;
        $this->street_address = $this->applicant->street_address;
        $this->zip_code = $this->applicant->zip_code;
        $this->resume = $this->applicant->resume;
        $this->resumePath = $this->resume;
        // $this->password = $this->applicant->password;

        $this->regionList = collect(json_decode(Storage::get('psgc/regions.json'), true))->values()->all();
        $this->provinceList = [];
        $this->cityList = [];
        $this->barangayList = [];

        if (!empty($this->region)) {
            $this->handleRegionChange();
        }

        if (!empty($this->province)) {
            $this->handleProvinceChange();
        }

        if (!empty($this->city)) {
            $this->handleCityChange();
        }

        // if (!empty($this->barangay)) {
        //     $this->handleBarangayChange();
        // }
    }

    public function editRecord()
    {
        try {
            $this->validate();

            // Fill applicant fields (cleaner alternative to multiple lines)
            $this->applicant->fill($this->only([
                'last_name',
                'first_name',
                'middle_name',
                'suffix',
                'email',
                'phone_number',
                'date_of_birth',
                'sex',
                'marital_status',
                'citizenship',
                'educational_attainment',
                'programme',
                'school',
                'region',
                'province',
                'city',
                'barangay',
                'street_address',
                'zip_code',
            ]));

            // Resume upload logic
            if ($this->resume instanceof \Illuminate\Http\UploadedFile) {
                // Delete old resume if it exists
                if ($this->applicant_old->resume) {
                    Storage::disk('public')->delete($this->applicant_old->resume);
                }

                // Upload new resume
                $resumePath = $this->resume->store('resumes', 'public');
                $this->applicant->resume = $resumePath;
            }

            $this->applicant->save();

            // Log the update
            $log_entry = [
                'Update',
                'Applicants Profile',
                $this->applicant_old,
                $this->applicant,
            ];
            AC::logEntry($log_entry);

            // Flash success message and redirect
            session()->flash('success', 'Profile Successfully Updated!');
            return redirect()->route('applicant.dashboard');

        } catch (ValidationException $e) {
            // Handle validation error
            session()->flash('failed', 'Failed to Update Profile!');
            return redirect('/applicant/dashboard?activePage=' . $this->activePage)
                ->with('failed', 'Failed to Update Profile!');
        }
    }

    // editPassword
    public function editPassword()
    {
        try {
            // 1. Verify current password matches hashed password in DB
            if (!Hash::check($this->password, $this->applicant_old->password)) {
                session()->flash('failed', 'Failed to Update Password, Current Password Mismatch!');
                return redirect('/applicant/dashboard?activePage=' . $this->activePage)
                    ->with('failed', 'Failed to Update Password, Current Password Mismatch!');
            }

            // 2. Check new password and confirmation match
            if ($this->new_password !== $this->new_password_confirmation) {
                session()->flash('failed', 'Failed to Update Password, New Password does not match with Confirm Password!');
                return redirect('/applicant/dashboard?activePage=' . $this->activePage)
                    ->with('failed', 'Failed to Update Password, New Password does not match with Confirm Password!');
            }

            // 3. Save the new hashed password
            $this->applicant->password = Hash::make($this->new_password);
            $this->applicant->save();

            // 4. Log the update
            $log_entry = [
                'Update',
                'Applicants Password',
                $this->applicant_old,
                $this->applicant,
            ];
            AC::logEntry($log_entry);

            // 5. Success message
            session()->flash('success', 'Password Successfully Updated!');
            return redirect()->route('applicant.dashboard');

        } catch (ValidationException $e) {
            session()->flash('failed', 'Failed to Update Password!');
            return redirect('/applicant/dashboard?activePage=' . $this->activePage)
                ->with('failed', 'Failed to Update Applicant Data!');
        }
    }

    protected function handleRegionChange()
    {
        $regionCode = $this->region ?? null;

        $this->provinceList = [];
        $this->cityList = [];
        $this->barangayList = [];

        if (!$regionCode) return;

        // Load provinces from local file
        $allProvinces = collect(json_decode(Storage::get('psgc/provinces.json'), true));

        // For NCR (no provinces), load cities directly
        if ($regionCode === '130000000') {
            $allCities = collect(json_decode(Storage::get('psgc/cities.json'), true));
            $this->cityList = $allCities->where('regionCode', $regionCode)->values()->all();
        } else {
            $this->provinceList = $allProvinces->where('regionCode', $regionCode)->values()->all();
        }
    }

    protected function handleProvinceChange()
    {
        $provinceCode = $this->province ?? null;

        $this->cityList = [];
        $this->barangayList = [];

        if ($provinceCode) {
            $allCities = collect(json_decode(Storage::get('psgc/cities.json'), true));
            $this->cityList = $allCities->where('provinceCode', $provinceCode)->values()->all();
        }
    }

    protected function handleCityChange()
    {
        $barangayCode = $this->barangay ?? null;
        $cityCode = $this->city ?? null;

        $this->barangayList = [];

        if ($barangayCode) {
            $allBarangays = collect(json_decode(Storage::get('psgc/barangays.json'), true))
                ->map(function ($item) {
                    // Fallback: if cityCode is false, use municipalityCode instead
                    if ($item['cityCode'] === false && $item['municipalityCode']) {
                        $item['cityCode'] = $item['municipalityCode'];
                    }
                    return $item;
                });

            $this->barangayList = $allBarangays
                ->where('cityCode', $cityCode) // $cityCode remains your search key
                ->values()
                ->all();
        }
    }

    public function updating($field)
    {
        if (in_array($field, ['search', 'department', 'location'])) {
            $this->resetPage();
        }
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->department = 'All';
        $this->location = 'All';
        $this->resetPage();
    }

    public function showJobDetails($id)
    {
        $this->selectedJob = JobVacancy::with('jobTitle', 'departmentDivision', 'location')
            ->findOrFail($id);
        $this->showModal = true;
    }

    public function applyNow($jobVacancyId)
    {
        try {
            $application_data = ApplicantData::with('jobVacancy')
                ->where('active_status', true)
                ->where('deleted_status', false)
                ->where('job_vacancy_id', $jobVacancyId)
                ->whereHas('jobVacancy', function ($query) {
                    $query->where('tracker_status_id', 7);
                })
                ->latest()
                ->first();

            // ✅ Resume check
            if (empty($this->resumePath)) {
                session()->flash('failed', 'No Resume Attached. Please attach in the profile section.');
                return redirect()->route('applicant.dashboard');
            }

            // Check if already applied
            $existingCandidate = Candidates::where('applicant_data_id', $application_data ? $application_data->id : null)
                ->where('last_name', $this->last_name)
                ->where('first_name', $this->first_name)
                ->where('middle_name', $this->middle_name)
                ->where('suffix', $this->suffix)
                ->where('email', $this->email)
                ->where('date_of_birth', $this->date_of_birth)
                ->where('sex', $this->sex)
                ->first();

            $candidateData = [
                'last_name' => $this->last_name,
                'first_name' => $this->first_name,
                'middle_name' => $this->middle_name,
                'suffix' => $this->suffix,
                'sex' => $this->sex,
                'email' => $this->email,
                'phone_number' => $this->phone_number,
                'date_of_birth' => $this->date_of_birth,
                'marital_status' => $this->marital_status,
                'citizenship' => $this->citizenship,
                'educational_attainment' => $this->educational_attainment,
                'programme' => $this->programme,
                'school' => $this->school,
                'region' => $this->region,
                'province' => $this->province,
                'city' => $this->city,
                'barangay' => $this->barangay,
                'street_address' => $this->street_address,
                'zip_code' => $this->zip_code,
                'remarks' => null,
                'applicant_data_id' => $application_data ? $application_data->id : null,
                'recruitment_stage_id' => 1,
                'recruitment_status_id' => 1,
                'application_date' => now()->format('Y-m-d'),
                'date_hired' => null,
                'resume' => $this->resumePath,
                'encoded_by_id' => 4,
                'active_status' => true,
                'deleted_status' => false,
            ];

            if ($existingCandidate) {
                $existingCandidate->update($candidateData);
                session()->flash('success', 'Application updated successfully!');
            } else {
                Candidates::create($candidateData);
                session()->flash('success', 'Successfully Applied for Job!');
            }

            return redirect()->route('applicant.dashboard');
        } catch (\Exception $e) {
            session()->flash('failed', 'Failed to Apply for Job, please try again!');
            return redirect()->route('applicant.dashboard');
        }
    }

    public function saveJob($id)
    {
        // Your save job logic
        SavedJob::create([
            'applicant_id' => Auth::user()->id,
            'job_vacancy_id' => $id,
        ]);

        session()->flash('success', 'Job saved successfully!');
        $this->showModal = false;
        return redirect()->route('applicant.dashboard');
    }

    public function getJobVacanciesProperty()
    {
        $vacancies = JobVacancy::query()
            ->whereNotIn('id', SavedJob::select('job_vacancy_id')->where('applicant_id', Auth::id()))
            ->where('active_status', true)
            ->whereIn('tracker_status_id', [7, 2])
            ->when($this->search, fn($q) =>
                $q->whereHas('jobTitle', fn($q2) =>
                    $q2->where('title', 'like', '%' . $this->search . '%')
                )
            )
            ->when($this->department !== 'All', fn($q) =>
                $q->whereHas('departmentDivision', fn($q2) =>
                    $q2->where('department_division', $this->department)
                )
            )
            ->when($this->location !== 'All', fn($q) =>
                $q->whereHas('location', fn($q2) =>
                    $q2->where('location', $this->location)
                )
            )
            ->orderBy('date_opened', 'desc')
            ->paginate(5);

        // Lazy eager load only for paginated results
        $vacancies->load(['jobTitle', 'hiringManager', 'departmentDivision', 'location', 'trackerStatus']);

        return $vacancies;
    }

    public function getSavedJobsProperty()
    {
        // Step 1: Fetch paginated SavedJob records (no eager loading yet)
        $savedJobs = SavedJob::query()
            ->where('applicant_id', Auth::id())
            ->whereHas('jobVacancy', function ($query) {
                $query->where('active_status', true)
                    ->whereIn('tracker_status_id', [7, 2]);
            })
            ->when($this->search, fn($q) =>
                $q->whereHas('jobVacancy.jobTitle', fn($q2) =>
                    $q2->where('title', 'like', '%' . $this->search . '%')
                )
            )
            ->when($this->department !== 'All', fn($q) =>
                $q->whereHas('jobVacancy.departmentDivision', fn($q2) =>
                    $q2->where('department_division', $this->department)
                )
            )
            ->when($this->location !== 'All', fn($q) =>
                $q->whereHas('jobVacancy.location', fn($q2) =>
                    $q2->where('location', $this->location)
                )
            )
            ->orderByDesc('created_at')
            ->paginate(5);

        // Step 2: Lazy load nested relationships only for paginated results
        $savedJobs->load([
            'jobVacancy.jobTitle',
            'jobVacancy.hiringManager',
            'jobVacancy.departmentDivision',
            'jobVacancy.location',
            'jobVacancy.trackerStatus'
        ]);

        return $savedJobs;
    }

    public function getRecentApplicationsProperty()
    {
        return Candidates::with([
                'applicantData.jobVacancy.jobTitle',
                'applicantData.jobVacancy.departmentDivision',
                'applicantData.jobVacancy.location',
                'applicantData.jobVacancy.trackerStatus',
                'recruitmentStage',
                'recruitmentStatus'
            ])
            ->where('first_name', Auth::user()->first_name)
            ->where('last_name', Auth::user()->last_name)
            ->where('middle_name', Auth::user()->middle_name)
            ->where('suffix', Auth::user()->suffix)
            ->where('email', Auth::user()->email)
            ->where('date_of_birth', Auth::user()->date_of_birth)
            ->where('sex', Auth::user()->sex)
            ->latest()
            ->limit(5)
            ->get();
    }

    public function changePage($page)
    {
        $this->activePage = $page;
    }

    public function getCountOfAppliedJobs()
    {
        return Candidates::where('first_name', Auth::user()->first_name)
            ->where('last_name', Auth::user()->last_name)
            ->where('middle_name', Auth::user()->middle_name)
            ->where('suffix', Auth::user()->suffix)
            ->where('email', Auth::user()->email)
            ->where('date_of_birth', Auth::user()->date_of_birth)
            ->where('sex', Auth::user()->sex)
            ->where('active_status', true)
            ->where('deleted_status', false)
            ->count();
    }

    public function render()
    {
        $sections = [
            'apply' => [
                'title' => 'Available Job Opportunities',
                'subtitle' => 'Browse and apply for available positions that match your skills.',
                'jobs' => $this->jobVacancies,
            ],
            'saved' => [
                'title' => 'Saved Jobs',
                'subtitle' => 'View and manage your saved job opportunities.',
                'jobs' => $this->savedJobs->map(fn($s) => $s->jobVacancy)->filter(),
            ]
        ];

        return view('livewire.applicant-dashboard.applicant-dashboard', [
            'sections' => $sections,
            'jobVacancies' => $this->jobVacancies,
            'savedJobs' => $this->savedJobs,
            'recentApplications' => $this->recentApplications
        ]);
    }

    public function getGreetingMessage()
    {
        // Check if greeting exists in cache
        $cacheKey = 'greeting_message_' . Auth::id();

        // Try to get from cache
        $greeting = cache()->get($cacheKey);

        if (!$greeting) {
            $hour = now()->hour;

            if ($hour >= 5 && $hour < 12) {
                $baseGreetings = ['Good Morning', 'Magandang Umaga'];
            } elseif ($hour >= 12 && $hour < 17) {
                $baseGreetings = ['Good Afternoon', 'Magandang Hapon'];
            } else {
                $baseGreetings = ['Good Evening', 'Magandang Gabi'];
            }

            $additionalGreetings = [
                'Welcome back',
                'Kamusta!',
                'Musta na?',
                'Hi there',
                'Nice to see you!',
                'Salamat sa pagbalik!',
            ];

            $greetings = array_merge($baseGreetings, $additionalGreetings);
            $greeting = $greetings[array_rand($greetings)];

            // Store in cache for 1 hour
            cache()->put($cacheKey, $greeting, now()->addHour());
        }

        return $greeting;
    }

}
