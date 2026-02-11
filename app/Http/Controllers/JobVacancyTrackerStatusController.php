<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\JobVacancyTrackerStatus;
use Yajra\DataTables\Facades\DataTables;
use Auth;
use Illuminate\Support\Facades\Crypt;
use App\Http\Controllers\GeneralController as GC;
use App\Http\Controllers\AuditController as AC;
use App\Http\Controllers\AccessController as ACC;

class JobVacancyTrackerStatusController extends Controller
{
    public function jobVacancyTrackerStatusDiv()
    {
        return view('job-vacancy-tracker-status.job-vacancy-tracker-status');
    }

    public function showJobVacancyTrackerStatusDiv($id)
    {
        return view('job-vacancy-tracker-status.job-vacancy-tracker-status-update', ['job_vacancy_tracker_status_id' => GC::decryptString($id)]);
    }

    public function jobVacancyTrackerStatusList(Request $request)
    {
        if ($request->ajax()) {

            $status = JobVacancyTrackerStatus::where('active_status', 1)->get();
            $data = collect();

            if ($status->count() > 0) {
                $ctr = 1;
                foreach ($status as $al) {
                    $data->push([
                        'id' => $ctr,
                        'status' => $al->status,
                        'color' => $al->color,
                        'description' => $al->description,
                        'date_created' => $al->created_at->format('d-m-Y / H:i:s'),
                        'action' =>
                            (ACC::checkAccess(Auth::id(), 'trastat_edit') ?
                                '<a href="' . route('job.vacancy.tracker.status.div.show', ['id' => Crypt::encryptString($al->id)]) . '"' . " class='btn btn-success btn-sm'><i class='fas fa-edit'></i>
                                    UPDATE
                                </a> "
                                : "") .
                            (ACC::checkAccess(Auth::id(), 'trastat_del') ?
                                "| <a href='" . route('delete.item', ['type' => 'TrackerStatus', 'id' => Crypt::encryptString($al->id)]) . "' class='btn btn-danger btn-sm'><i class='fas fa-trash'></i>
                                    DELETE
                                </a>"
                                : "") .
                            (ACC::checkAccess(Auth::id(), 'trastat_edit') == false && ACC::checkAccess(Auth::user()->id, 'trastat_del') == false ? '<a class="btn btn-info disabled">N/A</a>' : "")
                    ]);
                    $ctr++;
                }
            }
            return DataTables::of($data)
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('job-vacancy-tracker-status.job-vacancy-tracker-status-table');
    }
}
