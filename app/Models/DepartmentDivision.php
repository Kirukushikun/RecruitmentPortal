<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DepartmentDivision extends Model
{
    use HasFactory;
    protected $fillable = [
        'department_division',
        'abbreviation',
        'active_status',
        'deleted_status'
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'department_division_id');
    }

    public function access()
    {
        return $this->hasMany(Access::class);
    }

    protected $casts = [
        'active_status' => 'boolean',
    ];

    // public function applicantData()
    // {
    //     return $this->hasMany(ApplicantData::class, 'department_id');
    // }

    public function jobVacancies()
    {
        return $this->hasMany(JobVacancy::class, 'department_id');
    }
}
