<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class GalleryItem extends Model
{
    protected $table = 'galleries';

    protected $fillable = [
        'title',
        'description',
        'image',
    ];
}
