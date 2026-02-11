<div class="card">
  <form wire:submit.prevent method="post">
    @csrf
    <div class="card-body">

      <div class="form-group row">
        <label for="" class="col-sm-1 col-form-label text-right text-dark">{{ __('Job Vacancy/Title') }}<span class="text-danger"> *</span></label>
        <div class="col-sm-3">
          <select class="form-control @error('job_vacancy_id') is-invalid @enderror" autofocus placeholder="1" wire:model="job_vacancy_id">
            <option class="text-center" hidden selected>-- Select Job Title --</option>
            @foreach($job_vacancy_list as $job_vacancy)
              <option class="text-center" value="{{ $job_vacancy->id }}">{{ $job_vacancy->jobTitle->title }}</option>
            @endforeach
          </select>
          <span class="text-danger">@error('job_vacancy_id') {{ "* ". $message . "!" }} @enderror</span>
        </div>

        <label for="" class="col-sm-1 col-form-label text-right text-dark">{{ __('Department') }}</label>
        <div class="col-sm-3">
          <input type="text" class="form-control" autofocus placeholder="Department" wire:model="department_division" disabled>
        </div>

        <label for="" class="col-sm-1 col-form-label text-right text-dark">{{ __('Hiring Manager') }}</label>
        <div class="col-sm-3">
          <input type="text" class="form-control" autofocus placeholder="Hiring Manager" wire:model="hiring_manager" disabled>
        </div>
      </div>

      <div class="form-group row">
        <label for="" class="col-sm-1 col-form-label text-right text-dark">{{ __('Location') }}</label>
        <div class="col-sm-3">
          <input type="text" class="form-control" autofocus placeholder="Location" wire:model="location" disabled>
        </div>
      </div>

      <div class="form-group row">
        <label for="" class="col-sm-1 col-form-label text-right text-dark">{{ __('Posting Date') }}</label>
        <div class="col-sm-3">
          <input type="date" class="form-control" autofocus placeholder="Posting Date" wire:model="date_opened" disabled>
        </div>
        <label for="" class="col-sm-1 col-form-label text-right text-dark">{{ __('Target Fill Date') }}</label>
        <div class="col-sm-3">
          <input type="date" class="form-control" autofocus placeholder="Target Fill Date" wire:model="target_fill_date" disabled>
        </div>
        <label for="" class="col-sm-1 col-form-label text-right text-dark">{{ __(key: 'Deadline') }}</label>
        <div class="col-sm-3">
          <input type="date" class="form-control" autofocus placeholder="Deadline" wire:model="deadline" disabled>
        </div>
      </div>

      <div class="form-group row">
        <label for="" class="col-sm-1 col-form-label text-right text-dark">{{ __('Job Type') }}</label>
        <div class="col-sm-3">
          <input type="text" class="form-control" autofocus placeholder="Job Type" wire:model="job_type" disabled>
        </div>
        <label for="" class="col-sm-1 col-form-label text-right text-dark">{{ __('Job Level') }}</label>
        <div class="col-sm-3">
          <input type="text" class="form-control" autofocus placeholder="Job Level" wire:model="job_level" disabled>
        </div>
        <label for="" class="col-sm-1 col-form-label text-right text-dark">{{ __('Salary Range') }}</label>
        <div class="col-sm-3">
          <input type="text" class="form-control" autofocus placeholder="Salary Range" wire:model="salary" disabled>
        </div>
      </div>

      <div class="form-group row">
        <label for="" class="col-sm-1 col-form-label text-right text-dark">{{ __('Date Closed') }}</label>
        <div class="col-sm-3">
          <input type="date" class="form-control" autofocus placeholder="Date Closed" wire:model="date_closed" disabled>
        </div>
        <label for="" class="col-sm-1 col-form-label text-right text-dark">{{ __('Days Open') }}</label>
        <div class="col-sm-3">
          <input type="text" class="form-control" autofocus placeholder="Days Open" wire:model="days_open" disabled>
        </div>
        <label for="" class="col-sm-1 col-form-label text-right text-dark">{{ __('Status') }}</label>
        <div class="col-sm-3">
          <span class="badge" style="background-color: {{ $status_color }}; color: white;">{{ $status }}</span>
        </div>
      </div>

      <div class="form-group row card">
        <div class="col-md-11 ml-auto mr-auto mb-3 text-center">
          <div class="card-header">
            <h3 class="card-title text-dark">
                <i class="fas fa-user-tie"></i>
                <i class="fas fa-plus" style="font-size: 10px;"></i>
                {{ __('Candidates') }}
            </h3>
          </div>
        </div>
        <div class="card-body">
          @foreach ($this->paginatedCandidates as $i => $candidate)
          @php $key = ($currentPage - 1) * $perPage + $i; @endphp
            <div class="card mb-3">
              <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                <strong>Candidate #{{ $key + 1 }}</strong>
                <button type="button" class="btn btn-danger btn-sm" tooltip="Remove this Candidate" wire:click="removeCandidate({{ $key }})" style="background-color: red; color: white;">
                  <i class="fas fa-trash-alt"></i>
                </button>
              </div>

              <div class="card-body row">
                <div class="form-group col-md-4">
                  <label>Last Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control @error("candidates.$key.last_name") is-invalid @enderror" wire:model="candidates.{{ $key }}.last_name" placeholder="Last Name">
                  @error("candidates.$key.last_name") <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group col-md-4">
                  <label>First Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control @error("candidates.$key.first_name") is-invalid @enderror" wire:model="candidates.{{ $key }}.first_name" placeholder="First Name">
                  @error("candidates.$key.first_name") <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group col-md-4">
                  <label>Middle Name</label>
                  <input type="text" class="form-control" wire:model="candidates.{{ $key }}.middle_name" placeholder="Middle Name">
                </div>

                <div class="form-group col-md-2">
                  <label>Suffix</label>
                  <input type="text" class="form-control" wire:model="candidates.{{ $key }}.suffix" placeholder="Suffix (e.g., Jr., Sr., III)">
                </div>

                <div class="form-group col-md-2">
                  <label>Sex <span class="text-danger">*</span></label>
                  <select class="form-control @error("candidates.$key.sex") is-invalid @enderror" wire:model="candidates.{{ $key }}.sex">
                    <option hidden>-- Sex --</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                  </select>
                  @error("candidates.$key.sex") <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group col-md-4">
                  <label>Application Date</label>
                  <input type="date" class="form-control" wire:model="candidates.{{ $key }}.application_date">
                </div>

                <div class="form-group col-md-4">
                  <label>Email </label>
                  <input type="text" class="form-control" wire:model="candidates.{{ $key }}.email" placeholder="Email">
                  @error("candidates.$key.email") <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group col-md-4">
                  <label>Contact Number <span class="text-danger">*</span></label>
                    <div class="input-group mb-2">
                      <div class="input-group-prepend">
                        <div class="input-group-text">+63</div>
                      </div>
                      <input type="text" class="form-control @error("candidates.$key.phone_number") is-invalid @enderror" wire:model="candidates.{{ $key }}.phone_number" placeholder="Contact Number">
                    </div>
                    @error("candidates.$key.phone_number") <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group col-md-4">
                  <label>Date of Birth <span class="text-danger">*</span></label>
                  <input type="date" class="form-control @error("candidates.$key.date_of_birth") is-invalid @enderror" wire:model="candidates.{{ $key }}.date_of_birth" placeholder="Date of Birth">
                  @error("candidates.$key.date_of_birth") <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group col-md-2">
                  <label>Marital Status <span class="text-danger">*</span></label>
                  <select class="form-control @error("candidates.$key.marital_status") is-invalid @enderror" wire:model="candidates.{{ $key }}.marital_status">
                    <option hidden>-- Marital Status --</option>
                    <option value="single">Single</option>
                    <option value="married">Married</option>
                    <option value="widowed">Widowed</option>
                    <option value="separated">Separated</option>
                    <option value="divorced">Divorced</option>
                    <option value="annulled">Annulled</option>
                  </select>
                  @error("candidates.$key.marital_status") <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group col-md-2">
                  <label>Citizenship <span class="text-danger">*</span></label>
                  <select class="form-control @error("candidates.$key.citizenship") is-invalid @enderror" wire:model="candidates.{{ $key }}.citizenship">
                    <option hidden>-- Citizenship --</option>
                    <option value="filipino">Filipino</option>
                    <option value="non-filipino">Non-Filipino</option>
                  </select>
                  @error("candidates.$key.citizenship") <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group col-md-2">
                  <label>Region <span class="text-danger">*</span></label>
                  <select class="form-control @error("candidates.$key.region") is-invalid @enderror" wire:model="candidates.{{ $key }}.region">
                    <option hidden>-- Region --</option>
                    @foreach($regions as $region)
                        <option value="{{ $region['code'] }}">{{ $region['name'] }}</option>
                    @endforeach
                  </select>
                  @error("candidates.$key.region") <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                @if (isset($candidateProvinces[$key]) && is_array($candidateProvinces[$key]) && count($candidateProvinces[$key]) > 0)
                    <div class="form-group col-md-2">
                        <label>Province <span class="text-danger">*</span></label>
                        <select class="form-control @error("candidates.$key.province") is-invalid @enderror"
                            @if(!$candidateProvinces[$key] ?? [] || count($candidateProvinces[$key]) === 0) disabled @endif wire:model="candidates.{{ $key }}.province">
                            <option hidden>-- Province --</option>
                            @foreach($candidateProvinces[$key] ?? [] as $province)
                                <option value="{{ $province['code'] }}">{{ $province['name'] }}</option>
                            @endforeach
                        </select>
                        @error("candidates.$key.province") <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                @endif

                <div class="form-group col-md-2">
                  <label>City/Municipality<span class="text-danger">*</span></label>
                  <select class="form-control @error("candidates.$key.city") is-invalid @enderror" @if(empty($candidateCities[$key] ?? [])) disabled @endif wire:model="candidates.{{ $key }}.city">
                    <option hidden>-- City/Municipality--</option>
                    @foreach($candidateCities[$key] ?? [] as $city)
                        <option value="{{ $city['code'] }}">{{ $city['name'] }}</option>
                    @endforeach
                  </select>
                  @error("candidates.$key.city") <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group col-md-2">
                  <label>Barangay <span class="text-danger">*</span></label>
                  <select class="form-control @error("candidates.$key.barangay") is-invalid @enderror" @if(empty($candidateBarangays[$key] ?? [])) disabled @endif wire:model="candidates.{{ $key }}.barangay">
                    <option hidden>-- Barangay --</option>
                    @foreach($candidateBarangays[$key] ?? [] as $barangay)
                        <option value="{{ $barangay['code'] }}">{{ $barangay['name'] }}</option>
                    @endforeach
                  </select>
                  @error("candidates.$key.barangay") <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group col-md-2">
                  <label>Street </label>
                  <input type="text" class="form-control" wire:model="candidates.{{ $key }}.street_address" placeholder="Street">
                  @error("candidates.$key.street_address") <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group col-md-2">
                  <label>Zip Code </label>
                  <input type="text" class="form-control" wire:model="candidates.{{ $key }}.zip_code" placeholder="Zip Code">
                  @error("candidates.$key.zip_code") <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group col-md-4">
                  <label>Educational Attainment <span class="text-danger">*</span></label>
                  <select class="form-control" wire:model="candidates.{{ $key }}.educational_attainment">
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
                  @error("candidates.$key.educational_attainment") <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group col-md-4">
                  <label>Course/Field of Study/Programme </label>
                  <input type="text" class="form-control" wire:model="candidates.{{ $key }}.programme" placeholder="Field of Study">
                  @error("candidates.$key.programme") <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group col-md-4">
                  <label>School </label>
                  <input type="text" class="form-control" wire:model="candidates.{{ $key }}.school" placeholder="School">
                  @error("candidates.$key.school") <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group col-md-4">
                  <label>Status <span class="text-danger">*</span></label>
                  <select class="form-control" wire:model="candidates.{{ $key }}.recruitment_status_id">
                    <option hidden>-- Status --</option>
                    @foreach($status_list as $status)
                      <option value="{{ $status->id }}">{{ $status->status }}</option>
                    @endforeach
                  </select>
                </div>

                <div class="form-group col-md-4">
                  <label>Stage <span class="text-danger">*</span></label>
                  <select class="form-control" wire:model="candidates.{{ $key }}.recruitment_stage_id">
                    <option hidden>-- Stage --</option>
                    @foreach($stage_list as $stage)
                      <option value="{{ $stage->id }}">{{ $stage->stage }}</option>
                    @endforeach
                  </select>
                </div>

                <div class="form-group col-md-4">
                  <label>Date Hired</label>
                  <input type="date" class="form-control" wire:model="candidates.{{ $key }}.date_hired">
                </div>

                <div class="form-group col-md-4">
                  <label>Upload Resume</label>
                  <input type="file" class="form-control-file" wire:model="candidates.{{ $key }}.resume">

                  @error("candidates.$key.resume")
                    <span class="text-danger">{{ $message }}</span>
                  @enderror

                  {{-- Show existing resume if not updating --}}
                  @if(is_string($candidates[$key]['resume']) && $candidates[$key]['resume'])
                    <p class="text-dark mt-1">
                      Existing File: {{ basename($candidates[$key]['resume']) }}
                    </p>
                    <a href="{{ Storage::disk('public')->url($candidates[$key]['resume']) }}" target="_blank" class="btn btn-sm btn-secondary mt-1">
                      <i class="fas fa-eye"></i> View
                    </a>
                  @elseif(isset($candidates[$key]['resume']) && $candidates[$key]['resume'] instanceof \Livewire\TemporaryUploadedFile)
                    <p class="text-dark mt-1">
                      Selected: {{ $candidates[$key]['resume']->getClientOriginalName() }}
                    </p>
                    @if(str_ends_with(strtolower($candidates[$key]['resume']->getClientOriginalExtension()), 'pdf'))
                      <a href="{{ $candidates[$key]['resume']->temporaryUrl() }}" target="_blank" class="btn btn-sm btn-secondary mt-1">
                        <i class="fas fa-eye"></i> Preview
                      </a>
                    @endif
                  @endif
                  <small class="form-text text-danger text-sm">
                    Accepted formats: PDF, DOCX, DOC. Max size: 4MB.
                  </small>
                </div>
              </div>
            </div>
          @endforeach

          <div class="form-group row text-center">
            <div class="col-sm-2 mx-auto">
              <button type="button" class="btn btn-primary form-control" tooltip="Add Candidate" wire:click="addCandidate" style="background: #0D6FFC; color: white; width: 45px;">
                <i class="fas fa-plus"></i>
              </button>
              <div class="d-flex justify-content-center align-items-center mt-3">
                <button wire:click="previousPage" class="btn btn-secondary form-control btn-sm me-2" @if($currentPage == 1) disabled @endif>&laquo;</button>

                @for ($page = 1; $page <= $this->totalPages; $page++)
                  <button wire:click="goToPage({{ $page }})"
                    class="btn btn-sm form-control me-1 {{ $page === $currentPage ? 'btn-primary' : 'btn-outline-primary' }}" style="{{ $page === $currentPage ? 'background-color: #007BFF; color: white;' : '' }}">
                    {{ $page }}
                  </button>
                @endfor

                <button wire:click="nextPage" class="btn btn-secondary form-control btn-sm ms-2" @if($currentPage == $this->totalPages) disabled @endif>&raquo;</button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="form-group row">
        <label for="" class="col-sm-1 col-form-label text-right text-dark">{{ __('Remarks') }}<span class="text-danger"> *</span></label>
        <div class="col-sm-11">
          <textarea type="text" class="form-control @error('remarks') is-invalid @enderror" autofocus placeholder="Remarks" wire:model="remarks"></textarea>
          <span class="text-danger">
            @error('remarks') {{ "* ". $message }} @enderror
          </span>
        </div>
      </div>
    </div>
  </form>
  <div class="col-md-5 ml-auto">
    <a href="{{ route('job.title.list') }}" class="btn btn-danger"><i class="fas fa-times"></i> Cancel</a>
    <button id="showNotif" class="btn btn-primary form-control" style="max-width: 200px;">
      <i class="fas fa-plus"></i> Update Recruitment Data
    </button>
  </div>
</div>

@push('scripts')
  <script>
    @if(session()->has('already_exist'))
        Swal.fire(
        'Failed!',
        '{!! session('already_exist') !!}',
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
      $("#showNotif").click(function() {
        Swal.fire({
          title: 'Are you sure?',
          text: "You want to edit this item?",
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
  </script>
@endpush
