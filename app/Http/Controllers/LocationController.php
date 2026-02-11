<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Location as LC;
use Yajra\DataTables\Facades\DataTables;
use Auth;
use Illuminate\Support\Facades\Crypt;
use App\Http\Controllers\GeneralController as GC;
use App\Http\Controllers\AuditController as AC;
use App\Http\Controllers\AccessController as ACC;

class LocationController extends Controller
{
    /**
     * Department Division
     */
    public function deptLoc()
    {
        return view('location.location');
    }

    public function showDeptLoc($id)
    {
        return view('location.location-update', ['location_id' => GC::decryptString($id)]);
    }

    public function ddList(Request $request)
    {
        if($request->ajax()) {

            $location = LC::where('active_status', 1)->get();
            $data = collect();

            if($location->count() > 0) {
                $ctr = 1;
                foreach($location as $al) {
                    $data->push([
                        'id' => $ctr,
                        'location' => strtoupper($al->location),
                        'abbreviation' => strtoupper($al->abbreviation),
                        'date_created' => $al->created_at->format('d-m-Y / H:i:s'),
                        'action' =>
                            (ACC::checkAccess(Auth::id(), 'loc_edit') ?
                                '<a href="' . route('location.div.show', ['id' => Crypt::encryptString($al->id)]) . '"' .  " class='btn btn-success btn-sm'><i class='fas fa-edit'></i>
                                    UPDATE
                                </a> "
                                 : "") .
                            (ACC::checkAccess(Auth::id(), 'loc_del') ?
                                "| <a href='" . route('delete.item', ['type' => 'Location', 'id' => Crypt::encryptString($al->id)]) . "' class='btn btn-danger btn-sm'><i class='fas fa-trash'></i>
                                    DELETE
                                </a>"
                                 : "") .
                            (ACC::checkAccess(Auth::id(), 'loc_edit') == false && ACC::checkAccess(Auth::user()->id, 'loc_del') == false ? '<a class="btn btn-info disabled">N/A</a>' : "")
                    ]);
                    $ctr++;
                }
            }
            return DataTables::of($data)
                    ->rawColumns(['action'])
                    ->make(true);
        }
        return view('location.location-table');
    }

    public function ddRemoveFilter()
    {
        $location = LC::where('active_status', 1)->get();
        $data = collect();

        if($location->count() > 0) {
            $ctr = 1;
            foreach($location as $al) {
                $data->push([
                    'id' => $ctr,
                    'location' => strtoupper($al->location),
                    'abbreviation' => strtoupper($al->abbreviation),
                    'date_created' => $al->created_at->format('d-m-Y / H:i:s'),
                    'action' => '<button class="btn btn-success btn-sm" disabled>N/A</button>'
                ]);
                $ctr++;
            }
        }
        return DataTables::of($data)
                ->rawColumns(['action'])
                ->make(true);
    }

    /**
     * wsLocationOrDepartment
     * This Function is for Filtering the table using Location and Department
     * @param   $field_name, $field_value
     * @return   DataTables::of($data)->rawColumns(['action'])->make(true);
     */
    public function ddLocation($field_name = null, $field_value = null)
    {
        $data = collect();

        $location = LC::where('active_status', 1)
            ->where($field_name == 'location' ? "location" : "location", $field_value)
            ->get();

        if ($location->count() > 0) {
            foreach ($location as $key => $al) {
                $data->push([
                    'id' => $key + 1,
                    'location' => strtoupper($al->location),
                    'abbreviation' => strtoupper($al->abbreviation),
                    'date_created' => $al->created_at->format('d-m-Y / H:i:s'),
                    'action' => '<button class="btn btn-success btn-sm" disabled>N/A</button>'
                ]);
            }
        }

        return DataTables::of($data)->rawColumns(['action'])->make(true);
    }

    public function ddAll($field_location = null)
    {

        $lcoation = LC::where('active_status', 1)
            ->where('lcoation', $field_location)
            ->get();

        $data = collect();
        foreach ($lcoation as $key => $al) {
            $data->push([
                'id' => $key + 1,
                'location' => strtoupper($al->lcoation),
                'abbreviation' => strtoupper($al->abbreviation),
                'date_created' => $al->created_at->format('d-m-Y / H:i:s'),
                'action' => '<button class="btn btn-success btn-sm" disabled>N/A</button>'
            ]);
        }

        return DataTables::of($data)->rawColumns(['action', 'status'])->make(true);

    }
}
