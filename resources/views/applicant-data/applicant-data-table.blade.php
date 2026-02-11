@extends('layouts.app')

@section('title')
	{{ __('Applicant Data List') }}
@endsection

@section('content')
<div class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-12">
				<div class="header">
					<h4 class="title">
						{{ __('Applicant Data List') }}
						<a href="{{ route('applicant.data.div') }}" class="btn btn-primary text-primary">
		          <i class="fas fa-plus"></i> ADD
		        </a> {{-- | <button id="refresh" class="btn btn-link text-decoration-none"><i class="fa fa-sync"></i> REFRESH</button> --}}
					</h4>
				</div>
				<div class="content">
						<hr>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex justify-content-end">
                                <a href="#" id="exportBtn" class="btn btn-success">
                                    <i class="fas fa-file-excel"></i> Exports
                                </a>
                            </div>
                        </div>
                    </div>
                    <hr>
					<div class="row">
						<div class="col-md-12">
							<div class="table-responsive">
                                <table id="applicantData" class="table table-hover" style="width: 100%;">
                                    <thead>
                                        <tr class="text-center">
                                            <th class="text-center">ID</th>
                                            <th class="text-center">JOB TITLE</th>
                                            <th class="text-center">DEPARTMENT</th>
                                            <th class="text-center">LOCATION</th>
                                            <th class="text-center">HIRING MANAGER</th>
                                            <th class="text-center">POSTING DATE</th>
                                            <th class="text-center">CANDIDATTES</th>
                                            <th class="text-center">DATE CREATED</th>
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
        <div>
            <!-- Candidates Modal -->
            <div class="modal fade" id="candidatesModal" tabindex="-1" aria-labelledby="candidatesModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-scrollable" style="max-width: 80%; max-height: 200vh;">
                    <div class="modal-content" style="max-height: 100vh;">
                        <!-- Modal Header -->
                        <div class="modal-header">
                            <h5 class="modal-title" id="candidatesModalLabel">Candidates List</h5>
                        </div>

                        <!-- Modal Body -->
                        <div class="modal-body" style="overflow-y: auto;">
                            <div class="table-responsive">
                                <table id="candidatesTable" class="table table-bordered table-striped table-sm w-100">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Last Name</th>
                                        <th>First Name</th>
                                        <th>Middle Name</th>
                                        <th>Suffix</th>
                                        <th>Sex</th>
                                        <th>Stage</th>
                                        <th>Status</th>
                                        <th>Applied</th>
                                        <th>Hired</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <!-- DataTables content -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Modal Footer -->
                        <div class="modal-footer mx-auto">
                            <button type="button" class="btn btn-secondary" onclick="closeCandidatesModal()">Close</button>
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
		let applicantData = null;
        $(document).ready(function () {
            applicantData = jQuery('#applicantData').DataTable({
                processing: true,
                serverSide: false,
                scrollX: true,
                columnDefs: [
                    { targets: [ 0, 1, 2, 3, 4, 5, 6 ] }
                ],

                ajax: {
                    url: "{{ route('applicant.data.list') }}",
                    type: "GET",
                    dataSrc: function (json) {
                        return json.data;
                    }
                },

                columns: [
                    {data: 'id', name: 'id'},
                    {data: 'job_title', name: 'job_title'},
                    {data: 'department', name: 'department'},
                    {data: 'location', name: 'location'},
                    {data: 'hiring_manager', name: 'hiring_manager'},
                    {data: 'posting_date', name: 'posting_date'},
                    {data: 'candidates', name: 'candidates'},
                    {data: 'date_created', name: 'date_created'},
                    {data: 'action', name: 'action'},
                ],

                pagingType: 'full_numbers',
                language: {
                    "emptyTable": "No record available."
                },
                searching: true,
            });
        });

        function viewCandidates(applicantId) {
            $('#candidatesModal').modal('show');

            // Initialize or reload DataTable
            if ($.fn.DataTable.isDataTable('#candidatesTable')) {
                candidatesTable.clear().destroy();
            }

            candidatesTable = $('#candidatesTable').DataTable({
                processing: true,
                serverSide: false,
                ajax: {
                    url: "{{ url('/applicant-data/candidates') }}/" + applicantId,
                    type: 'GET',
                },
                columns: [
                    { data: 'id', name: 'id' },
                    { data: 'last_name', name: 'last_name' },
                    { data: 'first_name', name: 'first_name' },
                    { data: 'middle_name', name: 'middle_name' },
                    { data: 'suffix', name: 'suffix' },
                    { data: 'sex', name: 'sex' },
                    { data: 'recruitment_stage', name: 'recruitment_stage', orderable: false, searchable: false },
                    { data: 'recruitment_status', name: 'recruitment_status', orderable: false, searchable: false },
                    { data: 'application_date', name: 'application_date' },
                    { data: 'date_hired', name: 'date_hired' },
                    { data: 'view_resume', name: 'view_resume', orderable: false, searchable: false },
                ],
                searching: false,
                paging: false,
                info: false,
                ordering: false,
                language: {
                    emptyTable: "No candidates found."
                }
            });
        }

        function closeCandidatesModal() {
            $('#candidatesModal').modal('hide');
        }

        $(document).on('click', '#refresh', function(e) {
            applicantData = $('#applicantData').DataTable();
                $('#series_location').val('');
            var nurl = "/farm/location/list/all/fl/rf";
            applicantData.ajax.url(nurl).load();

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

        document.getElementById('exportBtn').addEventListener('click', function (e) {
            e.preventDefault();

            Swal.fire({
                title: 'Are you sure?',
                text: "This will export the applicants' data.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, export it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ route('applicant.export') }}";
                }
            });
        });
	</script>
@endsection



