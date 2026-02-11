<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\ApplicantData as AD;
use App\Models\JobVacancy as JV;
use App\Models\Candidates as CND;
use Yajra\DataTables\Facades\DataTables;
use Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\GeneralController as GC;
use App\Http\Controllers\AccessController as ACC;

class JobVacancyController extends Controller
{
    public function jobVacancyDiv()
    {
        return view('job-vacancy.job-vacancy');
    }

    public function showJobVacancyDiv($id)
    {
        return view('job-vacancy.job-vacancy-update', ['job_vacancy_id' => GC::decryptString($id)]);
    }

    public function jobVacancyList(Request $request)
        {
        if ($request->ajax()) {

            // ✅ Step 1: Query data using query builder
            $applicantData = DB::table('job_vacancies as ad')
                ->leftJoin('job_titles as jt', 'jt.id', '=', 'ad.job_title_id')
                ->leftJoin('hiring_managers as hm', 'hm.id', '=', 'ad.hiring_manager_id')
                ->leftJoin('department_divisions as d', 'd.id', '=', 'ad.department_id')
                ->leftJoin('job_vacancy_tracker_statuses as jvts', 'jvts.id', '=', 'ad.tracker_status_id')
                ->leftJoin('locations as lc', 'lc.id', '=', 'ad.location_id')
                ->where('ad.active_status', 1)
                ->select([
                    'ad.id',
                    'jt.title as job_title',
                    DB::raw("CONCAT(hm.first_name, ' ', hm.last_name) as hiring_manager"),
                    'd.department_division as department',
                    'ad.date_opened as posting_date',
                    'jvts.status as tracker_status',
                    'jvts.color as tracker_status_color',
                    'ad.target_fill_date',
                    'ad.urgent',
                    'ad.hiring_multiple_candidates',
                    'lc.location as location', // Assuming location_id is needed
                    'ad.deadline',
                    'ad.job_type',
                    'ad.job_level',
                    'ad.salary',
                    'ad.date_closed',
                    'ad.days_open',
                    'ad.remarks',
                    'ad.created_at',
                ])
                ->orderBy('ad.id')
                ->get();

            // ✅ Step 2: Check access only once (prevents thousands of duplicate queries)
            $canEdit = ACC::checkAccess(Auth::id(), 'jv_edit');
            $canDelete = ACC::checkAccess(Auth::id(), 'jv_del');

            // ✅ Step 3: Transform data
            $ctr = 1;
            $data = $applicantData->map(function ($ad) use (&$ctr, $canEdit, $canDelete) {
                $actionButtons = '';

                if ($canEdit) {
                    $actionButtons .= '<a href="' . route('job.vacancy.div.show', ['id' => Crypt::encryptString($ad->id)]) . '" class="btn btn-success btn-sm"><i class="fas fa-edit"></i> UPDATE</a> ';
                }

                if ($canDelete) {
                    $actionButtons .= '| <a href="' . route('delete.item', ['type' => 'JobVacancy', 'id' => Crypt::encryptString($ad->id)]) . '" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> DELETE</a>';
                }

                if (empty($actionButtons)) {
                    $actionButtons = '<a class="btn btn-info disabled">N/A</a>';
                }

                return [
                    'id' => $ctr++,
                    'job_title' => $ad->job_title ?? 'N/A',
                    'hiring_manager' => $ad->hiring_manager ?? 'N/A',
                    'department' => $ad->department ?? 'N/A',
                    'posting_date' => $ad->posting_date ?? 'N/A',
                    'target_fill_date' => $ad->target_fill_date ?? 'N/A',
                    'days_open' => $ad->days_open ?? 0,
                    'urgent' => $ad->urgent ? '<span class="badge badge-danger">URGENT</span>' : '<span class="badge badge-secondary">NOT URGENT</span>',
                    'hiring_multiple_candidates' => $ad->hiring_multiple_candidates ? '<span class="badge badge-success">YES</span>' : '<span class="badge badge-secondary">NO</span>',
                    'location' => $ad->location ?? 'N/A',
                    'deadline' => $ad->deadline ?? 'N/A',
                    'job_type' => $ad->job_type ?? 'N/A',
                    'job_level' => $ad->job_level ?? 'N/A',
                    'salary' => $ad->salary ?? 'N/A',
                    'date_closed' => $ad->date_closed ?? 'N/A',
                    'tracker_status' => '<span class="badge" style="background-color: ' . $ad->tracker_status_color . '; color: white;">' . $ad->tracker_status . '</span>',
                    'action' => $actionButtons,
                ];
            });

            // ✅ Step 4: Return DataTable
            return DataTables::of($data)
                ->rawColumns(['action', 'tracker_status', 'urgent', 'hiring_multiple_candidates'])
                ->make(true);
        }

        return view('job-vacancy.job-vacancy-table');
    }


}
