<div class="card">
  <form wire:submit.prevent="submit">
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

        <label class="col-sm-1 col-form-label text-right text-dark">First Name<span class="text-danger"> *</span></label>
        <div class="col-sm-3">
          <input type="text" class="form-control" wire:model="first_name">
        </div>

        <label class="col-sm-1 col-form-label text-right text-dark">Last Name<span class="text-danger"> *</span></label>
        <div class="col-sm-3">
          <input type="text" class="form-control" wire:model="last_name">
        </div>
      </div>

      {{-- add email(required) and phone_number(required) --}}
        <div class="form-group row">
            <label class="col-sm-1 col-form-label text-right text-dark">Email<span class="text-danger"> *</span></label>
            <div class="col-sm-3">
                <input type="email" class="form-control @error('email') is-invalid @enderror" wire:model="email">
            @error('email') <span class="text-danger">* {{ $message }}</span> @enderror
            </div>

            <label class="col-sm-1 col-form-label text-right text-dark">Phone Number<span class="text-danger"> *</span></label>
            <div class="col-sm-3">
                <input type="text" class="form-control @error('phone_number') is-invalid @enderror" wire:model="phone_number">
            @error('phone_number') <span class="text-danger">* {{ $message }}</span> @enderror
            </div>
        </div>

      <div class="form-group row">
        <label class="col-sm-1 col-form-label text-right text-dark">Upload Resume</label>
        <div class="col-sm-4">
            <input type="file" class="form-control-file" wire:model="resume">
            @error('resume') <span class="text-danger">* {{ $message }}</span> @enderror
            @if ($resume)
            <p class="text-success mt-1">Selected: {{ $resume->getClientOriginalName() }}</p>
            @endif
            {{-- Notes --}}
            <small class="form-text text-danger text-sm">Accepted formats: PDF, DOCX, DOC. Max size: 4MB.</small>
        </div>
      </div>

      <div class="card-footer">
        <button type="submit" class="btn btn-primary float-right">Submit <i class="fas fa-arrow-right"></i></button>
      </div>
    </div>
  </form>
</div>
