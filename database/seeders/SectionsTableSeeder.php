<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Section;

class SectionsTableSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            [
                'name' => 'hero',
                'page' => 'home',
                'title' => 'Titre par défaut',
                'subtitle' => 'Sous-titre par défaut',
                'content' => json_encode([
                    'title' => 'Titre par défaut',
                    'subtitle' => 'Sous-titre par défaut',
                    'image' => null
                ])
            ],
            [
                'name' => 'gallery',
                'page' => 'home',
                'title' => 'Galerie',
                'content' => json_encode([
                    'title' => 'Galerie',
                    'images' => []
                ])
            ],
            [
                'name' => 'programmes',
                'page' => 'programmes',
                'title' => 'Nos Programmes',
                'description' => 'Description des programmes',
                'content' => json_encode([
                    'title' => 'Nos Programmes',
                    'description' => 'Description des programmes',
                    'programmes' => []
                ])
            ],
            [
                'name' => 'formations',
                'page' => 'programmes',
                'title' => 'Nos Formations',
                'description' => 'Liste des formations disponibles',
                'content' => json_encode([
                    'title' => 'Nos Formations',
                    'description' => 'Liste des formations disponibles',
                    'formations' => []
                ])
            ],
            [
                'name' => 'inscription',
                'page' => 'inscription',
                'title' => 'Inscription',
                'description' => 'Information d\'inscription',
                'content' => json_encode([
                    'title' => 'Inscription',
                    'description' => 'Information d\'inscription',
                    'documents' => []
                ])
            ],
        ];

        foreach ($sections as $section) {
            Section::create($section);
        }
    }
}
