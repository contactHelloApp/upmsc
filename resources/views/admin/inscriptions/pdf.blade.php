<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dossier d'inscription - {{ $inscription->nom }} {{ $inscription->prenom }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 20px;
        }

        .header h1 {
            color: #2c3e50;
            font-size: 28px;
            margin: 0;
        }

        .header p {
            color: #7f8c8d;
            margin: 5px 0 0;
        }

        .section {
            margin-bottom: 30px;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
        }

        .section-title {
            color: #2c3e50;
            font-size: 20px;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #3498db;
        }

        .info-grid {
            width: 100%;
            border-collapse: collapse;
        }

        .info-row {
            border-bottom: 1px solid #eee;
        }

        .info-label {
            font-weight: bold;
            padding: 8px;
            width: 200px;
            color: #34495e;
        }

        .info-value {
            padding: 8px;
            color: #2c3e50;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 3px;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 12px;
        }

        .status-en_attente { background: #ffeeba; color: #856404; }
        .status-acceptee { background: #d4edda; color: #155724; }
        .status-refusee { background: #f8d7da; color: #721c24; }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #7f8c8d;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Dossier d'inscription</h1>
        <p>Référence : INS-{{ str_pad($inscription->id, 5, '0', STR_PAD_LEFT) }}</p>
        <p>Date de soumission : {{ $inscription->created_at->format('d/m/Y à H:i') }}</p>
    </div>

    <div class="section">
        <div class="section-title">Informations personnelles</div>
        <table class="info-grid">
            <tr class="info-row">
                <td class="info-label">Nom</td>
                <td class="info-value">{{ $inscription->nom }}</td>
            </tr>
            <tr class="info-row">
                <td class="info-label">Prénom</td>
                <td class="info-value">{{ $inscription->prenom }}</td>
            </tr>
            <tr class="info-row">
                <td class="info-label">Genre</td>
                <td class="info-value">{{ ucfirst($inscription->genre) }}</td>
            </tr>
            <tr class="info-row">
                <td class="info-label">Date de naissance</td>
                <td class="info-value">{{ $inscription->date_naissance->format('d/m/Y') }}</td>
            </tr>
            <tr class="info-row">
                <td class="info-label">Lieu de naissance</td>
                <td class="info-value">{{ $inscription->lieu_naissance }}</td>
            </tr>
            <tr class="info-row">
                <td class="info-label">Nationalité</td>
                <td class="info-value">{{ $inscription->nationalite }}</td>
            </tr>
            <tr class="info-row">
                <td class="info-label">Situation matrimoniale</td>
                <td class="info-value">{{ ucfirst($inscription->situation_matrimoniale) }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Coordonnées</div>
        <table class="info-grid">
            <tr class="info-row">
                <td class="info-label">Adresse</td>
                <td class="info-value">{{ $inscription->adresse }}</td>
            </tr>
            <tr class="info-row">
                <td class="info-label">Ville</td>
                <td class="info-value">{{ $inscription->ville }}</td>
            </tr>
            <tr class="info-row">
                <td class="info-label">Pays</td>
                <td class="info-value">{{ $inscription->pays }}</td>
            </tr>
            <tr class="info-row">
                <td class="info-label">Téléphone</td>
                <td class="info-value">{{ $inscription->telephone }}</td>
            </tr>
            <tr class="info-row">
                <td class="info-label">Email</td>
                <td class="info-value">{{ $inscription->email }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Formation demandée</div>
        <table class="info-grid">
            <tr class="info-row">
                <td class="info-label">Cycle</td>
                <td class="info-value">{{ ucfirst($inscription->cycle) }}</td>
            </tr>
            <tr class="info-row">
                <td class="info-label">Filière</td>
                <td class="info-value">{{ $inscription->filiere }}</td>
            </tr>
            <tr class="info-row">
                <td class="info-label">Niveau</td>
                <td class="info-value">{{ $inscription->niveau }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Parcours académique</div>
        <table class="info-grid">
            <tr class="info-row">
                <td class="info-label">Dernier diplôme</td>
                <td class="info-value">{{ $inscription->dernier_diplome }}</td>
            </tr>
            <tr class="info-row">
                <td class="info-label">Année d'obtention</td>
                <td class="info-value">{{ $inscription->annee_obtention }}</td>
            </tr>
            <tr class="info-row">
                <td class="info-label">Établissement</td>
                <td class="info-value">{{ $inscription->etablissement }}</td>
            </tr>
            <tr class="info-row">
                <td class="info-label">Pays d'obtention</td>
                <td class="info-value">{{ $inscription->pays_obtention }}</td>
            </tr>
        </table>
    </div>

    @if($inscription->activite_pro === 'oui')
    <div class="section">
        <div class="section-title">Situation professionnelle</div>
        <table class="info-grid">
            <tr class="info-row">
                <td class="info-label">Entreprise</td>
                <td class="info-value">{{ $inscription->nom_entreprise }}</td>
            </tr>
            <tr class="info-row">
                <td class="info-label">Poste occupé</td>
                <td class="info-value">{{ $inscription->poste }}</td>
            </tr>
        </table>
    </div>
    @endif

    @if($inscription->interests)
    <div class="section">
        <div class="section-title">Centres d'intérêt</div>
        <table class="info-grid">
            <tr class="info-row">
                <td class="info-label">Intérêts</td>
                <td class="info-value">{{ implode(', ', $inscription->interests) }}</td>
            </tr>
            @if($inscription->other_interests)
            <tr class="info-row">
                <td class="info-label">Autres intérêts</td>
                <td class="info-value">{{ $inscription->other_interests }}</td>
            </tr>
            @endif
        </table>
    </div>
    @endif

    <div class="section">
        <div class="section-title">Statut de la candidature</div>
        <table class="info-grid">
            <tr class="info-row">
                <td class="info-label">État actuel</td>
                <td class="info-value">
                    <span class="status status-{{ $inscription->statut }}">
                        {{ ucfirst($inscription->statut) }}
                    </span>
                </td>
            </tr>
            @if($inscription->commentaire_admin)
            <tr class="info-row">
                <td class="info-label">Commentaire</td>
                <td class="info-value">{{ $inscription->commentaire_admin }}</td>
            </tr>
            @endif
        </table>
    </div>

    <div class="footer">
        <p>Document généré le {{ now()->format('d/m/Y à H:i') }}</p>
        <p>UPMSC - Université Privée Maroco-Sénégalaise de Casablanca</p>
    </div>
</body>
</html>
