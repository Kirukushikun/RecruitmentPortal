<div>
    @php
        if(isset($_GET['via'])){
            $via_item = $_GET['via'];
        }
    @endphp
    <form wire:submit.prevent method="post">

        @csrf
        <!-- Personal Information Section -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <label for="last_name" class="form-label">
                    <i class="fas fa-user me-1"></i> Last Name
                </label>
                <input type="text" class="form-control form-control-lg @error('last_name') is-invalid @enderror" wire:model="last_name" id="last_name" placeholder="Last Name(e.g. Dela Cruz)">
                <span class="text-danger">
                    @error('last_name') {{ "* ". $message }} @enderror
                </span>
            </div>
            <div class="col-md-4 mb-3">
                <label for="first_name" class="form-label">
                    <i class="fas fa-user me-1"></i> First Name
                </label>
                <input type="text" class="form-control form-control-lg @error('first_name') is-invalid @enderror" wire:model="first_name" id="first_name" placeholder="First Name(e.g. Juan)">
                <span class="text-danger">
                    @error('first_name') {{ "* ". $message }} @enderror
                </span>
            </div>
            <div class="col-md-4 mb-3">
                <label for="middle_name" class="form-label">
                    <i class="fas fa-user me-1"></i> Middle Name (Optional)
                </label>
                <input type="text" class="form-control form-control-lg @error('middle_name') is-invalid @enderror" wire:model="middle_name" id="middle_name" placeholder="Middle Name(e.g. Santos)">
                <span class="text-danger">
                    @error('middle_name') {{ "* ". $message }} @enderror
                </span>
            </div>
        </div>

        <div class="row mb-4">
            {{-- //suffix code snippet --}}
            <div class="col-md-4 mb-3">
                <label for="suffix" class="form-label">
                    <i class="fas fa-user-tag me-1"></i> Suffix (Optional)
                </label>
                <input type="text" class="form-control form-control-lg @error('middle_name') is-invalid @enderror" wire:model="suffix" id="suffix" placeholder="Suffix(e.g. Jr., Sr., III)">
                <span class="text-danger">
                    @error('middle_name') {{ "* ". $message }} @enderror
                </span>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <label for="email" class="form-label">
                    <i class="fas fa-envelope me-1"></i> Email Address
                </label>
                <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" wire:model="email" id="email" placeholder="Email Address(e.g. 7aV3a@example.com)">
                <span class="text-danger">
                    @error('email') {{ "* ". $message }} @enderror
                </span>
            </div>
            <div class="col-md-4 mb-3">
                <label for="phone_number" class="form-label">
                    <i class="fas fa-phone me-1"></i> Phone Number
                </label>
                <input type="tel" class="form-control form-control-lg @error('phone_number') is-invalid @enderror" wire:model="phone_number" id="phone_number" placeholder="+63">
                <span class="text-danger">
                    @error('phone_number') {{ "* ". $message }} @enderror
                </span>
            </div>
            <div class="col-md-4 mb-3">
                <label for="date_of_birth" class="form-label">
                    <i class="fas fa-birthday-cake me-1"></i> Birthdate
                </label>
                <input type="date" class="form-control form-control-lg @error('date_of_birth') is-invalid @enderror" wire:model="date_of_birth" id="date_of_birth">
                <span class="text-danger">
                    @error('date_of_birth') {{ "* ". $message }} @enderror
                </span>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <label for="sex" class="form-label">
                    <i class="fas fa-venus-mars me-1"></i> Sex
                </label>
                <select class="form-select @error('sex') is-invalid @enderror" wire:model="sex" id="sex">
                    <option value="" hidden>Select Sex</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                </select>
                <span class="text-danger">
                    @error('sex') {{ "* ". $message }} @enderror
                </span>
            </div>

            <div class="col-md-4 mb-3">
                <label for="marital_status" class="form-label">
                    <i class="fas fa-heart me-1"></i> Marital Status
                </label>
                <select class="form-select @error('marital_status') is-invalid @enderror" wire:model="marital_status" id="marital_status">
                    <option value="" hidden>Select Marital Status</option>
                    <option value="single">Single</option>
                    <option value="married">Married</option>
                    <option value="widowed">Widowed</option>
                    <option value="separated">Separated</option>
                    <option value="divorced">Divorced</option>
                    <option value="annulled">Annulled</option>
                </select>
                <span class="text-danger">
                    @error('marital_status') {{ "* ". $message }} @enderror
                </span>
            </div>

            <div class="col-md-4 mb-3">
                <label for="citizenship" class="form-label">
                    <i class="fas fa-flag me-1"></i> Citizenship
                </label>
                <select class="form-select @error('citizenship') is-invalid @enderror" wire:model="citizenship" id="citizenship">
                    <option value="" hidden>Select Citizenship</option>
                    <option value="filipino">Filipino</option>
                    <option value="non-filipino">Non-Filipino</option>
                </select>
                <span class="text-danger">
                    @error('citizenship') {{ "* ". $message }} @enderror
                </span>
            </div>

        </div>

        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <label for="educational_attainment" class="form-label">
                    <i class="fas fa-graduation-cap me-1"></i> Highest Educational Attainment
                </label>
                <select class="form-select @error('educational_attainment') is-invalid @enderror" wire:model="educational_attainment" id="educational_attainment">
                    <option value="">Select Education Level</option>
                    <option value="none" hidden>None</option>
                    <option value="elementary">Elementary</option>
                    <option value="high_school">High School</option>
                    <option value="senior_high_school">Senior High School</option>
                    <option value="vocational">Vocational/Technical</option>
                    <option value="associate">Associate Degree</option>
                    <option value="college">College</option>
                    <option value="undergraduate">College Undergraduate</option>

                </select>
                <span class="text-danger">
                    @error('educational_attainment') {{ "* ". $message }} @enderror
                </span>
            </div>

            <div class="col-md-4 mb-3">
                <label for="programme" class="form-label">
                    <i class="fas fa-book me-1"></i> Course/Field of Study/Program
                </label>
                <input type="text" class="form-control form-control-lg @error('programme') is-invalid @enderror" wire:model="programme" id="programme" placeholder="e.g. Bachelor of Science in Computer Science">
                <span class="text-danger">
                    @error('programme') {{ "* ". $message }} @enderror
                </span>
            </div>

            <div class="col-md-4 mb-3">
                <label for="school" class="form-label">
                    <i class="fas fa-school me-1"></i> School/University
                </label>
                <input type="text" class="form-control form-control-lg @error('school') is-invalid @enderror" wire:model="school" id="school" placeholder="e.g. University of the Philippines">
                <span class="text-danger">
                    @error('school') {{ "* ". $message }} @enderror
                </span>
            </div>

        </div>

        <!-- Address Section -->
        <div class="address-section">
            <h4 class="section-title">
                <i class="fas fa-map-marker-alt"></i>
                Address
            </h4>

            <div class="row mb-3">
                {{-- REGION --}}
                <div class="col-md-4 mb-3">
                    <label for="region" class="form-label"><i class="fas fa-globe me-1"></i> Region</label>
                    <select wire:model="region" class="form-select @error('region') is-invalid @enderror">
                        <option value="" hidden>Select Region</option>
                        @foreach($regions as $region)
                            <option value="{{ $region['code'] }}">{{ $region['name'] }}</option>
                        @endforeach
                    </select>
                    <span class="text-danger">@error('region') {{ "* ". $message }} @enderror</span>
                </div>

                {{-- PROVINCE --}}
                @if ($provinces || count($provinces) !== 0)
                    <div class="col-md-4 mb-3">
                        <label for="province" class="form-label"><i class="fas fa-map me-1"></i> Province</label>
                        <select wire:model="province"
                            class="form-select @error('province') is-invalid @enderror"
                            @if(!$provinces || count($provinces) === 0) disabled @endif>
                            <option value="" hidden>Select Province</option>
                            @foreach($provinces as $province)
                                <option value="{{ $province['code'] }}">{{ $province['name'] }}</option>
                            @endforeach
                        </select>
                        <div wire:loading wire:target="region" class="loading-spinner" id="regionSpinner"></div>
                    </div>
                @endif

                {{-- CITY --}}
                <div class="col-md-4 mb-3">
                    <label for="city" class="form-label"><i class="fas fa-city me-1"></i> City/Municipality</label>
                    <select wire:model="city" class="form-select @error('city') is-invalid @enderror" @if(!$cities) disabled @endif>
                        <option value="" hidden>Select City/Municipality</option>
                        @foreach($cities as $city)
                            <option value="{{ $city['code'] }}">{{ $city['name'] }}</option>
                        @endforeach
                    </select>
                    <div wire:loading wire:target="province" class="loading-spinner" id="provinceSpinner"></div>
                    <span class="text-danger">@error('city') {{ "* ". $message }} @enderror</span>
                </div>
            </div>

            <div class="row mb-3">
                {{-- BARANGAY --}}
                <div class="col-md-4 mb-3">
                    <label for="barangay" class="form-label"><i class="fas fa-home me-1"></i> Barangay</label>
                    <select wire:model="barangay" class="form-select @error('barangay') is-invalid @enderror" @if(!$barangays) disabled @endif>
                        <option value="" hidden>Select Barangay</option>
                        @foreach($barangays as $barangay)
                            <option value="{{ $barangay['code'] }}">{{ $barangay['name'] }}</option>
                        @endforeach
                    </select>
                    <div wire:loading wire:target="city" class="loading-spinner" id="citySpinner"></div>
                    {{-- <div wire:loading wire:target="barangay" class="loading-spinner" id="barangaySpinner"></div> --}}
                    <span class="text-danger">@error('barangay') {{ "* ". $message }} @enderror</span>
                </div>

                {{-- STREET ADDRESS --}}
                <div class="col-md-4 mb-3">
                    <label for="street_address" class="form-label"><i class="fas fa-road me-1"></i> Street Address</label>
                    <input type="text" wire:model="street_address" class="form-control form-control-lg @error('street_address') is-invalid @enderror" placeholder="e.g. 123 Main St">
                    <span class="text-danger">@error('street_address') {{ "* ". $message }} @enderror</span>
                </div>

                {{-- ZIP CODE --}}
                <div class="col-md-4 mb-3">
                    <label for="zip_code" class="form-label"><i class="fas fa-mail-bulk me-1"></i> Zip Code</label>
                    <input type="text" wire:model="zip_code" class="form-control form-control-lg @error('zip_code') is-invalid @enderror" placeholder="e.g. 1234">
                    <span class="text-danger">@error('zip_code') {{ "* ". $message }} @enderror</span>
                </div>
            </div>
        </div>


        <!-- Password Section -->
        <div class="row mb-4">
            <div class="col-md-6 mb-3">
                <label for="password" class="form-label">
                    <i class="fas fa-lock me-1"></i> Password
                </label>
                <input type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" wire:model="password" id="password">

                <span class="text-danger">
                    @error('password') {{ "* ". $message }} @enderror
                </span>
            </div>
            <div class="col-md-6 mb-3">
                <label for="password_confirmation" class="form-label">
                    <i class="fas fa-lock me-1"></i> Confirm Password
                </label>
                <input type="password" class="form-control form-control-lg @error('password_confirmation') is-invalid @enderror" wire:model="password_confirmation" id="password_confirmation">
                <span class="text-danger">
                    @error('password_confirmation') {{ "* ". $message }} @enderror
                </span>
            </div>
        </div>

        <!-- Terms and Conditions -->
        <div class="mb-4">
            <div class="form-check">
                <input class="form-check-input @error('school') is-invalid @enderror" type="checkbox" id="terms" wire:model="accepted_terms">
                <label class="form-check-label" for="terms">
                    I agree to the
                    <a href="#" class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#termsModal">
                        Terms and Conditions
                    </a>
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
            Create Account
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
          title: 'Register?',
          text: "Are you sure you want to register?",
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
