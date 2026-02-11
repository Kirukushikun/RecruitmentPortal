<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavedJob extends Model
{
    use HasFactory;

    protected $table = 'save_jobs';

    protected $fillable = [
        'applicant_id',
        'job_vacancy_id',
        'active_status',
        'deleted_status',
    ];

    public function jobVacancy()
    {
        return $this->belongsTo(JobVacancy::class);
    }

    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }

    public function scopeActive($query)
    {
        return $query->where('active_status', true);
    }
}
