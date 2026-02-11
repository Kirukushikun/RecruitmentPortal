<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use App\Models\JobVacancy;
use App\Models\Candidates;
use App\Models\ApplicantData;
use App\Models\DepartmentDivision;
use App\Models\JobTitle;
use App\Models\RecruitmentStages;
use App\Models\RecruitmentStatus;
use Livewire\WithPagination;

class Dashboard extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    // Filter properties
    public $selectedDepartment = '';
    public $selectedJobTitle = '';
    public $selectedStage = '';
    public $selectedStatus = '';
    public $dateFrom = '';
    public $dateTo = '';
    public $selectedPeriod = 'current_month';

    // Data properties
    public $departments = [];
    public $jobTitles = [];
    public $stages = [];
    public $statuses = [];

    public $offerAcceptanceRate = 0;
    public $overallConversionRate = 0;
    public $interviewSuccessRate = 0;
    public $offerConversionRate = 0;

    public function mount()
    {
        // Initialize filter options
        $this->departments = DepartmentDivision::where('active_status', true)->get();
        $this->jobTitles = JobTitle::where('active_status', true)->get();
        $this->stages = RecruitmentStages::where('active_status', true)->get();
        $this->statuses = RecruitmentStatus::where('active_status', true)->get();

        // Set default date range to current month
        $this->dateFrom = Carbon::now()->startOfMonth()->format('Y-m-d');
        $this->dateTo = Carbon::now()->endOfMonth()->format('Y-m-d');
    }

    public function updatedSelectedPeriod()
    {
        switch ($this->selectedPeriod) {
            case 'current_month':
                $this->dateFrom = Carbon::now()->startOfMonth()->format('Y-m-d');
                $this->dateTo = Carbon::now()->endOfMonth()->format('Y-m-d');
                break;
            case 'last_month':
                $this->dateFrom = Carbon::now()->subMonth()->startOfMonth()->format('Y-m-d');
                $this->dateTo = Carbon::now()->subMonth()->endOfMonth()->format('Y-m-d');
                break;
            case 'current_quarter':
                $this->dateFrom = Carbon::now()->startOfQuarter()->format('Y-m-d');
                $this->dateTo = Carbon::now()->endOfQuarter()->format('Y-m-d');
                break;
            case 'current_year':
                $this->dateFrom = Carbon::now()->startOfYear()->format('Y-m-d');
                $this->dateTo = Carbon::now()->endOfYear()->format('Y-m-d');
                break;
        }
    }

    public function resetFilters()
    {
        $this->selectedDepartment = '';
        $this->selectedJobTitle = '';
        $this->selectedStage = '';
        $this->selectedStatus = '';
        $this->selectedPeriod = 'current_month';
        $this->updatedSelectedPeriod();
    }

    public function getKpiDataProperty()
    {
        $baseQuery = $this->getBaseQuery();

        return [
            'total_applicants' => $this->getTotalApplicants($baseQuery),
            'shortlisted_candidates' => $this->getShortlistedCandidates($baseQuery),
            'hired_candidates' => $this->getHiredCandidates($baseQuery),
            'rejected_candidates' => $this->getRejectedCandidates($baseQuery),
            'time_to_hire' => $this->getAverageTimeToHire($baseQuery),
            'cost_to_hire' => $this->getCostToHire($baseQuery),
            'open_positions' => $this->getOpenPositions(),
            'offer_acceptance_rate' => $this->offerAcceptanceRate,
            'overall_conversion_rate' => $this->overallConversionRate,
            'interview_success_rate' => $this->interviewSuccessRate,
            'offer_conversion_rate' => $this->offerConversionRate,
            'final_interviewed' => $this->getFinalInterviewed(),
        ];
    }
    public function getChartDataProperty()
    {
        $baseQuery = $this->getBaseQuery();

        return [
            'positions_by_department' => $this->formatChartData($this->getPositionsByDepartment($baseQuery)),
            'applications_by_source' => $this->formatChartData($this->getApplicationsBySource($baseQuery)),
            'recruitment_funnel' => $this->formatChartData($this->getRecruitmentFunnel()),
            'applications_by_department' => $this->formatChartData($this->getApplicationsByDepartment()),
            'applicants_by_stage' => $this->formatChartData($this->getApplicantsByStage()),
            'job_vacancy_aging' => $this->formatChartData($this->getJobVacancyAging()),
            'applications_over_time' => $this->formatChartData($this->getApplicationsOverTime()),
            'hires_over_time' => $this->formatChartData($this->getHiresOverTime()),
        ];
    }

    protected function formatChartData(array $data): array
    {
        return [
            'labels' => array_keys($data),
            'values' => array_values($data),
        ];
    }

    private function getBaseQuery()
    {
        $query = Candidates::query()
            ->join('applicant_data', 'candidates.applicant_data_id', '=', 'applicant_data.id')
            ->join('job_vacancies', 'applicant_data.job_vacancy_id', '=', 'job_vacancies.id')
            ->join('department_divisions', 'job_vacancies.department_id', '=', 'department_divisions.id')
            ->join('job_titles', 'job_vacancies.job_title_id', '=', 'job_titles.id')
            ->join('recruitment_stages', 'candidates.recruitment_stage_id', '=', 'recruitment_stages.id')
            ->join('recruitment_statuses', 'candidates.recruitment_status_id', '=', 'recruitment_statuses.id')
            ->where('candidates.active_status', true)
            ->where('candidates.deleted_status', false);

        // Apply filters
        if ($this->selectedDepartment) {
            $query->where('job_vacancies.department_id', $this->selectedDepartment);
        }

        if ($this->selectedJobTitle) {
            $query->where('job_vacancies.job_title_id', $this->selectedJobTitle);
        }

        if ($this->selectedStage) {
            $query->where('candidates.recruitment_stage_id', $this->selectedStage);
        }

        if ($this->selectedStatus) {
            $query->where('candidates.recruitment_status_id', $this->selectedStatus);
        }

        if ($this->dateFrom && $this->dateTo) {
            $query->whereBetween('candidates.application_date', [$this->dateFrom, $this->dateTo]);
        }

        return $query;
    }

    private function getTotalApplicants($query)
    {
        return $query->count();
    }

    private function getShortlistedCandidates($query)
    {
        return $query->whereHas('recruitmentStage', function($q) {
            $q->where('stage', 'LIKE', '%Shortlist%')
              ->orWhere('stage', 'LIKE', '%Interview%')
              ->orWhere('stage', 'LIKE', '%Screen%')
              ->orWhere('stage', 'LIKE', '%Assess%');
        })->count();
    }

    private function getHiredCandidates($query)
    {
        return $query->whereNotNull('date_hired')->count();
    }

    private function getRejectedCandidates($query)
    {
        return $query->whereHas('recruitmentStatus', function($q) {
            $q->where('status', 'LIKE', '%Reject%')
              ->orWhere('status', 'LIKE', '%Declined%')
              ->orWhere('status', 'LIKE', '%Withdraw%');
        })->count();
    }

    private function getAverageTimeToHire($query)
    {
        $hiredCandidates = $query->whereNotNull('date_hired')
            ->select('application_date', 'date_hired')
            ->get();

        if ($hiredCandidates->isEmpty()) {
            return 0;
        }

        $totalDays = $hiredCandidates->sum(function($candidate) {
            return Carbon::parse($candidate->application_date)
                ->diffInDays(Carbon::parse($candidate->date_hired));
        });

        return round($totalDays / $hiredCandidates->count());
    }

    private function getCostToHire($query)
    {
        // This is a placeholder - you would calculate based on your cost structure
        $hiredCount = $this->getHiredCandidates($query);
        return $hiredCount > 0 ? 9000 * $hiredCount : 0;
    }

    private function getOpenPositions()
    {
        return JobVacancy::where('active_status', true)
            ->where('deleted_status', false)
            ->whereHas('trackerStatus', function($q) {
                $q->where('status', 'LIKE', '%Pending%')
                  ->orWhere('status', 'LIKE', '%In Progress%')
                  ->orWhere('status', 'LIKE', '%On-Track%')
                  ->orWhere('status', 'LIKE', '%Behind Schedule%');
            })->count();
    }

    private function getOfferAcceptanceRate($query)
    {
        $offersExtended = $query->whereHas('recruitmentStage', function($q) {
            $q->where('stage', 'LIKE', '%offer%')
                ->orWhere('stage', 'LIKE', '%hired%');
        })->count();

        $offersAccepted = $query->whereHas('recruitmentStatus', function($q) {
            $q->where('status', 'LIKE', '%Active%')
              ->orWhere('status', 'LIKE', '%Open%');
        })->count();

        return $offersExtended > 0 ? round(($offersAccepted / $offersExtended) * 100) : 0;
    }

    private function getFinalInterviewed()
    {
        $query = DB::table('candidates')
            ->join('applicant_data', 'candidates.applicant_data_id', '=', 'applicant_data.id')
            ->join('job_vacancies', 'applicant_data.job_vacancy_id', '=', 'job_vacancies.id')
            ->join('recruitment_stages', 'candidates.recruitment_stage_id', '=', 'recruitment_stages.id')
            ->where('candidates.active_status', true)
            ->where('candidates.deleted_status', false)
            ->where('recruitment_stages.stage', 'LIKE', '%final%'); // Only include final interviewed

        // Apply filters (except stage)
        if ($this->selectedDepartment) {
            $query->where('job_vacancies.department_id', $this->selectedDepartment);
        }

        if ($this->selectedJobTitle) {
            $query->where('job_vacancies.job_title_id', $this->selectedJobTitle);
        }

        if ($this->selectedStatus) {
            $query->where('candidates.recruitment_status_id', $this->selectedStatus);
        }

        if ($this->dateFrom && $this->dateTo) {
            $query->whereBetween('candidates.application_date', [$this->dateFrom, $this->dateTo]);
        }

        return $query->count(); // Return only the count
    }

    // Chart Part -----------------------------------------------------------------------------------------

    private function getPositionsByDepartment($baseQuery)
    {
        return $baseQuery->clone()
            ->select('department_divisions.department_division', DB::raw('count(distinct job_vacancies.id) as count'))
            ->groupBy('department_divisions.department_division')
            ->get()
            ->pluck('count', 'department_division')
            ->toArray();
    }

    private function getApplicationsBySource($query)
    {
        // This is a placeholder - you might have a source field or derive it differently
        return [
            'Social Media' => rand(20, 40),
            'Job Boards' => rand(30, 50),
            'Tech Hire' => rand(25, 35),
            'Referrals' => rand(15, 25)
        ];
    }

    private function getRecruitmentFunnel()
    {
        $jobTitleId = $this->selectedJobTitle;
        if (!$jobTitleId) return [];

        // Step 1: Get the most recent open job vacancy for the selected job title
        $jobVacancy = JobVacancy::where([
                ['active_status', true],
                ['deleted_status', false],
                ['job_title_id', $jobTitleId],
                ['tracker_status_id', 7]
            ])
            ->latest() // get most recent
            ->first();

        if (!$jobVacancy) return [];

        // Step 2: Fetch stage IDs once
        $stagesShown = [
            'Application',
            'Paper Screened',
            'Initial Interviewed',
            'Final Interviewed',
            'Job Offered',
            'Hired',
        ];

        $stageIds = RecruitmentStages::whereIn('stage', $stagesShown)
            ->pluck('id', 'stage'); // ['Hired' => 6, ...]

        // Step 3: Aggregate counts in a single optimized query
        $counts = Candidates::selectRaw('recruitment_stage_id, COUNT(*) as total')
            ->where('active_status', true)
            ->where('deleted_status', false)
            ->whereIn('applicant_data_id', function ($query) use ($jobVacancy) {
                $query->select('id')
                    ->from('applicant_data')
                    ->where('job_vacancy_id', $jobVacancy->id);
            })
            ->whereIn('recruitment_stage_id', $stageIds->values())
            ->groupBy('recruitment_stage_id')
            ->pluck('total', 'recruitment_stage_id');

        // Step 4: Format recruitment funnel
        $recruitmentFunnel = [];
        foreach ($stagesShown as $stage) {
            $stageId = $stageIds[$stage] ?? null;
            $recruitmentFunnel[$stage] = $stageId ? ($counts[$stageId] ?? 0) : 0;
        }

        // Step 5: KPI Calculations
        $applications = $recruitmentFunnel['Application'] ?? 0;
        $initial = $recruitmentFunnel['Initial Interviewed'] ?? 0;
        $final = $recruitmentFunnel['Final Interviewed'] ?? 0;
        $offered = $recruitmentFunnel['Job Offered'] ?? 0;
        $hired = $recruitmentFunnel['Hired'] ?? 0;

        $this->offerAcceptanceRate = $offered > 0 ? round(($hired / $offered) * 100, 2) : 0;
        $this->overallConversionRate = $applications > 0 ? round(($hired / $applications) * 100, 2) : 0;
        $this->interviewSuccessRate = $initial > 0 ? round(($final / $initial) * 100, 2) : 0;
        $this->offerConversionRate = $final > 0 ? round(($offered / $final) * 100, 2) : 0;

        return $recruitmentFunnel;
    }

    private function getApplicationsByDepartment()
    {
        $query = DB::table('candidates')
            ->join('applicant_data', 'candidates.applicant_data_id', '=', 'applicant_data.id')
            ->join('job_vacancies', 'applicant_data.job_vacancy_id', '=', 'job_vacancies.id')
            ->join('department_divisions', 'job_vacancies.department_id', '=', 'department_divisions.id')
            ->where('candidates.active_status', true)
            ->where('candidates.deleted_status', false);

        // Apply filters
        if ($this->selectedDepartment) {
            $query->where('job_vacancies.department_id', $this->selectedDepartment);
        }

        if ($this->selectedJobTitle) {
            $query->where('job_vacancies.job_title_id', $this->selectedJobTitle);
        }

        if ($this->selectedStage) {
            $query->where('candidates.recruitment_stage_id', $this->selectedStage);
        }

        if ($this->selectedStatus) {
            $query->where('candidates.recruitment_status_id', $this->selectedStatus);
        }

        if ($this->dateFrom && $this->dateTo) {
            $query->whereBetween('candidates.application_date', [$this->dateFrom, $this->dateTo]);
        }

        // Show only one department if selected
        if ($this->selectedDepartment) {
            $divisionName = DB::table('department_divisions')
                ->where('id', $this->selectedDepartment)
                ->value('department_division');

            return [$divisionName => $query->count()];
        }

        // Default: group by division
        return $query
            ->select('department_divisions.department_division as division', DB::raw('COUNT(*) as count'))
            ->groupBy('department_divisions.department_division')
            ->pluck('count', 'division')
            ->toArray();
    }

    private function getApplicantsByStage()
    {
        $query = DB::table('candidates')
            ->join('applicant_data', 'candidates.applicant_data_id', '=', 'applicant_data.id')
            ->join('job_vacancies', 'applicant_data.job_vacancy_id', '=', 'job_vacancies.id')
            ->join('recruitment_stages', 'candidates.recruitment_stage_id', '=', 'recruitment_stages.id')
            ->where('candidates.active_status', true)
            ->where('candidates.deleted_status', false);

        // Apply filters
        if ($this->selectedDepartment) {
            $query->where('job_vacancies.department_id', $this->selectedDepartment);
        }

        if ($this->selectedJobTitle) {
            $query->where('job_vacancies.job_title_id', $this->selectedJobTitle);
        }

        if ($this->selectedStage) {
            $query->where('candidates.recruitment_stage_id', $this->selectedStage);
        }

        if ($this->selectedStatus) {
            $query->where('candidates.recruitment_status_id', $this->selectedStatus);
        }

        if ($this->dateFrom && $this->dateTo) {
            $query->whereBetween('candidates.application_date', [$this->dateFrom, $this->dateTo]);
        }

        return $query
            ->select('recruitment_stages.stage as stage', DB::raw('COUNT(*) as count'))
            ->groupBy('recruitment_stages.stage')
            ->pluck('count', 'stage')
            ->toArray();
    }

    private function getJobVacancyAging()
    {
        $query = DB::table('job_vacancies')
            ->join('job_titles', 'job_vacancies.job_title_id', '=', 'job_titles.id')
            ->where('job_vacancies.active_status', true)
            ->where('job_vacancies.deleted_status', false);

        // Apply filters if needed (optional)
        if ($this->selectedDepartment) {
            $query->where('job_vacancies.department_id', $this->selectedDepartment);
        }

        if ($this->selectedJobTitle) {
            $query->where('job_vacancies.job_title_id', $this->selectedJobTitle);
        }

        // Calculate the average days open (aging)
        return $query
            ->select('job_titles.title', DB::raw('AVG(DATEDIFF(CURDATE(), job_vacancies.date_opened)) as avg_days_open'))
            ->groupBy('job_titles.title')
            ->pluck('avg_days_open', 'title')
            ->toArray();
    }

    private function getApplicationsOverTime()
    {
        $query = DB::table('candidates')
            ->join('applicant_data', 'candidates.applicant_data_id', '=', 'applicant_data.id')
            ->join('job_vacancies', 'applicant_data.job_vacancy_id', '=', 'job_vacancies.id')
            ->where('candidates.active_status', true)
            ->where('candidates.deleted_status', false);

        // Apply filters
        if ($this->selectedDepartment) {
            $query->where('job_vacancies.department_id', $this->selectedDepartment);
        }
        if ($this->selectedJobTitle) {
            $query->where('job_vacancies.job_title_id', $this->selectedJobTitle);
        }
        if ($this->selectedStage) {
            $query->where('candidates.recruitment_stage_id', $this->selectedStage);
        }
        if ($this->selectedStatus) {
            $query->where('candidates.recruitment_status_id', $this->selectedStatus);
        }
        if ($this->dateFrom && $this->dateTo) {
            $query->whereBetween('candidates.application_date', [$this->dateFrom, $this->dateTo]);
        }

        // Group by date (Y-m-d)
        return $query
            ->select(DB::raw('DATE(candidates.application_date) as date'), DB::raw('COUNT(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();
    }

    private function getHiresOverTime()
    {
        $query = DB::table('candidates')
            ->join('applicant_data', 'candidates.applicant_data_id', '=', 'applicant_data.id')
            ->join('job_vacancies', 'applicant_data.job_vacancy_id', '=', 'job_vacancies.id')
            ->where('candidates.active_status', true)
            ->where('candidates.deleted_status', false)
            ->whereNotNull('candidates.date_hired'); // Only hired candidates

        // Apply filters
        if ($this->selectedDepartment) {
            $query->where('job_vacancies.department_id', $this->selectedDepartment);
        }
        if ($this->selectedJobTitle) {
            $query->where('job_vacancies.job_title_id', $this->selectedJobTitle);
        }
        if ($this->selectedStage) {
            $query->where('candidates.recruitment_stage_id', $this->selectedStage);
        }
        if ($this->selectedStatus) {
            $query->where('candidates.recruitment_status_id', $this->selectedStatus);
        }
        if ($this->dateFrom && $this->dateTo) {
            $query->whereBetween('candidates.date_hired', [$this->dateFrom, $this->dateTo]);
        }

        return $query
            ->select(DB::raw('DATE(candidates.date_hired) as date'), DB::raw('COUNT(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();
    }

    // Detailed Applications Table  Part ------------------------------------------------------------------

    public function getDetailedDataProperty()
    {
        return $this->getDetailedApplications();
    }

    private function getDetailedApplications()
    {
        return $this->getBaseQuery()
            ->select(
                'candidates.first_name',
                'candidates.last_name',
                'candidates.application_date',
                'candidates.date_hired',
                'job_titles.title as job_title',
                'department_divisions.department_division as department',
                'recruitment_stages.stage as stage',
                'recruitment_stages.color as stage_color',
                'recruitment_statuses.status as status',
                'recruitment_statuses.color as status_color',
            )
            ->orderBy('candidates.application_date', 'desc')
            ->paginate(5); // 👈 paginate here
            // ->limit(50)
            // ->get();
    }


    public function render()
    {
        $this->dispatchBrowserEvent('chart-data-updated', [
            'chartData' => $this->chartData
        ]);

        return view('livewire.dashboard', [
            'kpiData' => $this->kpiData,
            'chartData' => $this->chartData,
            'detailedData' => $this->detailedData
        ]);
    }
}
