<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Keahlian extends Model
{
    protected $table = 'majors';

    protected $fillable = [
        'name',
        'description',
        'image',
        'slug',
        'is_active',
    ];
}
