<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolProfile extends Model
{
    protected $fillable = [
        'school_name',
        'history',
        'vision',
        'mission',
        'principal_name',
        'address',
        'phone',
        'email',
        'logo_path',
    ];
}
