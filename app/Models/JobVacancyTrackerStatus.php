<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobVacancyTrackerStatus extends Model
{
    use HasFactory;

    protected $casts = [
        'active_status' => 'boolean',
    ];

    public function jobVacancies()
    {
        return $this->hasMany(JobVacancy::class, 'tracker_status_id');
    }
}
