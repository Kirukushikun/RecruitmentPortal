<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HiringManager extends Model
{
    use HasFactory;

    protected $casts = [
        'active_status' => 'boolean',
    ];

    // public function applicantData()
    // {
    //     return $this->hasMany(ApplicantData::class);
    // }

    public function jobVacancies()
    {
        return $this->hasMany(JobVacancy::class);
    }

    public function department()
    {
        return $this->belongsTo(DepartmentDivision::class);
    }

    public function getFullNameAttribute()
    {
        return trim("{$this->last_name}, {$this->first_name} {$this->middle_name}. {$this->suffix}");
    }
}
