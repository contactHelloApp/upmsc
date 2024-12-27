<?php

namespace Database\Migrations;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Sauvegarder les données existantes
        $sections = DB::table('sections')->get();
        $oldData = [];
        foreach ($sections as $section) {
            $oldData[$section->name] = json_decode($section->content, true);
        }

        // Supprimer la table existante
        Schema::dropIfExists('sections');

        // Recréer la table avec la nouvelle structure
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('page');
            $table->string('title')->nullable();
            $table->text('subtitle')->nullable();
            $table->text('description')->nullable();
            $table->json('content')->nullable(); // Garder ce champ pour la rétrocompatibilité
            $table->timestamps();
        });

        // Réinsérer les données avec la nouvelle structure
        foreach ($oldData as $name => $content) {
            $page = 'home'; // Par défaut
            if (in_array($name, ['programmes', 'formations'])) {
                $page = 'programmes';
            } elseif ($name === 'inscription') {
                $page = 'inscription';
            }

            DB::table('sections')->insert([
                'name' => $name,
                'page' => $page,
                'title' => $content['title'] ?? null,
                'subtitle' => $content['subtitle'] ?? null,
                'description' => $content['description'] ?? null,
                'content' => json_encode($content),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('sections', function (Blueprint $table) {
            $table->dropColumn(['page', 'title', 'subtitle', 'description']);
        });
    }
};
