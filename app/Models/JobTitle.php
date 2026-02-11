<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobTitle extends Model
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
}
