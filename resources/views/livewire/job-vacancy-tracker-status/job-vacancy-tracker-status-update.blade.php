<div class="card">
  <form wire:submit.prevent method="post">
    @csrf
    <div class="card-body">
      <div class="form-group row">
        <label for="" class="col-sm-1 col-form-label text-right">{{ __('Job Vacancy Tracker Status') }}<span class="text-danger"> *</span></label>
        <div class="col-sm-3">
          <input type="text" class="form-control @error('status') is-invalid @enderror
              {{ session()->has('already_exist')? 'is-invalid' : '' }}" autofocus placeholder="Job Vacancy Tracker Status" wire:model="status">

          <span class="text-danger">
            @error('status') {{ "* ". $message }} @enderror
            @if(session()->has('already_exist'))
              <p>* {!! session('already_exist') !!}</p>
            @endif
          </span>
        </div>

        <label for="" class="col-sm-1 col-form-label text-right">{{ __('Status Color') }}<span class="text-danger"> *</span></label>
        <div class="col-sm-3">
          <input type="color" class="form-control @error('color') is-invalid @enderror" placeholder="Status Color" wire:model="color">
          @error('color')
          <p class="text-danger">* {{ $message }} </p>
          @enderror
        </div>

        <label for="" class="col-sm-1 col-form-label text-right">{{ __('Description') }}</label>
        <div class="col-sm-3">
          <input type="text" class="form-control @error('description') is-invalid @enderror" autofocus placeholder="Description" wire:model="description">
          @error('description')
          <p class="text-danger">* {{ $message }} </p>
          @enderror
        </div>
      </div>
    </div>
  </form>
  <div class="col-md-5 ml-auto">
    <a href="{{ route('job.vacancy.tracker.status.list') }}" class="btn btn-danger"><i class="fas fa-times"></i> Cancel</a>
    <button id="showNotif" class="btn btn-success form-control" style="max-width: 300px;">
      <i class="fas fa-plus"></i> Update Job Vacancy Tracker Status
    </button>
  </div>
</div>

@push('scripts')
  <script>
    @if(session()->has('already_exist'))
        Swal.fire(
        'Failed!',
        '{!! session("already_exist") !!}',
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
