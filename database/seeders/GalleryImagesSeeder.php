<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GalleryImagesSeeder extends Seeder
{
    public function run()
    {
        $images = [
            [
                'path' => '/images/gallery/administration.jpeg',
                'title' => 'Administration',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'path' => '/images/gallery/bibliothèque.png',
                'title' => 'Bibliothèque',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'path' => '/images/gallery/bienvenue.jpeg',
                'title' => 'Bienvenue',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'path' => '/images/gallery/remise_de_diplome.jpeg',
                'title' => 'Remise de diplôme',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'path' => '/images/gallery/salle_classe.jpeg',
                'title' => 'Salle de classe',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'path' => '/images/gallery/salle_informatique.jpeg',
                'title' => 'Salle informatique',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'path' => '/images/gallery/seminaire.jpeg',
                'title' => 'Séminaire',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'path' => '/images/gallery/université.jpeg',
                'title' => 'Université',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('gallery_images')->insert($images);
    }
}
