<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'name',
        'hero_title',
        'hero_description',
        'hero_image',
        'hero_image_2',
        'hero_image_3'
    ];
}
