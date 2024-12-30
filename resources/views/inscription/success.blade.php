@extends('layouts.app')

@section('content')
<div class="success-container py-5">
    <div class="container">
        <div class="success-card mx-auto">
            <div class="success-icon">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <h1>Inscription réussie !</h1>
            <div class="success-message">
                <p class="lead">Votre dossier d'inscription a été enregistré avec succès.</p>
                <div class="info-box">
                    <h4>Prochaines étapes :</h4>
                    <ol>
                        <li>Vous recevrez un email de confirmation dans les prochaines minutes</li>
                        <li>Notre équipe examinera votre dossier sous 48-72h</li>
                        <li>Vous serez notifié(e) par email de la décision</li>
                    </ol>
                </div>
            </div>
            <div class="action-buttons">
                <a href="{{ route('home') }}" class="btn btn-primary">
                    <i class="bi bi-house"></i> Retour à l'accueil
                </a>
                <a href="{{ route('programmes') }}" class="btn btn-outline-primary">
                    <i class="bi bi-book"></i> Voir nos programmes
                </a>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.success-container {
    background: #f8f9fa;
    min-height: 80vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

.success-card {
    background: white;
    border-radius: 15px;
    padding: 4rem;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    max-width: 700px;
    width: 100%;
}

.success-icon {
    font-size: 5rem;
    color: #28a745;
    margin-bottom: 1.5rem;
    animation: scale-in 0.5s ease-out;
}

.success-message {
    margin: 2rem 0;
    text-align: left;
}

.info-box {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 1.5rem;
    margin: 1.5rem 0;
    border-left: 4px solid #0d6efd;
}

.info-box h4 {
    color: #0d6efd;
    margin-bottom: 1rem;
}

.info-box ol {
    margin: 0;
    padding-left: 1.2rem;
}

.info-box li {
    margin-bottom: 0.5rem;
    color: #495057;
}

.action-buttons {
    margin-top: 2rem;
    display: flex;
    gap: 1rem;
    justify-content: center;
}

.btn {
    padding: 0.75rem 1.5rem;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

@keyframes scale-in {
    0% {
        transform: scale(0);
        opacity: 0;
    }
    100% {
        transform: scale(1);
        opacity: 1;
    }
}

@media (max-width: 768px) {
    .success-card {
        padding: 2rem;
        margin: 1rem;
    }

    .action-buttons {
        flex-direction: column;
    }

    .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endpush
@endsection
