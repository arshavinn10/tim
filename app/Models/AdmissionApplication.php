<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdmissionApplication extends Model
{
    protected $fillable = [
        'admission_id',
        'major_id',
        'applicant_name',
        'nisn',
        'birth_place',
        'birth_date',
        'gender',
        'email',
        'phone',
        'address',
        'origin_school',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
        ];
    }

    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class);
    }

    public function major(): BelongsTo
    {
        return $this->belongsTo(Keahlian::class);
    }
}
