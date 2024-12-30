@extends('layouts.email')

@section('content')
<div class="email-content">
    <h1>Réponse à votre candidature</h1>

    <p>Cher(e) {{ $inscription->prenom }},</p>

    <p>Nous vous remercions de l'intérêt que vous portez à notre établissement. Après étude attentive de votre dossier, nous regrettons de vous informer que nous ne pouvons pas donner une suite favorable à votre candidature.</p>

    @if($inscription->commentaire_admin)
    <div class="admin-message">
        <p><strong>Motif de la décision :</strong></p>
        <p>{{ $inscription->commentaire_admin }}</p>
    </div>
    @endif

    <p>Nous vous souhaitons beaucoup de succès dans vos projets futurs.</p>
</div>
@endsection
