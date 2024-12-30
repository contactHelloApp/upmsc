<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\Inscription;

class InscriptionController extends Controller
{
    public function showForm()
    {
        $page = Page::where('name', 'form')->first();
        return view('inscription.form', compact('page'));
    }

    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'genre' => 'required|in:homme,femme',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'required|string|max:255',
            'nationalite' => 'required|string|max:255',
            'situation_matrimoniale' => 'required|string',
            'adresse' => 'required|string',
            'ville' => 'required|string|max:255',
            'pays' => 'required|string|max:255',
            'telephone' => 'required|string',
            'email' => 'required|email',
            'dernier_diplome' => 'required|string',
            'annee_obtention' => 'required|integer',
            'etablissement' => 'required|string',
            'pays_obtention' => 'required|string',
            'cycle' => 'required|in:licence,master',
            'filiere' => 'required|string',
            'niveau' => 'required|string',
            'date_inscription' => 'required|date',
            'activite_pro' => 'required|in:oui,non',
            'nom_entreprise' => 'required_if:activite_pro,oui',
            'poste' => 'required_if:activite_pro,oui',
            'interests' => 'array',
            'other_interests' => 'nullable|string',
            'acte_naissance' => 'required|file|mimes:pdf,jpg,jpeg,png',
            'diplome_bac' => 'required|file|mimes:pdf,jpg,jpeg,png',
            'photo' => 'required|file|mimes:jpg,jpeg',
            'releves_notes' => 'required|file|mimes:pdf,jpg,jpeg,png',
            'cv' => 'nullable|file|mimes:pdf,doc,docx',
            'lettre_motivation' => 'nullable|file|mimes:pdf,doc,docx',
            'captcha' => 'required|integer|in:5'
        ]);

        // Traitement des fichiers
        $paths = [];
        foreach(['acte_naissance', 'diplome_bac', 'photo', 'releves_notes', 'cv', 'lettre_motivation'] as $document) {
            if($request->hasFile($document)) {
                $paths[$document] = $request->file($document)->store('inscriptions/' . $request->nom, 'public');
            }
        }

        // Création de l'inscription
        $inscription = Inscription::create([
            // Informations personnelles
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'genre' => $request->genre,
            'date_naissance' => $request->date_naissance,
            'lieu_naissance' => $request->lieu_naissance,
            'nationalite' => $request->nationalite,
            'situation_matrimoniale' => $request->situation_matrimoniale,

            // Coordonnées
            'adresse' => $request->adresse,
            'ville' => $request->ville,
            'pays' => $request->pays,
            'telephone' => $request->telephone,
            'email' => $request->email,

            // Études antérieures
            'dernier_diplome' => $request->dernier_diplome,
            'annee_obtention' => $request->annee_obtention,
            'etablissement' => $request->etablissement,
            'pays_obtention' => $request->pays_obtention,

            // Formation souhaitée
            'cycle' => $request->cycle,
            'filiere' => $request->filiere,
            'niveau' => $request->niveau,
            'date_inscription' => $request->date_inscription,

            // Situation professionnelle
            'activite_pro' => $request->activite_pro,
            'nom_entreprise' => $request->nom_entreprise,
            'poste' => $request->poste,

            // Centres d'intérêt
            'interests' => $request->interests,
            'other_interests' => $request->other_interests,

            // Chemins des documents
            ...$paths
        ]);

        return redirect()->route('inscription.success')
            ->with('success', 'Votre inscription a été enregistrée avec succès.');
    }

    public function success()
    {
        return view('inscription.success');
    }
}
