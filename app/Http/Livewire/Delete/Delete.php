<?php

namespace App\Http\Livewire\Delete;

use App\Models\ApplicantData;
use Livewire\Component;

use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

use Auth;
use Illuminate\Support\Facades\Crypt;
use App\Http\Controllers\GeneralController as GC;
use App\Http\Controllers\AuditController as AC;
use App\Models\User;
use App\Models\Audit;
use App\Models\Access;


use App\Models\Category;//
use App\Models\DepartmentDivision;//
use App\Models\FarmLocation;//
use App\Models\FrequenVisit;//
use App\Models\RecruitmentStatus;//
use App\Models\RecruitmentStages;
use App\Models\JobVacancyTrackerStatus;//
use App\Models\JobTitle;//
use App\Models\HiringManager;//
use App\Models\JobVacancy; // Assuming this is the model for JobVacancy
use App\Models\Location; // Assuming this is the model for Candidates




class Delete extends Component
{
    protected $listeners = ['deleteData'];
    public $item_type;
    public $item_id;
    public $item_name;
    public $deleted_status = false;

    public function mount($type, $id)
    {
        $this->item_type = $type;
        $this->item_id = $id;

        switch ($type) {
            case "ApplicantData":
                $applicant = ApplicantData::with('jobVacancy.jobTitle')->findOrFail($id);
                $this->item_name = $applicant->jobVacancy?->jobTitle?->title ?? 'N/A';
                break;
            case "JobVacancy":
                $this->item_name = JobVacancy::with(['jobTitle'])->findorfail($id)->jobTitle->title;
                break;
            case "DepartmentDivision":
                $this->item_name = DepartmentDivision::findorfail($id)->department_division;
                break;
            case "FarmLocation":
                $this->item_name = FarmLocation::findorfail($id)->farm_location;
                break;
            case "Location":
                $this->item_name = Location::findorfail($id)->location;
                break;
            case "FrequenVisit":
                $this->item_name = FrequenVisit::findorfail($id)->frequen_visit;
                break;
            case "RecruitmentStatus":
                $this->item_name = RecruitmentStatus::findorfail($id)->status;
                break;
            case "RecruitmentStages":
                $this->item_name = RecruitmentStages::findorfail($id)->stage;
                break;
            case "TrackerStatus":
                $this->item_name = JobVacancyTrackerStatus::findorfail($id)->status;
                break;
            case "JobTitle":
                $this->item_name = JobTitle::findorfail($id)->title;
                break;
            case "HiringManager":
                $this->item_name = HiringManager::findorfail($id)->first_name . ' ' .
                    HiringManager::findorfail($id)->middle_name . ' ' .
                    HiringManager::findorfail($id)->last_name . ', ' .
                    HiringManager::findorfail($id)->suffix;
                break;

            default:
                abort(404); // Handle unknown type
        }
    }

    public function deleteData()
    {
        $to_be_deleted = null;

        // try{
        switch ($this->item_type) {
            case "ApplicantData":
                $to_be_deleted = ApplicantData::findorfail($this->item_id);
                break;
            case "JobVacancy":
                $to_be_deleted = JobVacancy::findorfail($this->item_id);
                break;
            case "DepartmentDivision":
                $to_be_deleted = DepartmentDivision::findorfail($this->item_id);
                break;
            case "FarmLocation":
                $to_be_deleted = FarmLocation::findorfail($this->item_id);
                break;
            case "Location":
                $to_be_deleted = Location::findorfail($this->item_id);
                break;
            case "FrequenVisit":
                $to_be_deleted = FrequenVisit::findorfail($this->item_id);
                break;
            case "RecruitmentStatus":
                $to_be_deleted = RecruitmentStatus::findorfail($this->item_id);
                break;
            case "RecruitmentStages":
                $to_be_deleted = RecruitmentStages::findorfail($this->item_id);
                break;
            case "TrackerStatus":
                $to_be_deleted = JobVacancyTrackerStatus::findorfail($this->item_id);
                break;
            case "JobTitle":
                $to_be_deleted = JobTitle::findorfail($this->item_id);
                break;
            case "HiringManager":
                $to_be_deleted = HiringManager::findorfail($this->item_id);
                break;

            default:
                abort(404); // Handle unknown type
        }
        $to_be_deleted_old = $to_be_deleted;
        // $to_be_deleted->active_status = 0;

        try {
            $this->deleted_status = true;
            $to_be_deleted->deleted_status = true; // Set deleted_status to true
            $to_be_deleted->active_status = false;
            $to_be_deleted->save();
            $log_entry = [
                'Delete',
                $this->item_type,
                $to_be_deleted_old,
                '',
            ];
            AC::logEntry($log_entry);
            $this->emit('deletedStatus', 1);

        } catch (QueryException $e)
        {

            $this->deleted_status = false;

            $log_entry = [
                'Delete Failed',
                $this->item_type,
                $to_be_deleted,
                '',
            ];
            AC::logEntry($log_entry);
            $this->emit('deletedStatus', 0);
        }
    }

    public function render()
    {
        return view('livewire.delete.delete');
    }
}
