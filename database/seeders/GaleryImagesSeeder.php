<?php

namespace Database\Seeders;

use App\Models\GaleryImage;
use Illuminate\Database\Seeder;

class GaleryImagesSeeder extends Seeder
{
    public function run()
    {
        $images = [
            [
                'title' => 'Formation professionnelle',
                'url' => 'images/gallery/gallery1.jpg'
            ],
            [
                'title' => 'Cours pratique',
                'url' => 'images/gallery/gallery2.jpg'
            ],
            [
                'title' => 'Atelier technique',
                'url' => 'images/gallery/gallery3.jpg'
            ],
            [
                'title' => 'Séance de formation',
                'url' => 'images/gallery/gallery4.jpg'
            ],
            [
                'title' => 'Travaux pratiques',
                'url' => 'images/gallery/gallery5.jpg'
            ],
            [
                'title' => 'Session de groupe',
                'url' => 'images/gallery/gallery6.jpg'
            ]
        ];

        foreach ($images as $image) {
            GaleryImage::create($image);
        }
    }
}
