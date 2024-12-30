@extends('layouts.admin')

@section('title', 'Détails de l\'inscription')

@section('content')
<div class="container py-4">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="mb-1">Dossier d'inscription</h1>
            <p class="text-muted mb-0">
                Référence : INS-{{ str_pad($inscription->id, 5, '0', STR_PAD_LEFT) }} |
                Soumis le {{ $inscription->created_at->format('d/m/Y à H:i') }}
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.inscriptions.download', $inscription) }}"
               class="btn btn-success">
                <i class="bi bi-download me-2"></i>Télécharger le dossier
            </a>
            <a href="{{ route('admin.inscriptions.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Retour
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Colonne principale -->
        <div class="col-md-8">
            <!-- Informations personnelles -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-person-circle me-2"></i>
                        Informations personnelles
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="text-muted small">Nom</label>
                                <p class="mb-2 fw-medium">{{ $inscription->nom }}</p>
                            </div>
                            <div class="info-item">
                                <label class="text-muted small">Prénom</label>
                                <p class="mb-2 fw-medium">{{ $inscription->prenom }}</p>
                            </div>
                            <div class="info-item">
                                <label class="text-muted small">Genre</label>
                                <p class="mb-2">{{ ucfirst($inscription->genre) }}</p>
                            </div>
                            <div class="info-item">
                                <label class="text-muted small">Date de naissance</label>
                                <p class="mb-2">{{ $inscription->date_naissance->format('d/m/Y') }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="text-muted small">Nationalité</label>
                                <p class="mb-2">{{ $inscription->nationalite }}</p>
                            </div>
                            <div class="info-item">
                                <label class="text-muted small">Email</label>
                                <p class="mb-2">
                                    <a href="mailto:{{ $inscription->email }}">{{ $inscription->email }}</a>
                                </p>
                            </div>
                            <div class="info-item">
                                <label class="text-muted small">Téléphone</label>
                                <p class="mb-2">
                                    <a href="tel:{{ $inscription->telephone }}">{{ $inscription->telephone }}</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Formation -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-mortarboard-fill me-2"></i>
                        Formation demandée
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="text-muted small">Cycle</label>
                                <p class="mb-2 fw-medium">{{ ucfirst($inscription->cycle) }}</p>
                            </div>
                            <div class="info-item">
                                <label class="text-muted small">Filière</label>
                                <p class="mb-2">{{ $inscription->filiere }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="text-muted small">Niveau</label>
                                <p class="mb-2">{{ $inscription->niveau }}</p>
                            </div>
                            <div class="info-item">
                                <label class="text-muted small">Date d'inscription</label>
                                <p class="mb-2">{{ $inscription->date_inscription->format('d/m/Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Documents -->
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-file-earmark-text me-2"></i>
                        Documents
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="document-item mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-file-earmark-text text-primary me-2"></i>
                                    <div>
                                        <label class="text-muted small d-block">Acte de naissance</label>
                                        <a href="{{ Storage::url($inscription->acte_naissance) }}"
                                           target="_blank"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye me-1"></i>Voir
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="document-item mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-file-earmark-pdf text-danger me-2"></i>
                                    <div>
                                        <label class="text-muted small d-block">Diplôme</label>
                                        <a href="{{ Storage::url($inscription->diplome_bac) }}"
                                           target="_blank"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye me-1"></i>Voir
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="document-item">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-file-earmark-text text-success me-2"></i>
                                    <div>
                                        <label class="text-muted small d-block">Relevés de notes</label>
                                        <a href="{{ Storage::url($inscription->releves_notes) }}"
                                           target="_blank"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye me-1"></i>Voir
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="document-item mb-3">
                                <label class="text-muted small d-block mb-2">Photo</label>
                                <img src="{{ Storage::url($inscription->photo) }}"
                                     alt="Photo"
                                     class="img-thumbnail"
                                     style="max-width: 150px">
                            </div>
                            @if($inscription->cv)
                            <div class="document-item mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-file-earmark-person text-info me-2"></i>
                                    <div>
                                        <label class="text-muted small d-block">CV</label>
                                        <a href="{{ Storage::url($inscription->cv) }}"
                                           target="_blank"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye me-1"></i>Voir
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @if($inscription->lettre_motivation)
                            <div class="document-item">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-file-earmark-text text-warning me-2"></i>
                                    <div>
                                        <label class="text-muted small d-block">Lettre de motivation</label>
                                        <a href="{{ Storage::url($inscription->lettre_motivation) }}"
                                           target="_blank"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye me-1"></i>Voir
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Colonne latérale -->
        <div class="col-md-4">
            <!-- Statut de l'inscription -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-check-circle me-2"></i>
                        Statut de la candidature
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.inscriptions.updateStatus', $inscription) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">État actuel</label>
                            <select name="statut" class="form-select">
                                <option value="en_attente" {{ $inscription->statut === 'en_attente' ? 'selected' : '' }}>
                                    En attente
                                </option>
                                <option value="acceptee" {{ $inscription->statut === 'acceptee' ? 'selected' : '' }}>
                                    Acceptée
                                </option>
                                <option value="refusee" {{ $inscription->statut === 'refusee' ? 'selected' : '' }}>
                                    Refusée
                                </option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Commentaire administratif</label>
                            <textarea name="commentaire_admin"
                                      class="form-control"
                                      rows="4"
                                      placeholder="Ajouter un commentaire...">{{ $inscription->commentaire_admin }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-save me-2"></i>Mettre à jour le statut
                        </button>
                    </form>
                </div>
            </div>

            <!-- Informations supplémentaires -->
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        Informations supplémentaires
                    </h5>
                </div>
                <div class="card-body">
                    @if($inscription->activite_pro === 'oui')
                    <div class="mb-4">
                        <h6 class="text-muted mb-3">Situation professionnelle</h6>
                        <p class="mb-1"><strong>Entreprise :</strong> {{ $inscription->nom_entreprise }}</p>
                        <p class="mb-0"><strong>Poste :</strong> {{ $inscription->poste }}</p>
                    </div>
                    @endif

                    @if($inscription->interests)
                    <div>
                        <h6 class="text-muted mb-3">Centres d'intérêt</h6>
                        <div class="d-flex flex-wrap gap-2 mb-2">
                            @foreach($inscription->interests as $interest)
                            <span class="badge bg-light text-dark">{{ $interest }}</span>
                            @endforeach
                        </div>
                        @if($inscription->other_interests)
                        <p class="small text-muted mb-0">
                            <strong>Autres :</strong> {{ $inscription->other_interests }}
                        </p>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .card {
        border: none;
        border-radius: 0.5rem;
    }
    .card-header {
        border-bottom: 1px solid rgba(0,0,0,.05);
    }
    .document-item {
        padding: 1rem;
        background-color: #f8f9fa;
        border-radius: 0.5rem;
    }
    .info-item label {
        margin-bottom: 0.25rem;
    }
</style>
@endpush
@endsection
