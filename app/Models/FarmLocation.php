<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FarmLocation extends Model
{
    use HasFactory;
    protected $fillable = [
        'farm_location',
        'abbreviation',
        'active_status',
        'deleted_status'
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'farm_location_id');
    }

    public function access()
    {
        return $this->hasMany(Access::class);
    }
}
