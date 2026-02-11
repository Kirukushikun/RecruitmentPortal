<div class="content">
    <div class="container-fluid">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header text-white" style="background-color: #2B7DBB;">
                        <div class="d-flex justify-content-between align-items-center">
                            <h2 class="mb-0">
                                <i class="fas fa-chart-bar mr-2"></i>
                                HR Recruitment Process Dashboard
                            </h2>
                            <div class="text-right">
                                <small>Period: {{ ucfirst(str_replace('_', ' ', $selectedPeriod)) }}</small><br>
                                <small>{{ Carbon\Carbon::parse($dateFrom)->format('M d, Y') }} - {{ Carbon\Carbon::parse($dateTo)->format('M d, Y') }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-filter mr-2"></i>
                            Filters & Slicers
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row mt-3">
                            <div class="col-md-2">
                                <label>Period</label>
                                <select wire:model="selectedPeriod" class="form-control form-control-sm">
                                    <option value="current_month">Current Month</option>
                                    <option value="last_month">Last Month</option>
                                    <option value="current_quarter">Current Quarter</option>
                                    <option value="current_year">Current Year</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label>Department</label>
                                <select wire:model="selectedDepartment" class="form-control form-control-sm">
                                    <option value="">All Departments</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}">{{ $dept->department_division }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label>Job Title</label>
                                <select wire:model="selectedJobTitle" class="form-control form-control-sm">
                                    <option value="">All Positions</option>
                                    @foreach($jobTitles as $title)
                                        <option value="{{ $title->id }}">{{ $title->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label>Stage</label>
                                <select wire:model="selectedStage" class="form-control form-control-sm">
                                    <option value="">All Stages</option>
                                    @foreach($stages as $stage)
                                        <option value="{{ $stage->id }}">{{ $stage->stage }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label>Status</label>
                                <select wire:model="selectedStatus" class="form-control form-control-sm">
                                    <option value="">All Status</option>
                                    @foreach($statuses as $status)
                                        <option value="{{ $status->id }}">{{ $status->status }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label>&nbsp;</label>
                                <button wire:click="resetFilters" class="btn btn-secondary btn-sm btn-block">
                                    <i class="fas fa-redo mr-1"></i>Reset
                                </button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <label>From Date</label>
                                <input type="date" wire:model="dateFrom" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-3">
                                <label>To Date</label>
                                <input type="date" wire:model="dateTo" class="form-control form-control-sm">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- s@php var_dump($chartData['recruitment_funnel']); @endphp --}}

        <!-- KPI Cards -->
        <div class="row mb-4">
            @php
                $cards = [
                    [
                        'title' => 'Total Applicants',
                        'value' => $kpiData['total_applicants'],
                        'icon' => 'fas fa-users',
                        'class' => 'card-primary',
                    ],
                    [
                        'title' => 'Shortlisted Candidates',
                        'value' => $kpiData['shortlisted_candidates'],
                        'icon' => 'fas fa-user-check',
                        'class' => 'card-info',
                    ],
                    [
                        'title' => 'Hired Candidates',
                        'value' => $kpiData['hired_candidates'],
                        'icon' => 'fas fa-user-tie',
                        'class' => 'card-success',
                    ],
                    [
                        'title' => 'Rejected Candidates',
                        'value' => $kpiData['rejected_candidates'],
                        'icon' => 'fas fa-user-times',
                        'class' => 'card-danger',
                    ],
                    [
                        'title' => 'Time to Hire',
                        'value' => $kpiData['time_to_hire'] . ' days',
                        'icon' => 'fas fa-clock',
                        'class' => 'card-warning',
                    ],
                    [
                        'title' => 'Cost to Hire',
                        'value' => '₱' . number_format($kpiData['cost_to_hire']),
                        'icon' => 'fas fa-money',
                        'class' => 'card-secondary',
                    ],
                    [
                        'title' => 'Final Interviewed',
                        // for now random values
                        'value' => $kpiData['final_interviewed'],
                        'icon' => 'fas fa-pen',
                        'class' => 'card-primary',
                    ],
                ];
            @endphp

            @foreach($cards as $card)
                <div class="col-lg-3 col-md-3 mb-4">
                    <div class="kpi-card {{ $card['class'] }}">
                        <div class="card-body card-body-kpi d-flex align-items-center justify-content-between">
                            <div class="kpi-icon me-3">
                                <i class="{{ $card['icon'] }}"></i>
                            </div>
                            <div>
                                <div class="kpi-title">{{ $card['title'] }}</div>
                                <div class="kpi-value">{{ $card['value'] }}</div>
                            </div>
                            <div class="floating-particles">
                                <div class="particle"></div>
                                <div class="particle"></div>
                                <div class="particle"></div>
                            </div>
                            <div class="pulse-effect"></div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>


        <!-- Charts Row 1 -->
        <div class="row mb-4">
            <div class="col-lg-4">
                <div class="card shadow chart-card">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Open Positions by Department</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart-container" wire:ignore>
                            <canvas id="departmentChart" width="100" height="100"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow chart-card">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Applications Received by Source</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart-container" wire:ignore>
                            <canvas id="sourceChart" width="100" height="80"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow chart-card">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Recruitment Funnel</h6>
                        <div class="text-center mt-2 d-flex flex-column align-items-center gap-1">

                            <span class="badge
                                {{ $kpiData['offer_acceptance_rate'] >= 80 ? 'badge-success' : ($kpiData['offer_acceptance_rate'] >= 50 ? 'badge-warning' : 'badge-danger') }}"
                                data-toggle="tooltip" title="Hired ÷ Job Offered">
                                Offer Acceptance Rate: {{ $kpiData['offer_acceptance_rate'] }}%
                            </span>

                            <span class="badge
                                {{ $kpiData['overall_conversion_rate'] >= 50 ? 'badge-success' : ($kpiData['overall_conversion_rate'] >= 25 ? 'badge-warning' : 'badge-danger') }}"
                                data-toggle="tooltip" title="Hired ÷ Application">
                                Overall Conversion Rate: {{ $kpiData['overall_conversion_rate'] }}%
                            </span>

                            <span class="badge
                                {{ $kpiData['interview_success_rate'] >= 70 ? 'badge-success' : ($kpiData['interview_success_rate'] >= 40 ? 'badge-warning' : 'badge-danger') }}"
                                data-toggle="tooltip" title="Final ÷ Initial Interviewed">
                                Interview Success Rate: {{ $kpiData['interview_success_rate'] }}%
                            </span>

                            <span class="badge
                                {{ $kpiData['offer_conversion_rate'] >= 90 ? 'badge-success' : ($kpiData['offer_conversion_rate'] >= 50 ? 'badge-warning' : 'badge-danger') }}"
                                data-toggle="tooltip" title="Job Offered ÷ Final Interviewed">
                                Offer Conversion Rate: {{ $kpiData['offer_conversion_rate'] }}%
                            </span>

                        </div>

                    </div>
                    <div class="card-body">
                        <div class="chart-container" wire:ignore>
                            <canvas id="funnelChart" width="100" height="100"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row 2 -->
        <div class="row mb-4">
            <div class="col-lg-6">
                <div class="card shadow chart-card">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Applications Received by Department</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart-container" wire:ignore>
                            <canvas id="applicationsChart" width="100" height="60"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card shadow chart-card">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Applicants per Stage</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart-container" wire:ignore>
                            <canvas id="stageChart" width="100" height="60"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Charts Row 3 --}}
        <div class="row mb-4">
            <div class="col-lg-12">
                <div class="card shadow chart-card">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Job Vacancy Aging (Days Open)</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart-container" wire:ignore style="height: 400px">
                            <canvas id="vacancyAgingChart" width="100" height="70"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Charts Row 4 --}}
        <div class="row mb-4">
            <div class="col-lg-6">
                <div class="card shadow chart-card">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Applications Over Time (Date Applied)</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart-container" wire:ignore>
                            <canvas id="timeChart" width="100" height="70"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card shadow chart-card">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Hires Over Time (Date Hired)</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart-container" wire:ignore>
                            <canvas id="hiresTimeChart" width="100" height="70"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Application Details Table -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Application Details</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped" width="100%">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Applicant Name</th>
                                        <th>Job Title</th>
                                        <th>Department</th>
                                        <th>Application Date</th>
                                        <th>Current Stage</th>
                                        <th>Current Status</th>
                                        <th>Date Hired</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($detailedData as $application)
                                        <tr>
                                            <td>{{ $application->first_name }} {{ $application->last_name }}</td>
                                            <td>{{ $application->job_title }}</td>
                                            <td>{{ $application->department }}</td>
                                            <td>{{ $application->application_date ? Carbon\Carbon::parse($application->application_date)->format('M d, Y') : 'N/A' }}</td>
                                            <td>
                                                <span class="badge" style="background-color: {{ $application->stage_color }};">{{ $application->stage }}</span>
                                            </td>
                                            <td>
                                                <span class="badge" style="background-color: {{ $application->status_color }};">
                                                    {{ $application->status }}
                                                </span>
                                            </td>
                                            <td>{{ $application->date_hired ? Carbon\Carbon::parse($application->date_hired)->format('M d, Y') : 'N/A' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">No applications found for the selected criteria.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            {{ $detailedData->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        window.chartData = @json($chartData);
    </script>
</div>

@push('styles')
    <style>
        .chart-container {
            position: relative;
            height: 300px; /* Set a fixed height */
            width: 100%;
        }

        canvas {
            max-width: 100% !important;
            height: auto !important;
        }

        .kpi-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            height: 110px;
        }

        .kpi-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--card-color), var(--card-color-light));
            transition: height 0.3s ease;
        }

        .kpi-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .kpi-card:hover::before {
            height: 6px;
        }

        .card-primary {
            --card-color: #4e73df;
            --card-color-light: #6c8cff;
        }

        .card-info {
            --card-color: #36b9cc;
            --card-color-light: #5fd4e8;
        }

        .card-success {
            --card-color: #1cc88a;
            --card-color-light: #4edfa2;
        }

        .card-danger {
            --card-color: #e74a3b;
            --card-color-light: #ff6b5b;
        }

        .card-warning {
            --card-color: #f6c23e;
            --card-color-light: #ffd93d;
        }

        .card-secondary {
            --card-color: #6f757c;
            --card-color-light: #9ca3af;
        }

        .kpi-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            transition: all 0.3s ease;
        }

        .kpi-card:hover .kpi-icon {
            transform: rotate(5deg) scale(1.1);
        }

        .kpi-icon::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, var(--card-color), var(--card-color-light));
            border-radius: 15px;
            opacity: 0.1;
            transition: opacity 0.3s ease;
        }

        .kpi-card:hover .kpi-icon::before {
            opacity: 0.2;
        }

        .kpi-icon i {
            font-size: 24px;
            color: var(--card-color);
            z-index: 1;
            position: relative;
        }

        .kpi-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            margin-bottom: 8px;
            transition: color 0.3s ease;
        }

        .kpi-card:hover .kpi-title {
            color: var(--card-color);
        }

        .kpi-value {
            font-size: 28px;
            font-weight: 800;
            color: #1e293b;
            margin: 0;
            transition: all 0.3s ease;
        }

        .kpi-card:hover .kpi-value {
            color: var(--card-color);
            transform: scale(1.05);
        }

        .kpi-trend {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 8px;
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
            font-weight: 600;
        }

        .trend-down {
            background: rgba(239, 68, 68, 0.1) !important;
            color: #ef4444 !important;
        }

        .card-body-kpi {
            padding: 15px;
            height: 80%;
            display: flex;
            align-items: center;
            position: relative;
        }

        .floating-particles {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            border-radius: 20px;
        }

        .particle {
            position: absolute;
            background: var(--card-color);
            border-radius: 50%;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }

        .chart-card:hover {
            transform: scale(1.1);
            transition: transform 0.2s ease-in-out;
            z-index: 2;
        }

        .chart-card {
            transition: transform 0.2s ease-in-out;
            position: relative;
        }

        .particle:nth-child(1) { width: 6px; height: 6px; top: 20%; left: 20%; animation-delay: 0s; }
        .particle:nth-child(2) { width: 4px; height: 4px; top: 60%; left: 80%; animation-delay: 2s; }
        .particle:nth-child(3) { width: 8px; height: 8px; top: 80%; left: 40%; animation-delay: 4s; }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(180deg); }
        }

        .pulse-effect {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100px;
            height: 100px;
            background: radial-gradient(circle, var(--card-color) 0%, transparent 70%);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            opacity: 0;
            animation: pulse 3s ease-in-out infinite;
        }

        @keyframes pulse {
            0% { opacity: 0; transform: translate(-50%, -50%) scale(0.5); }
            50% { opacity: 0.1; transform: translate(-50%, -50%) scale(1); }
            100% { opacity: 0; transform: translate(-50%, -50%) scale(1.5); }
        }

        @media (max-width: 768px) {
            .kpi-card {
                margin-bottom: 15px;
            }

            .kpi-value {
                font-size: 24px;
            }

            .kpi-icon {
                width: 50px;
                height: 50px;
            }

            .kpi-icon i {
                font-size: 20px;
            }
        }
    </style>
@endpush

@push('scripts')<!-- Chart.js Core -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- ChartDataLabels Plugin -->
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>

<!-- Funnel Plugin for Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chartjs-chart-funnel"></script>

<script>

    let deptChart, sourceChart, funnelChart, appsChart, stageChart, agingChart, timeChart, hiresTimeChart;

    function renderAllCharts(data) {
        // Destroy existing charts if they exist
        if (deptChart) deptChart.destroy();
        if (sourceChart) sourceChart.destroy();
        if (funnelChart) funnelChart.destroy();
        if (appsChart) appsChart.destroy();
        if (stageChart) stageChart.destroy();
        if (agingChart) agingChart.destroy();
        if (timeChart) timeChart.destroy();
        if (hiresTimeChart) hiresTimeChart.destroy();

        // Department Pie Chart
        deptChart = new Chart(document.getElementById('departmentChart').getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: data.positions_by_department.labels,
                datasets: [{
                    data: [...data.positions_by_department.values],
                    backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796']
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });

        // Source Bar Chart
        sourceChart = new Chart(document.getElementById('sourceChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: data.applications_by_source.labels,
                datasets: [{
                    label: 'Applications',
                    data: [...data.applications_by_source.values],
                    backgroundColor: '#4e73df'
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });

        // Funnel Chart
        funnelChart = new Chart(document.getElementById('funnelChart').getContext('2d'), {
            type: 'funnel',
            data: {
                labels: [
                    'Application',
                    'Paper Screening',
                    'Initial Interview',
                    'Final Interview',
                    'Job Offer',
                    'Hired'
                ],
                datasets: [{
                    label: 'Recruitment Stages', // This will appear in the legend
                    data: [...data.recruitment_funnel.values],
                    backgroundColor: [
                        '#1cc88a', // Application
                        '#36b9cc', // Paper Screening
                        '#f6c23e', // Initial Interview
                        '#fd7e14', // Final Interview
                        '#e74a3b', // Job Offer
                        '#20c997'  // Hired (you can choose any final color)
                    ]
                }]
            },
            options: {
                maintainAspectRatio: false,
                indexAxis: 'y',
                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom',
                        labels: {
                            generateLabels: function(chart) {
                                const labels = chart.data.labels;
                                const backgroundColors = chart.data.datasets[0].backgroundColor;
                                return labels.map((label, i) => ({
                                    text: label,
                                    fillStyle: backgroundColors[i],
                                    strokeStyle: backgroundColors[i],
                                    index: i
                                }));
                            }
                        }
                    },
                    datalabels: {
                        anchor: 'center',
                        align: 'center',
                        color: '#fff',
                        font: {
                            weight: 'bold',
                            size: 14
                        },
                        formatter: function(value) {
                            return value;
                        }
                    }
                },
                scales: {
                    x: { beginAtZero: true }
                }
            },
            plugins: [ChartDataLabels]
        });


        // Applications by Department
        appsChart = new Chart(document.getElementById('applicationsChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: data.applications_by_department.labels,
                datasets: [{
                    label: 'Applications',
                    data: [...data.applications_by_department.values],
                    backgroundColor: '#36b9cc'
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });

        // Stage Chart
        stageChart = new Chart(document.getElementById('stageChart').getContext('2d'), {
            type: 'line',
            data: {
                labels: data.applicants_by_stage.labels,
                datasets: [{
                    label: 'Count',
                    data: [...data.applicants_by_stage.values],
                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                },
                plugins: { legend: { display: false } }
            }
        });

        // Vacancy Aging Chart
        agingChart = new Chart(document.getElementById('vacancyAgingChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: data.job_vacancy_aging.labels,
                datasets: [{
                    label: 'Days Open',
                    data: data.job_vacancy_aging.values.map(v => parseFloat(v)), // make sure it's numeric
                    backgroundColor: 'rgba(255, 99, 132, 0.6)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                indexAxis: 'y',
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: true }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Days'
                        }
                    },
                    y: {
                        ticks: {
                            autoSkip: false
                        }
                    }
                }
            }
        });

        // Applications over Time
        timeChart = new Chart(document.getElementById('timeChart').getContext('2d'), {
            type: 'line',
            data: {
                labels: data.applications_over_time.labels,
                datasets: [{
                    label: 'Applications Over Time',
                    data: [...data.applications_over_time.values],
                    backgroundColor: 'rgba(78, 115, 223, 0.1)', // Light fill for clarity
                    borderColor: '#4e73df', // Visible line color
                    borderWidth: 3, // Thicker line
                    tension: 0.4, // Smooth curve
                    fill: true, // Area under the curve
                    pointRadius: 4, // Optional: show points
                    pointBackgroundColor: '#4e73df'
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true // Show legend if you want the label
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#6c757d'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#6c757d'
                        }
                    }
                }
            }
        });

        hiresTimeChart = new Chart(document.getElementById('hiresTimeChart').getContext('2d'), {
            type: 'line',
            data: {
                labels: data.hires_over_time.labels,
                datasets: [{
                    label: 'Hires Over Time',
                    data: [...data.hires_over_time.values],
                    backgroundColor: 'rgba(40, 167, 69, 0.1)', // Light green fill for clarity
                    borderColor: '#28a745', // Green line color
                    borderWidth: 3, // Thicker line
                    tension: 0.4, // Smooth curve
                    fill: true, // Area under the curve
                    pointRadius: 4, // Optional: show points
                    pointBackgroundColor: '#4e73df'
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true // Show legend if you want the label
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#6c757d'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#6c757d'
                        }
                    }
                }
            }
        });

    }

    // 1. On page load
    document.addEventListener('DOMContentLoaded', () => {
        renderAllCharts(window.chartData);
    });

    window.addEventListener('chart-data-updated', (event) => {
        renderAllCharts(event.detail.chartData);
    });

</script>
@endpush
