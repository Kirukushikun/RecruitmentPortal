<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicantData extends Model
{
    use HasFactory;

    public $fillable = [
        'job_vacancy_id',
        'remarks',
        'active_status',
        'deleted_status',
        'encoded_by_id'
    ];

    public function jobVacancy()
    {
        return $this->belongsTo(JobVacancy::class, 'job_vacancy_id');
    }

    public function candidates()
    {
        return $this->hasMany(Candidates::class, 'applicant_data_id');
    }

    public function encodedBy()
    {
        return $this->belongsTo(User::class, 'encoded_by_id');
    }
}
