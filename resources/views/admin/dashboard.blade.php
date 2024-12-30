@extends('layouts.admin')

@section('title', 'Tableau de bord')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Tableau de bord administrateur</h1>

    <div class="row g-4">
        <!-- Gestion des pages -->
        <div class="col-12 mb-4">
            <h2 class="border-bottom pb-2 mb-3">Pages du site</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-house-door fs-4 me-2 text-primary"></i>
                                <h5 class="card-title mb-0">Page d'accueil</h5>
                            </div>
                            <p class="card-text">Gérer le contenu de la page d'accueil, le slider et les sections principales.</p>
                            <a href="{{ route('admin.pages.home.edit') }}" class="btn btn-primary">
                                <i class="bi bi-pencil-square"></i> Modifier
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-book fs-4 me-2 text-success"></i>
                                <h5 class="card-title mb-0">Programmes</h5>
                            </div>
                            <p class="card-text">Gérer les formations disponibles et le contenu de la page programmes.</p>
                            <a href="{{ route('admin.programmes.edit') }}" class="btn btn-success">
                                <i class="bi bi-pencil-square"></i> Modifier
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gestion des inscriptions -->
        <div class="col-12 mb-4">
            <h2 class="border-bottom pb-2 mb-3">Gestion des inscriptions</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-people fs-4 me-2 text-warning"></i>
                                <h5 class="card-title mb-0">Candidatures</h5>
                            </div>
                            <p class="card-text">Gérer les dossiers d'inscription des étudiants.</p>
                            <a href="{{ route('admin.inscriptions.index') }}" class="btn btn-warning">
                                <i class="bi bi-folder2-open"></i> Gérer
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-images fs-4 me-2 text-danger"></i>
                                <h5 class="card-title mb-0">Galerie photos</h5>
                            </div>
                            <p class="card-text">Gérer les images de la galerie du site.</p>
                            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#galleryModal">
                                <i class="bi bi-image"></i> Gérer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistiques -->
        <div class="col-12">
            <h2 class="border-bottom pb-2 mb-3">Statistiques</h2>
            <div class="row g-3">
                <div class="col-md-3">
                    <div class="card bg-primary text-white shadow-sm">
                        <div class="card-body">
                            <h6 class="card-title">Inscriptions en attente</h6>
                            <h2 class="mb-0">{{ App\Models\Inscription::where('statut', 'en_attente')->count() }}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card bg-success text-white shadow-sm">
                        <div class="card-body">
                            <h6 class="card-title">Inscriptions acceptées</h6>
                            <h2 class="mb-0">{{ App\Models\Inscription::where('statut', 'acceptee')->count() }}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card bg-danger text-white shadow-sm">
                        <div class="card-body">
                            <h6 class="card-title">Inscriptions refusées</h6>
                            <h2 class="mb-0">{{ App\Models\Inscription::where('statut', 'refusee')->count() }}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card bg-info text-white shadow-sm">
                        <div class="card-body">
                            <h6 class="card-title">Total formations</h6>
                            <h2 class="mb-0">{{ App\Models\Formation::count() }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .card {
        transition: transform 0.2s;
    }
    .card:hover {
        transform: translateY(-5px);
    }
    .card-title {
        color: #333;
    }
    .bi {
        opacity: 0.8;
    }
</style>
@endpush
@endsection
