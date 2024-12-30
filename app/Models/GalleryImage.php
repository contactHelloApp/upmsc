<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryImage extends Model
{
    protected $table = 'galery_images';

    protected $fillable = [
        'path',
        'title'
    ];
}
