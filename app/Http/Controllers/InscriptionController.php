<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InscriptionController extends Controller
{
    public function create()
    {
        return view('inscription.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'genre' => 'required|in:homme,femme',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'required|string|max:255',
            'nationalite' => 'required|string|max:255',
            'situation_matrimoniale' => 'required',
            'adresse' => 'required|string|max:255',
            'ville' => 'required|string|max:255',
            'pays' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'dernier_diplome' => 'required|string|max:255',
            'annee_obtention' => 'required|integer',
            'etablissement' => 'required|string|max:255',
            'pays_obtention' => 'required|string|max:255',
            'cycle' => 'required',
            'filiere' => 'required',
            'niveau' => 'required',
            'activite_pro' => 'required|in:oui,non',
            'nom_entreprise' => 'required_if:activite_pro,oui',
            'poste' => 'required_if:activite_pro,oui',
            'acte_naissance' => 'required|file|max:4096',
            'diplome_bac' => 'required|file|max:4096',
            'photo' => 'required|file|image|max:4096',
            'releves_notes' => 'required|file|max:4096',
            'cv' => 'nullable|file|max:4096|mimes:pdf,doc,docx',
            'lettre_motivation' => 'nullable|file|max:4096|mimes:pdf,doc,docx',
            'date_inscription' => 'required|date',
            'interests' => 'nullable|array',
            'interests.*' => 'string|in:sport,lecture,voyage,culture,humanitaire,langues',
            'other_interests' => 'nullable|string|max:255',
            'captcha' => 'required|in:5',
        ]);

        // Vérification du captcha
        if ($request->captcha != 5) {
            return back()->withErrors(['captcha' => 'La réponse est incorrecte'])
                        ->withInput();
        }

        // Logique pour sauvegarder les fichiers
        $paths = [];
        foreach(['acte_naissance', 'diplome_bac', 'photo', 'releves_notes', 'cv', 'lettre_motivation'] as $document) {
            if($request->hasFile($document)) {
                $paths[$document] = $request->file($document)->store('documents');
            }
        }

        // Logique pour sauvegarder les données dans la base de données
        // À implémenter selon votre structure de base de données

        return redirect()->route('inscription.success')
            ->with('success', 'Votre candidature a été soumise avec succès ! Nous vous contacterons prochainement.');
    }
}
