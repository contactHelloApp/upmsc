<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PagesSeeder extends Seeder
{
    public function run()
    {
        // Page Accueil
        Page::create([
            'name' => 'home',
            'hero_title' => 'Bienvenue à l\'UPMSC',
            'hero_description' => 'Un établissement d\'excellence pour votre formation professionnelle',
            'hero_image' => 'assets/images/hero-home.jpg'
        ]);

        // Page Programmes
        Page::create([
            'name' => 'programmes',
            'hero_title' => 'Nos Programmes de Formation',
            'hero_description' => 'Découvrez nos formations d\'excellence pour construire votre avenir',
            'hero_image' => 'assets/images/hero-programmes.jpg'
        ]);

        // Page Inscription
        Page::create([
            'name' => 'inscription',
            'hero_title' => 'Inscription à l\'UPMSC',
            'hero_description' => 'Rejoignez notre établissement et construisez votre avenir professionnel',
            'hero_image' => 'assets/images/hero-inscription.jpg'
        ]);
    }
}
