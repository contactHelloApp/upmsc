@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Tableau de bord</h1>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Page d'accueil</h5>
                    <p class="card-text">Gérer le contenu de la page d'accueil</p>
                    <a href="{{ route('admin.home.edit') }}" class="btn btn-primary">Modifier</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Page Programmes</h5>
                    <p class="card-text">Gérer le contenu de la page programmes</p>
                    <a href="{{ route('admin.programmes.edit') }}" class="btn btn-primary">Modifier</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Page Inscription</h5>
                    <p class="card-text">Gérer les documents requis pour l'inscription</p>
                    <a href="{{ route('admin.inscription.edit') }}" class="btn btn-primary">Modifier</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
