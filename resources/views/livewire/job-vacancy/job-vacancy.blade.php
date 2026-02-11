<div class="card">
  @php
    if(isset($_GET['via'])){
      $via_item = $_GET['via'];
    }
  @endphp
  <form wire:submit.prevent method="post">
    @csrf
    <div class="card-body">

      <div class="form-group row">
        <label for="" class="col-sm-1 col-form-label text-right text-dark">{{ __('Job Title') }}<span class="text-danger"> *</span></label>
        <div class="col-sm-3">
          <select class="form-control @error('job_title_id') is-invalid @enderror" autofocus placeholder="1" wire:model="job_title_id">
            <option class="text-center" hidden selected>-- Select Job Title --</option>
            @foreach($job_title_list as $job_title)
              <option class="text-center" value="{{ $job_title->id }}">{{ $job_title->title }}</option>
            @endforeach
          </select>
          <span class="text-danger">@error('job_title_id') {{ "* ". $message . "!" }} @enderror</span>
        </div>

        <label for="" class="col-sm-1 col-form-label text-right text-dark">{{ __('Department') }}<span class="text-danger"> *</span></label>
        <div class="col-sm-3">
          <select class="form-control @error('department_id') is-invalid @enderror" autofocus placeholder="1" wire:model="department_id">
            <option class="text-center" hidden selected>-- Select Department --</option>
            @foreach($department_list as $department)
              <option class="text-center" value="{{ $department->id }}">{{ $department->department_division }}</option>
            @endforeach
          </select>
          <span class="text-danger">@error('department_id') {{ "* ". $message . "!" }} @enderror</span>
        </div>

        <label for="" class="col-sm-1 col-form-label text-right text-dark">{{ __('Location') }}<span class="text-danger"> *</span></label>
        <div class="col-sm-3">
          <select class="form-control @error('location_id') is-invalid @enderror" autofocus placeholder="1" wire:model="location_id">
            <option class="text-center" hidden selected>-- Select Location --</option>
            @foreach($location_list as $location)
              <option class="text-center" value="{{ $location->id }}">
                {{ $location->location }}
              </option>
            @endforeach
          </select>
          <span class="text-danger">@error('hiring_manager_id') {{ "* ". $message . "!" }} @enderror</span>
        </div>
      </div>
      <div class="form-group row">

        <label for="" class="col-sm-1 col-form-label text-right text-dark">{{ __('Hiring Manager') }}<span class="text-danger"> *</span></label>
        <div class="col-sm-3">
          <select class="form-control @error('hiring_manager_id') is-invalid @enderror" autofocus placeholder="1" wire:model="hiring_manager_id">
            <option class="text-center" hidden selected>-- Select Hiring Manager --</option>
            @foreach($hiring_manager_list as $hiring_manager)
              <option class="text-center" value="{{ $hiring_manager->id }}">
                {{ $hiring_manager->honorific }} {{ $hiring_manager->first_name }} {{ $hiring_manager->last_name }} {{ $hiring_manager->suffix }}
              </option>
            @endforeach
          </select>
          <span class="text-danger">@error('hiring_manager_id') {{ "* ". $message . "!" }} @enderror</span>
        </div>

        <label for="" class="col-sm-1 col-form-label text-right text-dark">{{ __('Job Type') }}</label>
        <div class="col-sm-3">
          <input type="text" class="form-control @error('job_type') is-invalid @enderror" autofocus placeholder="Job Type(e.g. Full Time, Part Time)" wire:model="job_type">
          <span class="text-danger">
            @error('job_type') {{ "* ". $message }} @enderror
          </span>
        </div>

        <label for="" class="col-sm-1 col-form-label text-right text-dark">{{ __('Job Level') }}</label>
        <div class="col-sm-3">
          <input type="text" class="form-control @error('job_level') is-invalid @enderror" autofocus placeholder="Job Level" wire:model="job_level">
          <span class="text-danger">
            @error('job_level') {{ "* ". $message }} @enderror
          </span>
        </div>

      </div>

      <div class="form-group row">
        <label for="" class="col-sm-1 col-form-label text-right text-dark">{{ __('Salary Range(₱)') }}</label>
        <div class="col-sm-3">
          <input type="text" class="form-control @error('salary') is-invalid @enderror" autofocus placeholder="Salary Range(e.g. ₱123,456 - ₱987,654)" wire:model="salary">
          <span class="text-danger">
            @error('salary') {{ "* ". $message }} @enderror
          </span>
        </div>
      </div>

      <div class="form-group row">
        <label for="" class="col-sm-1 col-form-label text-right text-dark">{{ __('Posting Date') }}<span class="text-danger"> *</span></label>
        <div class="col-sm-3">
          <input type="date" class="form-control @error('date_opened') is-invalid @enderror" autofocus placeholder="Posting Date" wire:model="date_opened">
          <span class="text-danger">
            @error('date_opened') {{ "* ". $message }} @enderror
          </span>
        </div>

        <label for="" class="col-sm-1 col-form-label text-right text-dark">{{ __('Target Fill Date') }}</label>
        <div class="col-sm-3">
          <input type="date" class="form-control @error('target_fill_date') is-invalid @enderror" autofocus placeholder="Target Fill Date" wire:model="target_fill_date">
          <span class="text-danger">
            @error('target_fill_date') {{ "* ". $message }} @enderror
          </span>
        </div>

        <label for="" class="col-sm-1 col-form-label text-right text-dark">{{ __('Status') }}<span class="text-danger"> *</span></label>
        <div class="col-sm-3">
          <select class="form-control @error('tracker_status_id') is-invalid @enderror" autofocus placeholder="1" wire:model="tracker_status_id">
            <option class="text-center" hidden selected>-- Select Status --</option>
            @foreach($tracker_status_list as $tracker_status)
              <option class="text-center" value="{{ $tracker_status->id }}" style="color: {{ $tracker_status->color }}; font-weight: bold">{{ $tracker_status->status }}</option>
            @endforeach
          </select>
          <span class="text-danger">@error('tracker_status_id') {{ "* ". $message . "!" }} @enderror</span>
        </div>
      </div>

      <div class="form-group row">
        <label for="" class="col-sm-1 col-form-label text-right text-dark">{{ __('Days Open') }}</label>
        <div class="col-sm-3">
          <input type="text" class="form-control @error('days_open') is-invalid @enderror" autofocus placeholder="Days Open" wire:model="days_open" />
          <span class="text-danger">
              @error('days_open') {{ "* ". $message }} @enderror
          </span>
        </div>
        <label for="" class="col-sm-1 col-form-label text-right text-dark">{{ __('Deadline') }}</label>
        <div class="col-sm-3">
          <input type="date" class="form-control @error('deadline') is-invalid @enderror" autofocus placeholder="Deadline" wire:model="deadline" />
          <span class="text-danger">
            @error('deadline') {{ "* ". $message }} @enderror
          </span>
        </div>

      </div>

      <div class="form-group row">
        <label for="" class="col-sm-2 col-form-label text-right text-dark">{{ __('Urgent?') }}</label>
        <div class="col-sm-2">
          <input type="checkbox" class="form-control @error('urgent') is-invalid @enderror" autofocus placeholder="Urgent?" wire:model="urgent" />
          <span class="text-danger">
            @error('urgent') {{ "* ". $message }} @enderror
          </span>
        </div>
      </div>

      <div class="form-group row">
        <label for="" class="col-sm-2 col-form-label text-right text-dark">{{ __('Hiring Multiple Candidates?') }}</label>
        <div class="col-sm-2">
          <input type="checkbox" class="form-control @error('hiring_multiple_candidates') is-invalid @enderror" autofocus placeholder="Hiring Multiple Candidates?" wire:model="hiring_multiple_candidates" />
          <span class="text-danger">
            @error('hiring_multiple_candidates') {{ "* ". $message }} @enderror
          </span>
        </div>
      </div>

      <div class="form-group row">
        <label for="" class="col-sm-1 col-form-label text-right text-dark">{{ __('Remarks') }}</label>
        <div class="col-sm-11">
          <textarea type="text" class="form-control @error('remarks') is-invalid @enderror" autofocus placeholder="Remarks" wire:model="remarks"></textarea>
          <span class="text-danger">
            @error('remarks') {{ "* ". $message }} @enderror
          </span>
        </div>
      </div>
    </div>
  </form>
  <div class="col-md-4 ml-auto">
    <button id="showNotif" class="btn btn-primary form-control">
      <i class="fas fa-plus"></i> Create Job Vacancy Tracker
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
      $("#showNotif").click(function() {
        Swal.fire({
          title: 'Are you sure?',
          text: "You want to create new recruitment data?",
          icon: 'warning',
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
            Livewire.emit('createNewRecord'); // emit an event to submit the Livewire form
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
  </script>
@endpush
