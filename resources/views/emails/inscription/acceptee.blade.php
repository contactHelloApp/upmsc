@extends('layouts.email')

@section('content')
<div class="email-content">
    <h1>Félicitations {{ $inscription->prenom }} !</h1>

    <p>Nous avons le plaisir de vous informer que votre candidature à l'UPMSC a été acceptée.</p>

    <div class="details">
        <p><strong>Formation :</strong> {{ ucfirst($inscription->cycle) }} en {{ $inscription->filiere }}</p>
        <p><strong>Niveau :</strong> {{ $inscription->niveau }}</p>
    </div>

    @if($inscription->commentaire_admin)
    <div class="admin-message">
        <p><strong>Message de l'administration :</strong></p>
        <p>{{ $inscription->commentaire_admin }}</p>
    </div>
    @endif

    <div class="next-steps">
        <h2>Prochaines étapes</h2>
        <p>Pour finaliser votre inscription, veuillez :</p>
        <ol>
            <li>Régler les frais d'inscription</li>
            <li>Fournir les documents originaux</li>
            <li>Participer à la réunion d'information</li>
        </ol>
    </div>

    <p>Notre équipe administrative vous contactera prochainement pour planifier la suite.</p>
</div>
@endsection
