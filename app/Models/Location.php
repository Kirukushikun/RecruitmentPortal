<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'location',
        'abbreviation',
        'active_status',
        'deleted_status'
    ];

    public function jobVacancies()
    {
        return $this->hasMany(JobVacancy::class, 'department_id');
    }
}
