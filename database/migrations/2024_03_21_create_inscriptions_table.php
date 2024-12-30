<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('inscriptions', function (Blueprint $table) {
            $table->id();
            // Informations personnelles
            $table->string('nom');
            $table->string('prenom');
            $table->enum('genre', ['homme', 'femme']);
            $table->date('date_naissance');
            $table->string('lieu_naissance');
            $table->string('nationalite');
            $table->string('situation_matrimoniale');

            // Coordonnées
            $table->text('adresse');
            $table->string('ville');
            $table->string('pays');
            $table->string('telephone');
            $table->string('email');

            // Études antérieures
            $table->string('dernier_diplome');
            $table->integer('annee_obtention');
            $table->string('etablissement');
            $table->string('pays_obtention');

            // Formation souhaitée
            $table->enum('cycle', ['licence', 'master']);
            $table->string('filiere');
            $table->string('niveau');
            $table->date('date_inscription');

            // Situation professionnelle
            $table->enum('activite_pro', ['oui', 'non']);
            $table->string('nom_entreprise')->nullable();
            $table->string('poste')->nullable();

            // Centres d'intérêt
            $table->json('interests')->nullable();
            $table->string('other_interests')->nullable();

            // Documents
            $table->string('acte_naissance');
            $table->string('diplome_bac');
            $table->string('photo');
            $table->string('releves_notes');
            $table->string('cv')->nullable();
            $table->string('lettre_motivation')->nullable();

            // Statut de l'inscription
            $table->enum('statut', ['en_attente', 'acceptee', 'refusee'])->default('en_attente');
            $table->text('commentaire_admin')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('inscriptions');
    }
};
