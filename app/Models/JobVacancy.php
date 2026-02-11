<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobVacancy extends Model
{
    use HasFactory;

    protected $table = 'job_vacancies';

    protected $fillable = [
        'job_title_id',
        'department_id',
        'location_id',
        'hiring_manager_id',
        'date_opened',
        'target_fill_date',
        'deadline',
        'job_type',
        'job_level',
        'salary',
        'date_closed',
        'days_open',
        'tracker_status_id',
        'remarks',
        'urgent',
        'hiring_multiple_candidates',
        'active_status',
        'deleted_status',
        'encoded_by_id'
    ];

    protected $casts = [
        'date_opened' => 'date',
        'target_fill_date' => 'date',
        'active_status' => 'boolean',
        'deleted_status' => 'boolean',
    ];

    public function jobTitle()
    {
        return $this->belongsTo(JobTitle::class);
    }

    public function departmentDivision()
    {
        return $this->belongsTo(DepartmentDivision::class, 'department_id');
    }

    public function hiringManager()
    {
        return $this->belongsTo(HiringManager::class);
    }

    public function trackerStatus()
    {
        return $this->belongsTo(JobVacancyTrackerStatus::class, 'tracker_status_id');
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function encodedBy()
    {
        return $this->belongsTo(User::class, 'encoded_by_id');
    }

    public function getHiringManagerFullNameAttribute()
    {
        return trim("{$this->hiringManager->last_name} {$this->hiringManager->first_name} {$this->hiringManager->middle_name} {$this->hiringManager->suffix}");
    }
}
