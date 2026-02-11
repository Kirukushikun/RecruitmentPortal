<div>
    <button class="mobile-toggle btn" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <img src="{{ asset('img/bgc_logo.png') }}" alt="Brookside Group">
            <h5 class="mb-0">Applicant Portal</h5>
        </div>

        <nav class="sidebar-nav">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="setActiveSection('dashboard')" wire:click="changePage('dashboard')">
                        <i class="fas fa-tachometer-alt"></i>
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="setActiveSection('apply')" wire:click="changePage('apply')">
                        <i class="fas fa-briefcase"></i>
                        Apply for Jobs
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="setActiveSection('saved')" wire:click="changePage('saved')">
                        <i class="fas fa-bookmark"></i>
                        Saved Jobs
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="setActiveSection('profile')" wire:click="changePage('profile')">
                        <i class="fas fa-user-edit"></i>
                        Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('logout') }}">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </a>
                </li>
            </ul>
        </nav>

        <div class="profile-section">
            <div class="profile-info">
                <div class="profile-avatar">
                    {{ $initials }}
                </div>
                <div>
                    <div class="fw-bold">{{ $fullName }}</div>
                    <small class="text-muted">Applicant</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Dashboard Section -->
        <div id="dashboard-section" class="content-section">
            <div class="content-header">
                <h1 class="welcome-text mb-2">{{ $greeting }}, {{ $firstName }}!</h1>
                <p class="text-muted mb-0">Here's an overview of your application status and available opportunities.</p>
            </div>

            <!-- Statistics Cards -->
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="stats-card">
                        <div class="stats-icon" style="background: linear-gradient(45deg, #28a745, #20c997);">
                            <i class="fas fa-paper-plane"></i>
                        </div>
                        <div class="stats-number">{{ $countOfAppliedJobs }}</div>
                        <div class="stats-label">Applied Jobs</div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="stats-card">
                        <div class="stats-icon" style="background: linear-gradient(45deg, #0172CE, #3E8CDE);">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <div class="stats-number">{{ $countOfJobVacancies }}</div>
                        <div class="stats-label">Available Jobs</div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="stats-card">
                        <div class="stats-icon" style="background: linear-gradient(45deg, #ffc107, #fd7e14);">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stats-number">{{ $countOfPendingApplications }}</div>
                        <div class="stats-label">Pending Applications</div>
                    </div>
                </div>
                {{-- <div class="col-lg-3 col-md-6">
                    <div class="stats-card">
                        <div class="stats-icon" style="background: linear-gradient(45deg, #dc3545, #e83e8c);">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stats-number">2</div>
                        <div class="stats-label">Interviews Scheduled</div>
                    </div>
                </div> --}}
            </div>

            <!-- Recent Applications -->
            <div class="content-card">
                <h4 class="card-title">
                    <i class="fas fa-history"></i>
                    Recent Applications
                </h4>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Job Title</th>
                                <th>Department</th>
                                <th>Location</th>
                                <th>Applied Date</th>
                                <th>Status</th>
                                <th>Stage</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentApplications as $application)
                                <tr>
                                    <td>{{ $application->applicantData->jobVacancy->jobTitle->title ?? 'N/A' }}</td>
                                    <td>{{ $application->applicantData->jobVacancy->departmentDivision->department_division ?? 'N/A' }}</td>
                                    <td>{{ $application->applicantData->jobVacancy->location->location ?? 'N/A' }}</td>
                                    <td>
                                        {{ $application->application_date
                                            ? \Carbon\Carbon::parse($application->application_date)->format('M d, Y')
                                            : 'N/A'
                                        }}
                                    </td>
                                    <td><span class="badge" style="background-color: {{ $application->recruitmentStatus->color }}; color: white">{{ $application->recruitmentStatus->status ?? 'N/A' }}</span></td>
                                    <td><span class="badge" style="background-color: {{ $application->recruitmentStage->color }}; color: white">{{ $application->recruitmentStage->stage ?? 'N/A'}}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No recent applications found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @foreach ($sections as $id => $section)
            <div id="{{ $id }}-section" class="content-section" style="display: none;">
                <div class="content-header">
                    <h1 class="welcome-text mb-2">{{ $section['title'] }}</h1>
                    <p class="text-muted mb-0">{{ $section['subtitle'] }}</p>
                </div>

                <div class="content-card">
                    <h4 class="card-title">
                        <i class="fas fa-search"></i>
                        {{ $id === 'apply' ? 'Job Listings' : 'Saved Job Listing' }}
                    </h4>

                    {{-- Filters --}}
                    <div class="row mb-4">
                        <div class="col-md-5">
                            <input type="text" class="form-control" placeholder="Search jobs..." wire:model.debounce.500ms="search">
                        </div>
                        <div class="col-md-3">
                            <select class="form-control" wire:model="department">
                                <option>All Department</option>
                                @foreach ($departmentList as $department_division)
                                    <option value="{{ $department_division }}">{{ $department_division }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-control" wire:model="location">
                                <option>All Location</option>
                                @foreach ($locationList as $location)
                                    <option value="{{ $location }}">{{ $location }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-1">
                            <button class="btn btn-secondary btn-sm form-control" wire:click="resetFilters" tooltip="Reset Filters">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Job Table --}}
                    <div class="table-responsive" style="width: 100%" wire:loading>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Job Title</th>
                                    <th>Department</th>
                                    <th>Location</th>
                                    <th>Posted Date</th>
                                    <th>Deadline</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            {{-- Skeleton loading state --}}
                            <tbody>
                                @php
                                    $widths = ['w-25', 'w-50', 'w-75', 'w-100'];
                                @endphp


                                @for ($i = 0; $i < 5; $i++)
                                    <tr>
                                        @for ($j = 0; $j < 6; $j++)
                                            <td class="skeleton-cell">
                                                <div class="skeleton {{ $widths[array_rand($widths)] }}"></div>
                                            </td>
                                        @endfor
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                    <div class="table-responsive" wire:loading.remove>

                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Job Title</th>
                                    <th>Department</th>
                                    <th>Location</th>
                                    <th>Posted Date</th>
                                    <th>Deadline</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                {{-- Actual content once loaded --}}
                                @forelse ($section['jobs'] as $job)
                                    <tr>
                                        <td>
                                            <div>
                                                <small>
                                                    @if (\Carbon\Carbon::parse($job->date_opened)->gt(now()->subDays(4)))
                                                        <span class="badge font-weight-bold" style="background-color: white; color: #A7303A; border: 1px solid #d6d6d6">New</span>
                                                    @endif
                                                    @if ($job->urgent)
                                                        <span class="badge font-weight-bold" style="background-color: #fde7f0; color: #A7303A;">Urgently hiring</span>
                                                    @endif
                                                    @if ($job->hiring_multiple_candidates)
                                                        <span class="badge font-weight-bold" style="background-color: #fde7f0; color: #A7303A;">Hiring multiple candidates</span>
                                                    @endif
                                                </small>
                                                @if (\Carbon\Carbon::parse($job->date_opened)->gt(now()->subDays(4)) || $job->urgent || $job->hiring_multiple_candidates)
                                                    <br>
                                                @endif
                                                <strong>{{ $job->jobTitle->title ?? 'N/A' }}</strong>
                                                <br><small class="text-muted">{{ $job->job_type }} • PHP {{ $job->salary }}</small>
                                            </div>
                                        </td>
                                        <td>{{ $job->departmentDivision->department_division ?? 'N/A' }}</td>
                                        <td>{{ $job->location->location ?? 'N/A' }}</td>
                                        <td>{{ optional($job->date_opened)->format('m-d-Y') ?? 'N/A' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($job->deadline)->format('m-d-Y') ?? 'N/A' }}</td>
                                        <td>
                                            <button class="btn btn-primary btn-sm" wire:click="showJobDetails({{ $job->id }})">
                                                View Job
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No Job Vacancy found for the selected criteria.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{-- Pagination --}}
                    {{ $id === 'apply' ? $jobVacancies->links() : $savedJobs->links() }}
                </div>
            </div>
        @endforeach

        {{-- modal section for apply and saved jobs --}}
        @if($showModal && $selectedJob)
            <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.4);">
                <div class="modal-dialog modal-lg modal-dialog-centered" style="max-width: 600px;">
                    <div class="modal-content" style="border-radius: 1rem; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
                        <div class="modal-header" style="border-bottom: none; padding: 1.5rem 2rem;">
                            <h5 class="modal-title fw-bold" style="font-size: 1.5rem; padding-right: 15px;">{{ $selectedJob->jobTitle->title }}</h5>
                            <small>
                                @if(\Carbon\Carbon::parse($selectedJob->date_opened)->gt(now()->subDays(4)))
                                    <span class="badge font-weight-bold" style="background-color: white; color: #9b1c52; border: 1px solid #d6d6d6">New</span>
                                @endif
                                @if ($selectedJob->urgent)
                                    <span class="badge font-weight-bold" style="background-color: #fde7f0; color: #9b1c52;">Urgently hiring</span>
                                @endif
                                @if ($selectedJob->hiring_multiple_candidates)
                                    <span class="badge font-weight-bold" style="background-color: #fde7f0; color: #9b1c52;">Hiring multiple candidates</span>
                                @endif
                            </small>
                            <button type="button" class="btn-close" wire:click="$set('showModal', false)" aria-label="Close"></button><br>
                        </div>
                        <div class="modal-body" style="padding: 1.5rem 2rem;">
                            <p class="mb-2"><strong class="text-muted">Department:</strong> {{ $selectedJob->departmentDivision->department_division }}</p>
                            <p class="mb-2"><strong class="text-muted">Location:</strong> {{ $selectedJob->location->location }}</p>
                            <p class="mb-2"><strong class="text-muted">Job Type:</strong> {{ $selectedJob->job_type }}</p>
                            <p class="mb-2"><strong class="text-muted">Salary:</strong> PHP {{ number_format($selectedJob->salary) }}</p>
                            <p class="mb-2"><strong class="text-muted">Job Description:</strong> {{ $selectedJob->remarks }}</p>
                            <hr class="my-3">
                            <p style="font-size: 0.95rem; color: #555;">{{ $selectedJob->description }}</p>
                        </div>
                        <div class="modal-footer d-flex justify-content-between border-0 px-4 pb-4">
                            <button class="btn btn-outline-secondary" wire:click="$set('showModal', false)">
                                <i class="fas fa-arrow-left me-1"></i> Return
                            </button>
                            <div>
                                @if($activePage == 'saved')
                                    <button class="btn btn-outline-danger me-2" wire:click="removeSaveJob({{ $selectedJob->id }})">
                                        <i class="fas fa-trash me-1"></i> Remove
                                    </button>
                                @else
                                    <button class="btn btn-outline-primary me-2" wire:click="saveJob({{ $selectedJob->id }})">
                                        <i class="fas fa-bookmark me-1"></i> Save Job
                                    </button>
                                @endif
                                <button id="showNotifApply" class="btn btn-primary apply-button" data-job-id="{{ $selectedJob->id }}">
                                    <i class="fas fa-paper-plane me-1"></i> Apply Now
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Profile Section -->
        <div id="profile-section" class="content-section" style="display: none;">
            <div class="content-header">
                <h1 class="welcome-text mb-2">Profile Settings</h1>
                <p class="text-muted mb-0">Manage your personal information and account settings.</p>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <div class="content-card">
                        <h4 class="card-title">
                            <i class="fas fa-user"></i>
                            Personal Information
                        </h4>
                        <form wire:submit.prevent method="post">
                            @csrf
                            <div class="row">
                                <div class="form-group col-md-4">
                                    <label>Last Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error("last_name") is-invalid @enderror" wire:model="last_name" placeholder="Last Name">
                                    @error("last_name") <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-md-4">
                                    <label>First Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error("first_name") is-invalid @enderror" wire:model="first_name" placeholder="First Name">
                                    @error("first_name") <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-md-4">
                                    <label>Middle Name</label>
                                    <input type="text" class="form-control" wire:model="middle_name" placeholder="Middle Name">
                                </div>

                                <div class="form-group col-md-2">
                                    <label>Suffix</label>
                                    <input type="text" class="form-control" wire:model="suffix" placeholder="Suffix (e.g., Jr., Sr., III)">
                                </div>

                                <div class="form-group col-md-2">
                                    <label>Sex <span class="text-danger">*</span></label>
                                    <select class="form-control @error("sex") is-invalid @enderror" wire:model="sex">
                                        <option hidden>-- Sex --</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                    </select>
                                    @error("sex") <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-md-4">
                                    <label>Email </label>
                                    <input type="text" class="form-control" wire:model="email" placeholder="Email">
                                    @error("email") <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-md-4">
                                    <label>Contact Number <span class="text-danger">*</span></label>
                                    <div class="input-group mb-2">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">+63</div>
                                        </div>
                                        <input type="text" class="form-control @error("phone_number") is-invalid @enderror" wire:model="phone_number" placeholder="Contact Number">
                                    </div>
                                    @error("phone_number") <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-md-4">
                                    <label>Date of Birth <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error("date_of_birth") is-invalid @enderror" wire:model="date_of_birth" placeholder="Date of Birth">
                                    @error("date_of_birth") <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-md-2">
                                    <label>Marital Status <span class="text-danger">*</span></label>
                                    <select class="form-control @error("marital_status") is-invalid @enderror" wire:model="marital_status">
                                        <option hidden>-- Marital Status --</option>
                                        <option value="single">Single</option>
                                        <option value="married">Married</option>
                                        <option value="widowed">Widowed</option>
                                        <option value="separated">Separated</option>
                                        <option value="divorced">Divorced</option>
                                        <option value="annulled">Annulled</option>
                                    </select>
                                    @error("marital_status") <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-md-2">
                                    <label>Citizenship <span class="text-danger">*</span></label>
                                    <select class="form-control @error("citizenship") is-invalid @enderror" wire:model="citizenship">
                                        <option hidden>-- Citizenship --</option>
                                        <option value="filipino">Filipino</option>
                                        <option value="non-filipino">Non-Filipino</option>
                                    </select>
                                    @error("citizenship") <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-md-2">
                                    <label>Region <span class="text-danger">*</span></label>
                                    <select class="form-control @error("region") is-invalid @enderror" wire:model="region">
                                        <option hidden>-- Region --</option>
                                        @foreach($regionList as $region)
                                            <option value="{{ $region['code'] }}">{{ $region['name'] }}</option>
                                        @endforeach
                                    </select>
                                    @error("region") <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                @if (isset($provinceList) && is_array($provinceList) && count($provinceList) > 0)
                                    <div class="form-group col-md-2">
                                        <label>Province <span class="text-danger">*</span></label>
                                        <select class="form-control @error("province") is-invalid @enderror"
                                            @if(!$provinceList ?? [] || count($provinceList) === 0) disabled @endif wire:model="province">
                                            <option hidden>-- Province --</option>
                                            @foreach($provinceList ?? [] as $province)
                                                <option value="{{ $province['code'] }}">{{ $province['name'] }}</option>
                                            @endforeach
                                        </select>
                                        @error("province") <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                @endif

                                <div class="form-group col-md-2">
                                    <label>City/Municipality<span class="text-danger">*</span></label>
                                    <select class="form-control @error("city") is-invalid @enderror" @if(empty($cityList ?? [])) disabled @endif wire:model="city">
                                        <option hidden>-- City/Municipality--</option>
                                        @foreach($cityList ?? [] as $city)
                                            <option value="{{ $city['code'] }}">{{ $city['name'] }}</option>
                                        @endforeach
                                    </select>
                                    @error("city") <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-md-2">
                                    <label>Barangay <span class="text-danger">*</span></label>
                                    <select class="form-control @error("barangay") is-invalid @enderror" @if(empty($barangayList ?? [])) disabled @endif wire:model="barangay">
                                        <option hidden>-- Barangay --</option>
                                        @foreach($barangayList ?? [] as $barangay)
                                            <option value="{{ $barangay['code'] }}">{{ $barangay['name'] }}</option>
                                        @endforeach
                                    </select>
                                    @error("barangay") <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-md-2">
                                    <label>Street </label>
                                    <input type="text" class="form-control @error("street_address") is-invalid @enderror" wire:model="street_address" placeholder="Street">
                                    @error("street_address") <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-md-2">
                                    <label>Zip Code </label>
                                    <input type="text" class="form-control @error("zip_code") is-invalid @enderror" wire:model="zip_code" placeholder="Zip Code">
                                    @error("zip_code") <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-md-4">
                                    <label>Educational Attainment <span class="text-danger">*</span></label>
                                    <select class="form-control" wire:model="educational_attainment">
                                        <option hidden>-- Educational Attainment --</option>
                                        <option value="none" hidden>None</option>
                                        <option value="elementary">Elementary</option>
                                        <option value="high_school">High School</option>
                                        <option value="senior_high_school">Senior High School</option>
                                        <option value="vocational">Vocational/Technical</option>
                                        <option value="associate">Associate Degree</option>
                                        <option value="college">College</option>
                                        <option value="undergraduate">College Undergraduate</option>
                                    </select>
                                    @error("educational_attainment") <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-md-4">
                                    <label>Course/Field of Study/Programme </label>
                                    <input type="text" class="form-control" wire:model="programme" placeholder="Field of Study">
                                    @error("programme") <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-md-4">
                                    <label>School </label>
                                    <input type="text" class="form-control" wire:model="school" placeholder="School">
                                    @error("school") <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-md-4">
                                    <label>Upload Resume</label>
                                    <input type="file" class="form-control-file" wire:model="resume">

                                    @error("resume")
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror

                                    {{-- Show existing resume if not updating --}}
                                    @if(is_string($resume) && $resume)
                                        <p class="text-dark mt-1">
                                        Existing File: {{ basename($resume) }}
                                        </p>
                                        <a href="{{ Storage::disk('public')->url($resume) }}" target="_blank" class="btn btn-sm btn-secondary mt-1">
                                        <i class="fas fa-eye"></i> View
                                        </a>
                                    @elseif(isset($resume) && $resume instanceof \Livewire\TemporaryUploadedFile)
                                        <p class="text-dark mt-1">
                                        Selected: {{ $resume->getClientOriginalName() }}
                                        </p>
                                        @if(str_ends_with(strtolower($resume->getClientOriginalExtension()), 'pdf'))
                                        <a href="{{ $resume->temporaryUrl() }}" target="_blank" class="btn btn-sm btn-secondary mt-1">
                                            <i class="fas fa-eye"></i> Preview
                                        </a>
                                        @endif
                                    @endif
                                    <small class="form-text text-danger text-sm">
                                        Accepted formats: PDF, DOCX, DOC. Max size: 4MB.
                                    </small>
                                </div>
                            </div>
                            {{-- <button type="submit" class="btn btn-primary">Update Profile</button> --}}
                        </form>
                        <div class="col-md-4 ml-auto">
                            <button id="showNotif" class="btn btn-primary form-control">
                            <i class="fas fa-user-edit"></i> Update Profile
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="content-card">
                        <h4 class="card-title">
                            <i class="fas fa-shield-alt"></i>
                            Account Security
                        </h4>
                        <form wire:submit.prevent method="post">

                            <div class="mb-3">
                                <label class="form-label">Current Password</label>
                                <input type="password" class="form-control" wire:model="password">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" class="form-control" wire:model="new_password">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" wire:model="new_password_confirmation">
                            </div>
                        </form>
                        <div class="col-md-12 ml-auto">
                            <button id="showNotifChangePassword" class="btn btn-primary form-control w-100">
                            <i class="fas fa-user-edit"></i> Change Password
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')

  <script>
    function setActiveSection(section) {
        localStorage.setItem('activeSection', section);
        showSection(section);
    }

    function showSection(section) {
        const sections = document.querySelectorAll('.content-section');
        sections.forEach(sec => sec.style.display = 'none');

        const target = document.getElementById(`${section}-section`);
        if (target) target.style.display = 'block';

        document.querySelectorAll('.nav-link').forEach(link => link.classList.remove('active'));
        const activeLink = [...document.querySelectorAll('.nav-link')].find(link => link.innerText.trim().toLowerCase().includes(section));
        if (activeLink) activeLink.classList.add('active');
    }

    document.addEventListener('DOMContentLoaded', () => {
        const savedSection = localStorage.getItem('activeSection') || 'dashboard';
        showSection(savedSection);
    });

    // 🔁 Restore section after Livewire updates
    document.addEventListener('livewire:load', () => {
        Livewire.hook('message.processed', () => {
            const savedSection = localStorage.getItem('activeSection') || 'dashboard';
            showSection(savedSection);
        });
    });

    @if(session()->has('already_exist'))
      Swal.fire(
        'Failed!',
        '{!! session('already_exist') !!}',
        'error'
      );
    @endif

    @if (session()->has('success'))

      Swal.fire(
        'Success!',
        '{{ session('success') }}',
        'success'
      );

    @elseif(session()->has('failed'))

      Swal.fire(
        'Failed!',
        '{{ session('failed') }}',
        'error'
      );

    @endif

    Livewire.on('showSuccessDialog', data => {
      Swal.fire(
        data.title,
        data.text,
        'success'
      );
    });

    $(document).ready(function() {
      $("#showNotifChangePassword").click(function() {
        Swal.fire({
          title: 'Change Password?',
          text: "Are you sure you want to change your password?",
          icon: 'question',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Yes, add it!',
          allowOutsideClick: false,
          allowEscapeKey: false
        }).then((result) => {
          if (result.dismiss === Swal.DismissReason.cancel) {
            Swal.fire({
              title: 'Action Cancelled',
              icon: 'error',
              timer: 2000,
              timerProgressBar: true,
              showConfirmButton: true
            });
          } else {
            Livewire.emit('editPassword'); // emit an event to submit the Livewire form
          }
        });
      });
    });

    @if(session()->has('success_two'))
      Swal.fire({
        title: '{{ session('success_two') }}',
        html: '<p>You Will Now Leave This Page After Confirmation.</p>',
        icon: 'success',
        confirmButtonText: 'Yes',
        cancelButtonText: 'No',
        cancelButtonColor: '#d33',
      }).then((result) => {
        if (result.isConfirmed) {
          window.close();
        }
      });
    @endif

    $(document).ready(function() {
      $("#showNotif").click(function() {
        Swal.fire({
          title: 'Are you sure?',
          text: "You want to edit your Profile?",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Yes, update it!',
          allowOutsideClick: false,
          allowEscapeKey: false
        }).then((result) => {
          if (result.dismiss === Swal.DismissReason.cancel) {
            Swal.fire({
              title: 'Action Cancelled',
              icon: 'error',
              timer: 2000,
              timerProgressBar: true,
              showConfirmButton: true
            });
          } else {
            Livewire.emit('editRecord'); // emit an event to submit the Livewire form
          }
        });
      });
    });

    $(document).on('click', '.apply-button', function () {
        const jobId = $(this).data('job-id');

        Swal.fire({
            title: 'Apply for this Job?',
            text: "Are you sure you want to submit your application?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, apply now!',
            allowOutsideClick: false,
            allowEscapeKey: false
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.emit('applyNow', jobId); // emit with job ID
            } else {
                Swal.fire({
                    title: 'Application Cancelled',
                    icon: 'info',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        });
    });

  </script>
@endpush
