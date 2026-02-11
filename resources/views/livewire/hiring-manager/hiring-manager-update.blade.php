<div class="card">
  <form wire:submit.prevent method="post">
    @csrf
    <div class="card-body">
      <div class="form-group row">
        <label for="" class="col-sm-1 col-form-label text-right">{{ __('Honorifics') }}<span class="text-danger"> *</span></label>
        <div class="col-sm-3">
          <input type="text" class="form-control @error('honorifics') is-invalid @enderror" autofocus placeholder="Honorifics" wire:model="honorifics">

          <span class="text-danger">
            @error('honorifics') {{ "* ". $message }} @enderror
          </span>
        </div>

        <label for="" class="col-sm-1 col-form-label text-right">{{ __('Last Name') }}<span class="text-danger"> *</span></label>
        <div class="col-sm-3">
          <input type="text" class="form-control @error('last_name') is-invalid @enderror" autofocus placeholder="Last Name" wire:model="last_name">

          <span class="text-danger">
            @error('last_name') {{ "* ". $message }} @enderror
          </span>
        </div>

        <label for="" class="col-sm-1 col-form-label text-right">{{ __('First Name') }}<span class="text-danger"> *</span></label>
        <div class="col-sm-3">
          <input type="text" class="form-control @error('last_name') is-invalid @enderror" autofocus placeholder="First Name" wire:model="last_name">

          <span class="text-danger">
            @error('last_name') {{ "* ". $message }} @enderror
          </span>
        </div>
      </div>

      <div class="form-group row">

        <label for="" class="col-sm-1 col-form-label text-right">{{ __('Middle Name') }}<span class="text-dark"> (Optional)</span></label>
        <div class="col-sm-3">
          <input type="text" class="form-control @error('middle_name') is-invalid @enderror" autofocus placeholder="Middle Name" wire:model="middle_name">
        </div>

        <label for="" class="col-sm-1 col-form-label text-right">{{ __('Suffix') }}<span class="text-dark"> (Optional)</span></label>
        <div class="col-sm-3">
          <input type="text" class="form-control @error('suffix') is-invalid @enderror" autofocus placeholder="Suffix(e.g. Jr., Sr., III)" wire:model="suffix">
        </div>
      </div>
    </div>
  </form>
  <div class="col-md-5 ml-auto">
    <a href="{{ route('job.title.list') }}" class="btn btn-danger"><i class="fas fa-times"></i> Cancel</a>
    <button id="showNotif" class="btn btn-primary form-control" style="max-width: 200px;">
      <i class="fas fa-plus"></i> Update Hiring Manager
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
