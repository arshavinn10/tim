<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Admission extends Model
{
    protected $fillable = [
        'created_by',
        'academic_year',
        'title',
        'description',
        'requirements',
        'registration_start_date',
        'registration_end_date',
        'registration_url',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'registration_start_date' => 'date',
            'registration_end_date' => 'date',
        ];
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
