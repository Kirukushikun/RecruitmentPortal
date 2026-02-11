<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidates extends Model
{
    use HasFactory;

    protected $fillable = [
        'last_name',
        'first_name',
        'middle_name',
        'suffix',
        'sex',
        'marital_status',
        'citizenship',
        'educational_attainment',
        'programme',
        'school',
        'region',
        'province',
        'city',
        'barangay',
        'street_address',
        'zip_code',
        'phone_number',
        'email',
        'date_of_birth',
        'employment_status',
        'recruitment_stage_id',
        'recruitment_status_id',
        'application_date',
        'date_hired',
        'remarks',
        'resume',
        'applicant_data_id',
        'encoded_by_id',
        'active_status',
        'deleted_status',
    ];

    public function applicantData()
    {
        return $this->belongsTo(ApplicantData::class, 'applicant_data_id');
    }
    public function recruitmentStage()
    {
        return $this->belongsTo(RecruitmentStages::class, 'recruitment_stage_id');
    }
    public function recruitmentStatus()
    {
        return $this->belongsTo(RecruitmentStatus::class, 'recruitment_status_id');
    }
    public function encodedBy()
    {
        return $this->belongsTo(User::class, 'encoded_by_id');
    }

    public function getFullNameAttribute()
    {
        return trim("{$this->last_name} {$this->first_name} {$this->middle_name} {$this->suffix}");
    }

}
