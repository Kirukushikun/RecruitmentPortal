<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\HiringManager as HM;
use Yajra\DataTables\Facades\DataTables;
use Auth;
use Illuminate\Support\Facades\Crypt;
use App\Http\Controllers\GeneralController as GC;
use App\Http\Controllers\AccessController as ACC;

class HiringManagerController extends Controller
{
    public function hiringManagerDiv()
    {
        return view('hiring-manager.hiring-manager');
    }

    public function showHiringManagerDiv($id)
    {
        return view('hiring-manager.hiring-manager-update', ['hiring_manager_id' => GC::decryptString($id)]);
    }

    public function hiringManagerList(Request $request)
    {
        if ($request->ajax()) {

            $hiring_manager = HM::where('active_status', 1)->get();
            $data = collect();

            if ($hiring_manager->count() > 0) {
                $ctr = 1;
                foreach ($hiring_manager as $hm) {
                    $data->push([
                        'id' => $ctr,
                        'name' => strtoupper($hm->honorifics) . ' ' . strtoupper($hm->first_name) . ' ' . strtoupper($hm->middle_name) . ' ' . strtoupper($hm->last_name). ', ' . strtoupper($hm->suffix),
                        'date_created' => $hm->created_at->format('d-m-Y / H:i:s'),
                        'action' =>
                            (ACC::checkAccess(Auth::id(), 'hman_edit') ?
                                '<a href="' . route('hiring.manager.div.show', ['id' => Crypt::encryptString($hm->id)]) . '"' .  " class='btn btn-success btn-sm'><i class='fas fa-edit'></i>
                                    UPDATE
                                </a> "
                                : "") .
                            (ACC::checkAccess(Auth::id(), 'hman_del') ?
                                "| <a href='" . route('delete.item', ['type' => 'HiringManager', 'id' => Crypt::encryptString($hm->id)]) . "' class='btn btn-danger btn-sm'><i class='fas fa-trash'></i>
                                    DELETE
                                </a>"
                                : "") .
                            (ACC::checkAccess(Auth::id(), 'hman_edit') == false && ACC::checkAccess(Auth::user()->id, 'hman_del') == false ? '<a class="btn btn-info disabled">N/A</a>' : "")
                    ]);
                    $ctr++;
                }
            }
            return DataTables::of($data)
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('hiring-manager.hiring-manager-table');
    }
}
