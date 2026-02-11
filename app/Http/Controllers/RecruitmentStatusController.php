<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\RecruitmentStatus;
use Yajra\DataTables\Facades\DataTables;
use Auth;
use Illuminate\Support\Facades\Crypt;
use App\Http\Controllers\GeneralController as GC;
use App\Http\Controllers\AuditController as AC;
use App\Http\Controllers\AccessController as ACC;


class RecruitmentStatusController extends Controller
{
    public function recruitmentStatusDiv()
    {
        return view('recruitment-status.recruitment-status');
    }

    public function showRecruitmentStatusDiv($id)
    {
        return view('recruitment-status.recruitment-status-update', ['recruitment_status_id' => GC::decryptString($id)]);
    }

    public function recruitmentStatusList(Request $request)
    {
        if ($request->ajax()) {

            $status = RecruitmentStatus::where('active_status', 1)->get();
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
                            (ACC::checkAccess(Auth::id(), 'recstat_edit') ?
                                '<a href="' . route('recruitment.status.div.show', ['id' => Crypt::encryptString($al->id)]) . '"' . " class='btn btn-success btn-sm'><i class='fas fa-edit'></i>
                                    UPDATE
                                </a> "
                                : "") .
                            (ACC::checkAccess(Auth::id(), 'recstat_del') ?
                                "| <a href='" . route('delete.item', ['type' => 'RecruitmentStatus', 'id' => Crypt::encryptString($al->id)]) . "' class='btn btn-danger btn-sm'><i class='fas fa-trash'></i>
                                    DELETE
                                </a>"
                                : "") .
                            (ACC::checkAccess(Auth::id(), 'recstat_edit') == false && ACC::checkAccess(Auth::user()->id, 'recstat_del') == false ? '<a class="btn btn-info disabled">N/A</a>' : "")
                    ]);
                    $ctr++;
                }
            }
            return DataTables::of($data)
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('recruitment-status.recruitment-status-table');
    }

}
