@extends('layouts.applicant-layout')

@section('title')
    {{ __('Register') }}
@endsection

@section('content')
    @livewire('public.registration-form')
@endsection

@section('scripts')
	<script>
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
@endsection
