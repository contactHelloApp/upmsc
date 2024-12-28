<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PagesSeeder extends Seeder
{
    public function run()
    {
        $pages = [
            [
                'name' => 'home',
                'hero_title' => 'Bienvenue à l\'UPMSC',
                'hero_description' => 'Un établissement d\'excellence pour votre formation professionnelle',
                'hero_image' => 'assets/images/hero-home.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'inscription',
                'hero_title' => 'Inscription à l\'UPMSC',
                'hero_description' => 'Rejoignez notre établissement et construisez votre avenir professionnel',
                'hero_image' => '/images/heroes/hero_inscription.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'programmes',
                'hero_title' => 'Nos Programmes de Formation',
                'hero_description' => 'Découvrez nos formations d\'excellence pour construire votre avenir',
                'hero_image' => '/images/heroes/hero_programme.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'form',
                'hero_title' => 'Formulaire d\'inscription',
                'hero_description' => 'Remplissez le formulaire pour nous rejoindre',
                'hero_image' => '/images/heroes/hero_form.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'contact',
                'hero_title' => 'Contactez-nous',
                'hero_description' => 'Nous sommes à votre écoute',
                'hero_image' => '/images/heroes/hero__contact.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('pages')->insert($pages);
    }
}
