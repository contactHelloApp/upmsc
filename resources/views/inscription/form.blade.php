@extends('layouts.app')

@section('content')
<!-- Ajouter la section hero avant le formulaire -->
<section class="hero-section">
    <div class="hero-content">
        <h1>Dernière ligne droite vers votre avenir</h1>
        <p>Remplissez ce formulaire avec attention pour finaliser votre inscription et rejoindre notre établissement.</p>
        <div class="hero-decoration">
            <span class="line"></span>
            <i class="fas fa-pencil-alt"></i>
            <span class="line"></span>
        </div>
    </div>
</section>

<div class="inscription-form-container">
    <div class="form-progress">
        <div class="form-progress-bar"></div>
    </div>

    <div class="form-header">
        <div class="header-icon">
            <i class="fas fa-user-graduate"></i>
        </div>
        <h1>Formulaire d'inscription</h1>
        <p>Les champs marqués d'un astérisque (*) sont obligatoires</p>
        <div class="steps-indicator">
            <div class="step active">
                <i class="fas fa-user"></i>
                <span>Informations</span>
            </div>
            <div class="step">
                <i class="fas fa-graduation-cap"></i>
                <span>Formation</span>
            </div>
            <div class="step">
                <i class="fas fa-file-upload"></i>
                <span>Documents</span>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('inscription.store') }}" enctype="multipart/form-data" class="inscription-form">
        @csrf

        <div class="form-sections">
            <!-- Informations personnelles -->
            <div class="form-section">
                <h2><i class="fas fa-user-circle"></i> Informations personnelles</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nom *</label>
                        <input type="text" name="nom" required>
                    </div>

                    <div class="form-group">
                        <label>Prénom *</label>
                        <input type="text" name="prenom" required>
                    </div>

                    <div class="form-group">
                        <label>Genre *</label>
                        <select name="genre" required>
                            <option value="">Sélectionner</option>
                            <option value="homme">Homme</option>
                            <option value="femme">Femme</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Date de naissance *</label>
                        <input type="date" name="date_naissance" required>
                    </div>

                    <div class="form-group">
                        <label>Lieu de naissance *</label>
                        <input type="text" name="lieu_naissance" required>
                    </div>

                    <div class="form-group">
                        <label>Nationalité *</label>
                        <input type="text" name="nationalite" required>
                    </div>

                    <div class="form-group">
                        <label>Situation matrimoniale *</label>
                        <select name="situation_matrimoniale" required>
                            <option value="">Sélectionner</option>
                            <option value="celibataire">Célibataire</option>
                            <option value="marie">Marié(e)</option>
                            <option value="divorce">Divorcé(e)</option>
                            <option value="veuf">Veuf(ve)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Coordonnées -->
            <div class="form-section">
                <h2><i class="fas fa-map-marker-alt"></i> Coordonnées</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Adresse *</label>
                        <input type="text" name="adresse" required>
                    </div>

                    <div class="form-group">
                        <label>Ville *</label>
                        <input type="text" name="ville" required>
                    </div>

                    <div class="form-group">
                        <label>Pays de résidence *</label>
                        <input type="text" name="pays" required>
                    </div>

                    <div class="form-group">
                        <label>Téléphone *</label>
                        <input type="tel" name="telephone" required>
                    </div>

                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" required>
                    </div>
                </div>
            </div>

            <!-- Études antérieures -->
            <div class="form-section">
                <h2><i class="fas fa-history"></i> Études antérieures</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Dernier diplôme obtenu *</label>
                        <input type="text" name="dernier_diplome" required>
                    </div>

                    <div class="form-group">
                        <label>Année d'obtention *</label>
                        <select name="annee_obtention" required>
                            <option value="">Sélectionner</option>
                            @for($i = date('Y'); $i >= date('Y')-50; $i--)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Établissement *</label>
                        <input type="text" name="etablissement" required>
                    </div>

                    <div class="form-group">
                        <label>Pays d'obtention *</label>
                        <input type="text" name="pays_obtention" required>
                    </div>
                </div>
            </div>

            <!-- Formation souhaitée -->
            <div class="form-section">
                <h2><i class="fas fa-graduation-cap"></i> Formation souhaitée</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Cycle universitaire *</label>
                        <select name="cycle" required>
                            <option value="">Sélectionner</option>
                            <option value="licence">Licence</option>
                            <option value="master">Master</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Filière *</label>
                        <select name="filiere" required>
                            <option value="">Sélectionner</option>
                            <option value="communication">Communication</option>
                            <option value="droit">Droit</option>
                            <option value="gestion">Gestion</option>
                            <option value="informatique">Informatique</option>
                            <option value="marketing">Marketing</option>
                            <option value="ressources_humaines">Ressources Humaines</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Niveau *</label>
                        <select name="niveau" required>
                            <option value="">Sélectionner</option>
                            <option value="L1">L1</option>
                            <option value="L2">L2</option>
                            <option value="L3">L3</option>
                            <option value="M1">M1</option>
                            <option value="M2">M2</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Date d'inscription *</label>
                        <input type="date" name="date_inscription" required>
                    </div>
                </div>
            </div>

            <!-- Situation professionnelle -->
            <div class="form-section">
                <h2><i class="fas fa-briefcase"></i> Situation professionnelle</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Exercez-vous une activité professionnelle ? *</label>
                        <select name="activite_pro" required>
                            <option value="">Sélectionner</option>
                            <option value="oui">Oui</option>
                            <option value="non">Non</option>
                        </select>
                    </div>

                    <div class="form-group pro-details" style="display: none;">
                        <label>Nom de l'entreprise</label>
                        <input type="text" name="nom_entreprise">
                    </div>

                    <div class="form-group pro-details" style="display: none;">
                        <label>Poste occupé</label>
                        <input type="text" name="poste">
                    </div>
                </div>
            </div>

            <!-- Centres d'intérêt -->
            <div class="form-section">
                <h2><i class="fas fa-heart"></i> Centres d'intérêt</h2>
                <div class="interests-grid">
                    <label class="checkbox-container">
                        <input type="checkbox" name="interests[]" value="sport">
                        <span class="checkmark"></span>
                        Sport
                    </label>
                    <label class="checkbox-container">
                        <input type="checkbox" name="interests[]" value="lecture">
                        <span class="checkmark"></span>
                        Lecture
                    </label>
                    <label class="checkbox-container">
                        <input type="checkbox" name="interests[]" value="voyage">
                        <span class="checkmark"></span>
                        Voyage
                    </label>
                    <label class="checkbox-container">
                        <input type="checkbox" name="interests[]" value="culture">
                        <span class="checkmark"></span>
                        Culture
                    </label>
                    <label class="checkbox-container">
                        <input type="checkbox" name="interests[]" value="humanitaire">
                        <span class="checkmark"></span>
                        Humanitaire
                    </label>
                    <label class="checkbox-container">
                        <input type="checkbox" name="interests[]" value="langues">
                        <span class="checkmark"></span>
                        Langues
                    </label>
                    <div class="form-group">
                        <label>Autre (merci de préciser)</label>
                        <input type="text" name="other_interests">
                    </div>
                </div>
            </div>

            <!-- Documents requis -->
            <div class="form-section">
                <h2><i class="fas fa-file-upload"></i> Documents requis</h2>
                <div class="documents-grid">
                    <div class="form-group">
                        <label>Extrait d'acte de naissance *</label>
                        <input type="file" name="acte_naissance" required accept=".pdf,.jpg,.jpeg,.png">
                    </div>

                    <div class="form-group">
                        <label>Diplôme BAC ou équivalent *</label>
                        <input type="file" name="diplome_bac" required accept=".pdf,.jpg,.jpeg,.png">
                    </div>

                    <div class="form-group">
                        <label>Photo d'identité (JPEG) *</label>
                        <input type="file" name="photo" required accept=".jpg,.jpeg">
                    </div>

                    <div class="form-group">
                        <label>Relevés de notes *</label>
                        <input type="file" name="releves_notes" required accept=".pdf,.jpg,.jpeg,.png">
                    </div>

                    <div class="form-group">
                        <label>CV</label>
                        <input type="file" name="cv" accept=".pdf,.doc,.docx">
                    </div>

                    <div class="form-group">
                        <label>Lettre de motivation</label>
                        <input type="file" name="lettre_motivation" accept=".pdf,.doc,.docx">
                    </div>
                </div>
            </div>

            <!-- Sécurité -->
            <div class="form-section">
                <h2><i class="fas fa-shield-alt"></i> Sécurité</h2>
                <div class="form-group">
                    <label>4 + 1 = ? *</label>
                    <input type="number" name="captcha" required>
                </div>
            </div>
        </div>

        <div class="form-footer">
            <button type="submit" class="submit-btn">
                <i class="fas fa-paper-plane"></i>
                Soumettre ma candidature
            </button>
        </div>
    </form>
</div>

<style>
.inscription-form-container {
    max-width: 1000px;
    margin: 3rem auto;
    padding: 3rem;
    background: #fff url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%239C92AC' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    position: relative;
    border: 1px solid #e9ecef;
}

.inscription-form-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 50px;
    right: 50px;
    height: 4px;
    background: linear-gradient(90deg, #1a237e, #0d47a1);
    border-radius: 0 0 4px 4px;
}

.form-header {
    text-align: center;
    margin-bottom: 3rem;
    padding-bottom: 2rem;
    border-bottom: 2px solid #f8f9fa;
    position: relative;
}

.form-header::after {
    content: '';
    position: absolute;
    bottom: -1px;
    left: 25%;
    right: 25%;
    height: 2px;
    background: linear-gradient(90deg, transparent, #1a237e, transparent);
}

.form-sections {
    display: grid;
    grid-template-columns: 1fr;
    gap: 2rem;
    position: relative;
}

.form-section {
    background: #ffffff;
    padding: 2.5rem;
    border-radius: 12px;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.form-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: linear-gradient(180deg, #1a237e, #0d47a1);
    border-radius: 4px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.form-group {
    position: relative;
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    font-size: 0.95rem;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 0.8rem;
    transition: all 0.3s ease;
}

.form-group input[type="text"],
.form-group input[type="email"],
.form-group input[type="tel"],
.form-group input[type="date"],
.form-group input[type="number"],
.form-group select {
    width: 100%;
    padding: 1rem;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    background: #fff;
    color: #2c3e50;
    font-size: 1rem;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.02);
}

.form-group input:focus,
.form-group select:focus {
    border-color: #1a237e;
    box-shadow: 0 0 0 3px rgba(26, 35, 126, 0.1);
    outline: none;
}

.form-group input[type="file"] {
    padding: 1rem;
    background: #f8f9fa;
    border: 2px dashed #e9ecef;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    width: 100%;
}

.form-group input[type="file"]:hover {
    border-color: #1a237e;
    background: #e8eaf6;
}

.interests-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1rem;
    margin-top: 1rem;
}

.checkbox-container {
    display: flex;
    align-items: center;
    padding: 1rem;
    border-radius: 8px;
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    margin-bottom: 0.5rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.checkbox-container:hover {
    background: #e8eaf6;
    border-color: #1a237e;
}

.form-footer {
    text-align: center;
    margin-top: 3rem;
    padding-top: 2rem;
    border-top: 2px solid #f8f9fa;
}

.submit-btn {
    background: linear-gradient(135deg, #1a237e, #0d47a1);
    color: #fff;
    padding: 1.2rem 4rem;
    border: none;
    border-radius: 50px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(26, 35, 126, 0.3);
    position: relative;
    overflow: hidden;
}

.submit-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transform: translateX(-100%);
}

.submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(26, 35, 126, 0.4);
}

.submit-btn:hover::before {
    animation: shine 1.5s infinite;
}

@keyframes shine {
    100% {
        transform: translateX(100%);
    }
}

@media (max-width: 768px) {
    .inscription-form-container {
        margin: 1rem;
        padding: 1.5rem;
    }

    .form-grid,
    .documents-grid,
    .interests-grid {
        grid-template-columns: 1fr;
    }

    .form-section {
        padding: 1.5rem;
    }

    .submit-btn {
        width: 100%;
        padding: 1rem;
    }
}

.form-progress {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: #f1f1f1;
    z-index: 1000;
}

.form-progress-bar {
    height: 100%;
    background: linear-gradient(90deg, #1a237e, #0d47a1);
    width: 0;
    transition: width 0.3s ease;
}

/* Style pour l'icône d'en-tête */
.header-icon {
    font-size: 3rem;
    color: #e74c3c;
    margin-bottom: 1rem;
    animation: float 3s ease-in-out infinite;
}

@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
    100% { transform: translateY(0px); }
}

/* Indicateur d'étapes */
.steps-indicator {
    display: flex;
    justify-content: center;
    margin-top: 2rem;
    gap: 3rem;
}

.step {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    color: #95a5a6;
}

.step.active {
    color: #e74c3c;
}

.step i {
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 50%;
    width: 3.5rem;
    height: 3.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    border: 2px solid #e9ecef;
}

.step.active i {
    background: #e74c3c;
    color: white;
    border-color: #e74c3c;
    box-shadow: 0 0 0 5px rgba(231, 76, 60, 0.2);
}

.step:not(.active) i {
    background: #1a237e;
    color: white;
    border-color: #1a237e;
    box-shadow: 0 0 0 5px rgba(26, 35, 126, 0.2);
}

.step span {
    font-size: 0.9rem;
    font-weight: 600;
}

.step:not(:last-child)::after {
    content: '';
    position: absolute;
    top: 1.75rem;
    right: -2rem;
    width: 1rem;
    height: 2px;
    background: #e9ecef;
}

/* Style pour les icônes des titres de section */
.form-section h2 i {
    margin-right: 0.75rem;
    color: #e74c3c;
    font-size: 1.4rem;
    vertical-align: middle;
}

/* Animation de survol pour les sections */
.form-section {
    position: relative;
    overflow: hidden;
}

.form-section::after {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 5px;
    height: 100%;
    background: linear-gradient(180deg, #1a237e, #0d47a1);
    opacity: 0;
    transition: all 0.3s ease;
}

.form-section:hover::after {
    opacity: 1;
}

/* Style amélioré pour les inputs */
.form-group {
    position: relative;
}

.form-group i {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #95a5a6;
    transition: all 0.3s ease;
}

.form-group input:focus + i {
    color: #1a237e;
}

.form-group input {
    padding-left: 2.5rem;
}

/* Animation de chargement stylisée */
.loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 255, 255, 0.8);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

.loading-spinner {
    width: 50px;
    height: 50px;
    border: 5px solid #f3f3f3;
    border-top: 5px solid #1a237e;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Style pour les messages de validation */
.form-group .validation-message {
    position: absolute;
    bottom: -20px;
    left: 0;
    font-size: 0.8rem;
    color: #e74c3c;
    opacity: 0;
    transform: translateY(-10px);
    transition: all 0.3s ease;
}

.form-group.error .validation-message {
    opacity: 1;
    transform: translateY(0);
}

/* Effet de focus amélioré */
.form-group input:focus,
.form-group select:focus {
    border-color: #1a237e;
    box-shadow: 0 0 0 3px rgba(26, 35, 126, 0.1);
    transform: translateY(-2px);
}

/* Ajouter ces styles pour le hero */
.hero-section {
    background: linear-gradient(rgba(26, 35, 126, 0.85), rgba(13, 71, 161, 0.85)), /* Overlay bleu semi-transparent */
                url('/images/heroes/hero_form.jpg'); /* Image de fond */
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    color: white;
    padding: 6rem 2rem; /* Augmenté le padding pour un hero plus grand */
    text-align: center;
    position: relative;
    overflow: hidden;
    margin-bottom: 3rem;
}

.hero-content {
    max-width: 800px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
}

.hero-content h1 {
    font-size: 3rem; /* Plus grand titre */
    font-weight: 700;
    margin-bottom: 1.5rem;
    text-shadow: 0 2px 10px rgba(0,0,0,0.3); /* Ombre plus prononcée */
}

.hero-content p {
    font-size: 1.3rem;
    opacity: 0.95;
    margin-bottom: 2rem;
    line-height: 1.6;
    text-shadow: 0 2px 5px rgba(0,0,0,0.2);
    max-width: 700px;
    margin-left: auto;
    margin-right: auto;
}

.hero-decoration {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1rem;
    margin-top: 2rem;
}

.hero-decoration .line {
    height: 3px; /* Ligne plus épaisse */
    width: 80px; /* Ligne plus longue */
    background: rgba(255,255,255,0.4);
}

.hero-decoration i {
    font-size: 1.8rem; /* Icône plus grande */
    color: rgba(255,255,255,0.9);
    animation: float 3s ease-in-out infinite;
}

/* Ajuster le style du conteneur du formulaire */
.inscription-form-container {
    margin-top: -3rem; /* Augmenter le chevauchement */
}

/* Responsive */
@media (max-width: 768px) {
    .hero-section {
        padding: 3rem 1rem;
    }

    .hero-content h1 {
        font-size: 2rem;
    }

    .hero-content p {
        font-size: 1.1rem;
    }
}
</style>

<script>
document.querySelector('.inscription-form').addEventListener('submit', function(e) {
    const submitBtn = this.querySelector('.submit-btn');
    submitBtn.classList.add('loading');
    submitBtn.innerHTML = 'Envoi en cours...';
});

document.querySelector('select[name="activite_pro"]').addEventListener('change', function() {
    const proDetails = document.querySelectorAll('.pro-details');
    proDetails.forEach(detail => {
        if(this.value === 'oui') {
            detail.style.display = 'block';
            detail.style.animation = 'slideDown 0.3s ease-out';
        } else {
            detail.style.display = 'none';
        }
    });
});

const observerOptions = {
    threshold: 0.1
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

document.querySelectorAll('.form-section').forEach(section => {
    section.style.opacity = '0';
    section.style.transform = 'translateY(20px)';
    section.style.transition = 'all 0.5s ease-out';
    observer.observe(section);
});

const formSections = document.querySelectorAll('.form-section');
const totalSections = formSections.length;
let completedSections = 0;

function updateProgress() {
    const progress = (completedSections / totalSections) * 100;
    document.querySelector('.form-progress-bar').style.width = `${progress}%`;
}

formSections.forEach(section => {
    const inputs = section.querySelectorAll('input, select');
    inputs.forEach(input => {
        input.addEventListener('change', () => {
            const sectionInputs = section.querySelectorAll('input, select');
            const isComplete = Array.from(sectionInputs).every(input => {
                if(input.type === 'checkbox') return true;
                if(input.required) return input.value.trim() !== '';
                return true;
            });

            if(isComplete) {
                completedSections = Math.min(completedSections + 1, totalSections);
                updateProgress();
            }
        });
    });
});

// Gestion des étapes
const steps = document.querySelectorAll('.step');
const sections = document.querySelectorAll('.form-section');

sections.forEach((section, index) => {
    const inputs = section.querySelectorAll('input, select');
    inputs.forEach(input => {
        input.addEventListener('change', () => {
            const isComplete = Array.from(inputs).every(input => {
                if(input.type === 'checkbox') return true;
                if(input.required) return input.value.trim() !== '';
                return true;
            });

            if(isComplete) {
                steps[Math.floor(index/3)].classList.add('active');
            }
        });
    });
});

// Validation en temps réel
document.querySelectorAll('.form-group input').forEach(input => {
    input.addEventListener('blur', function() {
        if(this.required && !this.value.trim()) {
            this.parentElement.classList.add('error');
        } else {
            this.parentElement.classList.remove('error');
        }
    });
});
</script>

<!-- Ajouter l'overlay de chargement -->
<div class="loading-overlay">
    <div class="loading-spinner"></div>
</div>
@endsection
