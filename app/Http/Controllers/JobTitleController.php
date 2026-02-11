<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\JobTitle as JT;
use Yajra\DataTables\Facades\DataTables;
use Auth;
use Illuminate\Support\Facades\Crypt;
use App\Http\Controllers\GeneralController as GC;
use App\Http\Controllers\AccessController as ACC;

class JobTitleController extends Controller
{
    public function jobTitleDiv()
    {
        return view('job-title.job-title');
    }

    public function showJobTitleDiv($id)
    {
        return view('job-title.job-title-update', ['job_title_id' => GC::decryptString($id)]);
    }

    public function jobTitleList(Request $request)
    {
        if($request->ajax()) {

            $job_title = JT::where('active_status', 1)->get();
            $data = collect();

            if($job_title->count() > 0) {
                $ctr = 1;
                foreach($job_title as $al) {
                    $data->push([
                        'id' => $ctr,
                        'title' => strtoupper($al->title),
                        'description' => strtoupper($al->description),
                        'date_created' => $al->created_at->format('d-m-Y / H:i:s'),
                        'action' =>
                            (ACC::checkAccess(Auth::id(), 'jt_edit') ?
                                '<a href="' . route('job.title.div.show', ['id' => Crypt::encryptString($al->id)]) . '"' .  " class='btn btn-success btn-sm'><i class='fas fa-edit'></i>
                                    UPDATE
                                </a> "
                                 : "") .
                            (ACC::checkAccess(Auth::id(), 'jt_del') ?
                                "| <a href='" . route('delete.item', ['type' => 'JobTitle', 'id' => Crypt::encryptString($al->id)]) . "' class='btn btn-danger btn-sm'><i class='fas fa-trash'></i>
                                    DELETE
                                </a>"
                                 : "") .
                            (ACC::checkAccess(Auth::id(), 'jt_edit') == false && ACC::checkAccess(Auth::user()->id, 'jt_del') == false ? '<a class="btn btn-info disabled">N/A</a>' : "")
                    ]);
                    $ctr++;
                }
            }
            return DataTables::of($data)
                    ->rawColumns(['action'])
                    ->make(true);
        }
        return view('job-title.job-title-table');
    }
}
