<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\ApplicantData as AD;
use App\Models\JobVacancy as JV;
use App\Models\JobTitle as JT;
use App\Models\HiringManager as HM;
use App\Models\DepartmentDivision as DD;
use App\Models\RecruitmentStage as RS;
use App\Models\Location as LC;
use App\Models\Candidates as CND;
use Yajra\DataTables\Facades\DataTables;
use Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\GeneralController as GC;
use App\Http\Controllers\AccessController as ACC;
use App\Exports\ApplicantCandidatesExport;
use Maatwebsite\Excel\Facades\Excel;

class ApplicantDataController extends Controller
{
    public function applicantDataDiv()
    {
        return view('applicant-data.applicant-data');
    }

    public function showApplicantDataDiv($id)
    {
        return view('applicant-data.applicant-data-update', ['applicant_data_id' => GC::decryptString($id)]);
    }

    public function applicantDataList(Request $request)
    {
        if ($request->ajax()) {

            $applicant_data = AD::with('jobVacancy')
                ->where('active_status', 1)
                ->where('deleted_status', 0)
                ->get();
            $data = collect();

            if($applicant_data->count() > 0) {
                $ctr = 1;
                foreach($applicant_data as $ad) {
                    $data->push([
                        'id' => $ctr,
                        'job_title' => strtoupper(JT::find($ad->jobVacancy->job_title_id)->title ?? 'N/A'),
                        'hiring_manager' => strtoupper(string: HM::find($ad->jobVacancy->hiring_manager_id)->full_name ?? 'N/A'),
                        'department' => strtoupper(DD::find($ad->jobVacancy->department_id)->department_division ?? 'N/A'),
                        'location' => strtoupper(LC::find($ad->jobVacancy->location_id)->location ?? 'N/A'),
                        'candidates' => '<a href="#" class="btn btn-primary btn-sm" onclick="viewCandidates(' . $ad->id . ')"><i class="fas fa-users"></i> View Candidates</a>',
                        'posting_date' => optional($ad->jobVacancy->date_opened)->format('m-d-Y') ?? 'N/A',
                        'date_created' => optional($ad->created_at)->format('d-m-Y / H:i:s'),
                        'action' =>
                            (ACC::checkAccess(Auth::id(), 'rde_edit') ?
                                '<a href="' . route('applicant.data.div.show', ['id' => Crypt::encryptString($ad->id)]) . '"' .  " class='btn btn-success btn-sm'><i class='fas fa-edit'></i>
                                    UPDATE
                                </a> "
                                 : "") .
                            (ACC::checkAccess(Auth::id(), 'rde_del') ?
                                "| <a href='" . route('delete.item', ['type' => 'ApplicantData', 'id' => Crypt::encryptString($ad->id)]) . "' class='btn btn-danger btn-sm'><i class='fas fa-trash'></i>
                                    DELETE
                                </a>"
                                 : "") .
                            (ACC::checkAccess(Auth::id(), 'rde_edit') == false && ACC::checkAccess(Auth::user()->id, 'rde_del') == false ? '<a class="btn btn-info disabled">N/A</a>' : "")
                    ]);
                    $ctr++;
                }
            }
            return DataTables::of($data)
                    ->rawColumns(['action', 'candidates'])
                    ->make(true);
        }

        return view('applicant-data.applicant-data-table');
    }



    public function getCandidates($id)
    {
        $applicantDataId = $id;

        $candidates = CND::with('recruitmentStage', 'recruitmentStatus')
                        ->where('applicant_data_id', $applicantDataId)
                        ->where('active_status', true)
                        ->where('deleted_status', false)
                        ->get();

        $data = $candidates->map(function ($candidate, $index) {
            return [
                'id' => $index + 1,
                'last_name' => $candidate->last_name,
                'first_name' => $candidate->first_name,
                'middle_name' => $candidate->middle_name ?? '-',
                'suffix' => $candidate->suffix ?? '-',
                'sex' => $candidate->sex,
                'recruitment_stage' => '<span class="badge" style="background-color: ' . $candidate->recruitmentStage->color . '; color: white;">' . $candidate->recruitmentStage->stage . '</span>',
                'recruitment_status' => '<span class="badge" style="background-color: ' . $candidate->recruitmentStatus->color . '; color: white;">' . $candidate->recruitmentStatus->status . '</span>',
                'application_date' => $candidate->application_date ?? '-',
                'date_hired' => $candidate->date_hired ?? '-',
                'view_resume' => '<a href="' . asset('storage/' . $candidate->resume) . '" target="_blank" class="btn btn-primary btn-sm"><i class="fas fa-file"></i> View Resume</a>',

            ];
        });

        return response()->json(['data' => $data]);
    }

    public function export()
    {
        return Excel::download(new ApplicantCandidatesExport, 'Applicants-Recruitment-Data-' . date('Y-m-d') . '.xlsx');
    }


}
