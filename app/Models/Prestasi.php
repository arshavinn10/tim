<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prestasi extends Model
{
    protected $table = 'prestasi';

    protected $fillable = [
        'created_by',
        'title',
        'description',
        'achievement_date',
        'image_path',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'achievement_date' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
