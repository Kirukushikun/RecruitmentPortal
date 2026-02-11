<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\ApplicantData as AD;
use App\Models\Candidates as CND;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class ApplicantCandidatesExport implements FromCollection, WithHeadings
{
    protected $regions, $provinces, $cities, $barangays;

    public function __construct()
    {
        $this->regions   = collect(json_decode(Storage::get('psgc/regions.json'), true))->keyBy('code');
        $this->provinces = collect(json_decode(Storage::get('psgc/provinces.json'), true))->keyBy('code');
        $this->cities    = collect(json_decode(Storage::get('psgc/cities.json'), true))->keyBy('code');
        $this->barangays = collect(json_decode(Storage::get('psgc/barangays.json'), true))->keyBy('code');
    }

    public function getRegionName($code)
    {
        return optional($this->regions->get($code))['regionName'];
    }

    public function getProvinceName($code)
    {
        return optional($this->provinces->get($code))['name'];
    }

    public function getCityOrMunicipalityName($code)
    {
        return optional($this->cities->get($code))['name'];
    }

    public function getBarangayName($code)
    {
        return optional($this->barangays->get($code))['name'];
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $exportData = collect();

        $applicants = AD::with(['jobVacancy', 'jobVacancy.jobTitle', 'jobVacancy.hiringManager', 'jobVacancy.departmentDivision', 'jobVacancy.location', 'candidates.recruitmentStage', 'candidates.recruitmentStatus'])
            ->where('active_status', 1)
            ->get();


        foreach ($applicants as $app) {
            foreach ($app->candidates as $cnd) {
                $exportData->push([
                    'id' => $cnd->id,
                    'job_title' => strtoupper(optional($app->jobVacancy->jobTitle)->title),
                    'hiring_manager' => strtoupper(optional($app->jobVacancy->hiringManager)->full_name),
                    'department' => strtoupper(optional($app->jobVacancy->department)->department_division),
                    'location' => strtoupper(optional($app->jobVacancy->location)->location),
                    'last_name' => $cnd->last_name,
                    'first_name' => $cnd->first_name,
                    'middle_name' => $cnd->middle_name ?? '-',
                    'suffix' => $cnd->suffix ?? '-',
                    'sex' => $cnd->sex,
                    'email' => $cnd->email,
                    'phone_number' => $cnd->phone_number,
                    'date_of_birth' => $cnd->date_of_birth,
                    'marital_status' => $cnd->marital_status,
                    'citizenship' => $cnd->citizenship,
                    'educational_attainment' => $cnd->educational_attainment,
                    'programme' => $cnd->programme,
                    'school' => $cnd->school,
                    'region'    => $this->getRegionName($cnd->region),
                    'province'  => $this->getProvinceName($cnd->province),
                    'city'      => $this->getCityOrMunicipalityName(str_pad($cnd->city, 9, '0', STR_PAD_RIGHT)),
                    'barangay'  => $this->getBarangayName($cnd->barangay),
                    'street_address' => $cnd->street_address,
                    'zip_code' => $cnd->zip_code,
                    'recruitment_stage' => optional($cnd->recruitmentStage)->stage,
                    'recruitment_status' => optional($cnd->recruitmentStatus)->status,
                    'application_date' => $cnd->application_date,
                    'date_hired' => $cnd->date_hired,
                    'posting_date' => optional($app->jobVacancy->date_opened)->format('m-d-Y'),
                    // 'date_created' => optional($app->created_at)->format('Y-m-d H:i:s'),
                ]);
            }
        }

        return $exportData;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Job Title',
            'Hiring Manager',
            'Department',
            'Location',
            'Last Name',
            'First Name',
            'Middle Name',
            'Suffix',
            'Sex',
            'Email',
            'Phone Number',
            'Date of Birth',
            'Marital Status',
            'Citizenship',
            'Educational Attainment',
            'Programme',
            'School',
            'Region',
            'Province',
            'City or Municipality',
            'Barangay',
            'Street Address',
            'Zip Code',
            'Recruitment Stage',
            'Recruitment Status',
            'Application Date',
            'Date Hired',
            'Posting Date',
            // 'Date Created',
        ];
    }
}
