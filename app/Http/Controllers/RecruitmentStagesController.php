<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RecruitmentStages;
use Yajra\DataTables\Facades\DataTables;
use Auth;
use Illuminate\Support\Facades\Crypt;
use App\Http\Controllers\GeneralController as GC;
use App\Http\Controllers\AuditController as AC;
use App\Http\Controllers\AccessController as ACC;

class RecruitmentStagesController extends Controller
{
    public function recruitmentStageDiv()
    {
        return view('recruitment-stages.recruitment-stages');
    }

    public function showRecruitmentStageDiv($id)
    {
        return view('recruitment-stages.recruitment-stages-update', ['recruitment_stage_id' => GC::decryptString($id)]);
    }

    public function recruitmentStageList(Request $request)
    {
        if ($request->ajax()) {

            $status = RecruitmentStages::where('active_status', operator: 1)->get();
            $data = collect();

            if ($status->count() > 0) {
                $ctr = 1;
                foreach ($status as $al) {
                    $data->push([
                        'id' => $ctr,
                        'stage' => $al->stage,
                        'color' => $al->color,
                        'description' => $al->description,
                        'date_created' => $al->created_at->format('d-m-Y / H:i:s'),
                        'action' =>
                            (ACC::checkAccess(Auth::id(), 'recstag_edit') ?
                                '<a href="' . route('recruitment.stage.div.show', ['id' => Crypt::encryptString($al->id)]) . '"' . " class='btn btn-success btn-sm'><i class='fas fa-edit'></i>
                                    UPDATE
                                </a> "
                                : "") .
                            (ACC::checkAccess(Auth::id(), 'recstag_del') ?
                                "| <a href='" . route('delete.item', ['type' => 'RecruitmentStages', 'id' => Crypt::encryptString($al->id)]) . "' class='btn btn-danger btn-sm'><i class='fas fa-trash'></i>
                                    DELETE
                                </a>"
                                : "") .
                            (ACC::checkAccess(Auth::id(), 'recstag_edit') == false && ACC::checkAccess(Auth::user()->id, 'recstag_del') == false ? '<a class="btn btn-info disabled">N/A</a>' : "")
                    ]);
                    $ctr++;
                }
            }
            return DataTables::of($data)
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('recruitment-stages.recruitment-stages-table');
    }
}
