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
                'type' => 'licence',
                'image' => '/images/programs/gestion.jpeg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Droit',
                'type' => 'licence',
                'image' => '/images/programs/droit.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ingénierie',
                'type' => 'licence',
                'image' => '/images/programs/ingenierie.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Droits des Affaires et Fiscalité',
                'type' => 'master',
                'image' => '/images/programs/droit_affaires.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Audit et Contrôle de Gestion',
                'type' => 'master',
                'image' => '/images/programs/audit_controle_gestion.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('formations')->insert($programmes);
    }
}
