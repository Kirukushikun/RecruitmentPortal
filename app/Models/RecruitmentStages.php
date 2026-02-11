<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecruitmentStages extends Model
{
    use HasFactory;

    protected $casts = [
        'active_status' => 'boolean',
    ];

    public function candidates()
    {
        return $this->hasMany(Candidates::class);
    }
}
