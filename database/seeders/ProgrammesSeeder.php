<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProgrammesSeeder extends Seeder
{
    public function run()
    {
        $programmes = [
            [
                'name' => 'Gestion',
                'description' => 'Formation en gestion d\'entreprise couvrant les aspects fondamentaux du management, de la comptabilité et du marketing.',
                'type' => 'licence',
                'image' => '/images/programs/gestion.jpeg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Droit',
                'description' => 'Programme complet en droit couvrant les aspects civils, pénaux et administratifs du système juridique.',
                'type' => 'licence',
                'image' => '/images/programs/droit.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ingénierie',
                'description' => 'Formation polyvalente en ingénierie combinant théorie et pratique pour former les ingénieurs de demain.',
                'type' => 'licence',
                'image' => '/images/programs/ingenierie.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Droits des Affaires et Fiscalité',
                'description' => 'Spécialisation approfondie en droit des affaires et fiscalité pour les professionnels du secteur juridique.',
                'type' => 'master',
                'image' => '/images/programs/droit_affaires.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Audit et Contrôle de Gestion',
                'description' => 'Formation avancée en audit et contrôle de gestion pour les futurs experts en finance d\'entreprise.',
                'type' => 'master',
                'image' => '/images/programs/audit_controle_gestion.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('formations')->insert($programmes);
    }

    public function down()
    {
        DB::table('formations')->whereIn('name', [
            'Gestion',
            'Droit',
            'Ingénierie',
            'Droits des Affaires et Fiscalité',
            'Audit et Contrôle de Gestion',
        ])->delete();
    }
}
