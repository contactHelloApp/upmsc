<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscription extends Model
{
    protected $fillable = [
        'nom',
        'prenom',
        'genre',
        'date_naissance',
        'lieu_naissance',
        'nationalite',
        'situation_matrimoniale',
        'adresse',
        'ville',
        'pays',
        'telephone',
        'email',
        'dernier_diplome',
        'annee_obtention',
        'etablissement',
        'pays_obtention',
        'cycle',
        'filiere',
        'niveau',
        'date_inscription',
        'activite_pro',
        'nom_entreprise',
        'poste',
        'interests',
        'other_interests',
        'acte_naissance',
        'diplome_bac',
        'photo',
        'releves_notes',
        'cv',
        'lettre_motivation',
        'statut',
        'commentaire_admin'
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'date_inscription' => 'date',
        'interests' => 'array'
    ];
}
