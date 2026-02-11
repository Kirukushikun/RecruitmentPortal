<div>
    @php
        if(isset($_GET['via'])){
            $via_item = $_GET['via'];
        }
    @endphp
    <form wire:submit.prevent method="post">

        @csrf

        <div class="row mb-4">
            <div class="col-md-12 mb-3">
                <label for="email" class="form-label">
                    <i class="fas fa-envelope me-1"></i> Email Address
                </label>
                <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" wire:model="email" id="email" placeholder="Email Address">
                <span class="text-danger">
                    @error('email') {{ "* ". $message }} @enderror
                </span>
            </div>
        </div>

        <!-- Password Section -->
        <div class="row mb-4">
            <div class="col-md-12 mb-3">
                <label for="password" class="form-label">
                    <i class="fas fa-lock me-1"></i> Password
                </label>
                <input type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" wire:model="password" id="password" placeholder="Password">

                <span class="text-danger">
                    @error('password') {{ "* ". $message }} @enderror
                </span>
            </div>
        </div>

        <!-- Terms and Conditions -->
        <div class="mb-4">
            <div class="form-check">
                <input class="form-check-input @error('accepted_terms') is-invalid @enderror" type="checkbox" id="terms" wire:model="accepted_terms">
                <label class="form-check-label" for="terms">
                    Remember me
                </label>
                <span class="text-danger">
                    @error('accepted_terms') {{ "* ". $message }} @enderror
                </span>
            </div>
        </div>
    </form>

        <!-- Submit Button -->
    <div class="text-center">
        <button id="showNotif" class="btn btn-primary btn-lg form-control">
            <i class="fas fa-user-check me-2"></i>
            Sign In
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
          title: 'Sign In?',
          text: "Are you sure you want to sign in with this email address?",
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
            Livewire.emit('login'); // emit an event to submit the Livewire form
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
