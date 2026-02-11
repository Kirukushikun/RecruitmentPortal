<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Foundation\Auth\User as Authenticatable;


class Applicants extends Authenticatable
{
    use HasFactory;

    protected $table = 'applicants';

    // fillable
    protected $fillable = [
        'first_name',
        'last_name',
        'middle_name',
        'suffix',
        'email',
        'phone_number',
        'date_of_birth',
        'sex',
        'marital_status',
        'citizenship',
        'educational_attainment',
        'programme',
        'school',
        'region',
        'province',
        'city',
        'barangay',
        'street_address',
        'zip_code',
        'employment_status',
        'password',
        'active_status',
        'deleted_status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function getFullNameAttribute()
    {
        return ucwords($this->first_name . ' ' . $this->last_name);
    }

    // Get Initials
    public function getInitialsAttribute()
    {
        return strtoupper(substr($this->first_name, 0, 1) . substr($this->last_name, 0, 1));
    }

}
