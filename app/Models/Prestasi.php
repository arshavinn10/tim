<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Prestasi extends Model
{
    protected $table = 'achievements';

    protected $fillable = [
        'title',
        'description',
        'achievement_date',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'achievement_date' => 'date',
        ];
    }
}
