@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <div class="inscription-hero">
        <div class="inscription-hero-content">
            <h1>Inscription à l'UPMSC</h1>
            <p>Rejoignez notre établissement et construisez votre avenir professionnel</p>
        </div>
    </div>

    <hr class="red-divider">

    <!-- Section Informations -->
    <div class="admission-info">
        <div class="container">
            <div class="info-grid">
                <div class="info-card">
                    <h3>Conditions d'Admission</h3>
                    <ul>
                        <li>Baccalauréat ou équivalent pour les Licences</li>
                        <li>Licence ou équivalent pour les Masters</li>
                        <li>Dossier scolaire satisfaisant</li>
                        <li>Maîtrise du français</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>Documents Requis</h3>
                    <ul>
                        <li>Copie légalisée du diplôme</li>
                        <li>Relevés de notes des trois dernières années</li>
                        <li>Copie de la pièce d'identité</li>
                        <li>Photos d'identité récentes</li>
                        <li>Certificat de nationalité</li>
                    </ul>
                </div>

                <div class="info-card">
                    <h3>Processus d'Inscription</h3>
                    <ul>
                        <li>Soumission du dossier complet</li>
                        <li>Étude du dossier par le comité</li>
                        <li>Entretien éventuel</li>
                        <li>Réponse sous 15 jours</li>
                    </ul>
                </div>
            </div>

            <div class="important-note">
                <h4>Note Importante</h4>
                <p>Les inscriptions pour l'année académique 2024-2025 sont ouvertes du 1er juin au 30 septembre 2024. Les dossiers sont traités par ordre d'arrivée, dans la limite des places disponibles.</p>
            </div>
        </div>
    </div>

    <!-- Contenu existant -->
    @include('sections.inscription')
@endsection
