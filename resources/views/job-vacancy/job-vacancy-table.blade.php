@extends('layouts.app')

@section('title')
	{{ __('Job Vacancy Tracker List') }}
@endsection

@section('content')
<div class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-12">
				<div class="header">
					<h4 class="title">
						{{ __('Job Vacancy Tracker List') }}
						<a href="{{ route('job.vacancy.div') }}" class="btn btn-primary text-primary">
		          <i class="fas fa-plus"></i> ADD
		        </a> {{-- | <button id="refresh" class="btn btn-link text-decoration-none"><i class="fa fa-sync"></i> REFRESH</button> --}}
					</h4>
				</div>
				<div class="content">
						<hr>
					<div class="row">
						<div class="col-md-12">
							<div class="table-responsive">
                                <table id="jobVacancy" class="table table-hover" style="width: 100%;">
                                    <thead>
                                        <tr class="text-center">
                                            <th class="text-center">ID</th>
                                            <th class="text-center">JOB TITLE</th>
                                            <th class="text-center">DEPARTMENT</th>
                                            <th class="text-center">HIRING MANAGER</th>
                                            <th class="text-center">POSTING DATE</th>
                                            <th class="text-center">TARGET FILL DATE</th>
                                            <th class="text-center">JOB LEVEL</th>
                                            <th class="text-center">JOB TYPE</th>
                                            <th class="text-center">SALARY RANGE</th>
                                            <th class="text-center">URGENT</th>
                                            <th class="text-center">HIRING MULTIPLE CANDIDATES</th>
                                            <th class="text-center">DAYS OPEN</th>
                                            <th class="text-center">STATUS</th>
                                            <th class="text-center">ACTION</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection

@section('scriptss')
    @php
        $currentRoute = request()->route();
        $currentUrlWithoutQuery = strtok(url()->full(), '?');
        $currentRoute->uriWithoutQuery = $currentUrlWithoutQuery;
    @endphp
    @if(isset($_GET["del"]))
         @if($_GET["del"] == 1)
            <script>
                Swal.fire({
                    title: 'Deleted!',
                    text: '{{ $_GET["cat"] }} Succesfully Deleted!',
                    icon: 'success'
                }).then(() => {
                    window.location.href = "{{ $currentRoute->uriWithoutQuery }}"; // Replace with your actual route name
                });
            </script>
        @else
            <script>
                Swal.fire({
                    title: 'Delete Failed!',
                    html: '{{ $_GET["cat"] }} Parent Database Dependency!<br>Please Remove Child Database Dependency First',
                    icon: 'error'
                }).then(() => {
                    window.location.href = "{{ $currentRoute->uriWithoutQuery }}"; // Replace with your actual route name
                });
            </script>
        @endif
    @endif
	<script>
        @if(session('success'))
            Swal.fire(
              'Success!',
              '{{ session('success') }}',
              'success'
            );
        @elseif(session('failed'))
            Swal.fire(
              'Failed!',
              '{{ session('failed') }}',
              'error'
            );
        @endif
		let jobVacancy = null;
        $(document).ready(function () {
            jobVacancy = jQuery('#jobVacancy').DataTable({
                processing: true,
                serverSide: false,
                scrollX: true,
                columnDefs: [
                    { targets: [ 0, 1, 2, 3, 4, 5, 6, 7, 8 ] }
                ],

                ajax: {
                    url: "{{ route('job.vacancy.list') }}",
                    type: "GET",
                    dataSrc: function (json) {
                        return json.data;
                    }
                },

                columns: [
                    { data: 'id', name: 'id' },
                    { data: 'job_title', name: 'job_title' },
                    { data: 'department', name: 'department' },
                    { data: 'hiring_manager', name: 'hiring_manager' },
                    { data: 'posting_date', name: 'posting_date' },
                    { data: 'target_fill_date', name: 'target_fill_date' },
                    { data: 'job_level', name: 'job_level' },
                    { data: 'job_type', name: 'job_type' },
                    { data: 'salary', name: 'salary' },
                    { data: 'urgent', name: 'urgent', orderable: false, searchable: false },
                    { data: 'hiring_multiple_candidates', name: 'hiring_multiple_candidates', orderable: false, searchable: false },
                    { data: 'tracker_status', name: 'tracker_status', orderable: false, searchable: false },
                    { data: 'days_open', name: 'days_open' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-nowrap' }
                ],

                pagingType: 'full_numbers',
                language: {
                    "emptyTable": "No record available."
                },
                searching: true,
            });
        });

        $(document).on('click', '#refresh', function(e) {
            jobVacancy = $('#jobVacancy').DataTable();
                $('#series_location').val('');
            var nurl = "/farm/location/list/all/fl/rf";
            jobVacancy.ajax.url(nurl).load();

            Swal.fire({
                title: 'Table Has Been Refreshed!',
                text: "",
                icon: 'success',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Okay'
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
@endsection



