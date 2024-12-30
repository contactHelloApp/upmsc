@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <div class="programmes-hero" style="background-image: url('{{ asset('storage/' . $page->hero_image) }}')">
        <div class="programmes-hero-content">
            <h1>{{ $page->hero_title }}</h1>
            <p>{{ $page->hero_description }}</p>
        </div>
    </div>

    <hr class="red-divider">

    <!-- Section Pourquoi nous choisir -->
    <div class="why-choose-us">
        <div class="container">
            <h2>Pourquoi Choisir Nos Programmes ?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <i class="fas fa-graduation-cap"></i>
                    <h3>Excellence Académique</h3>
                    <p>Des programmes reconnus et accrédités au niveau international</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-users"></i>
                    <h3>Corps Professoral Qualifié</h3>
                    <p>Des enseignants expérimentés et professionnels du secteur</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-briefcase"></i>
                    <h3>Insertion Professionnelle</h3>
                    <p>Un taux d'employabilité élevé grâce à nos partenariats entreprises</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-globe"></i>
                    <h3>Dimension Internationale</h3>
                    <p>Des opportunités d'échanges et de stages à l'international</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenu existant -->
    @include('sections.programmes')

    <!-- Section FAQ -->
    <div class="faq-section">
        <div class="container">
            <h2 class="section-title">Questions Fréquentes</h2>
            <div class="faq-grid">
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Comment s'inscrire à un programme ?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Pour vous inscrire à l'un de nos programmes, suivez ces étapes :</p>
                        <ol>
                            <li>Remplissez le formulaire de préinscription en ligne</li>
                            <li>Soumettez les documents requis (CV, lettre de motivation, diplômes)</li>
                            <li>Passez l'entretien de sélection</li>
                            <li>Recevez votre lettre d'admission</li>
                            <li>Procédez au paiement des frais d'inscription</li>
                        </ol>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Quels sont les prérequis pour intégrer vos formations ?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Les prérequis varient selon le programme choisi. En général, nous demandons :</p>
                        <ul>
                            <li>Un diplôme correspondant au niveau d'entrée</li>
                            <li>Un bon niveau en français et en anglais</li>
                            <li>Une forte motivation et un projet professionnel cohérent</li>
                        </ul>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Les formations sont-elles disponibles en alternance ?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Oui, la majorité de nos programmes sont disponibles en alternance. Nous vous accompagnons dans la recherche d'une entreprise d'accueil grâce à notre réseau de partenaires professionnels.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Quelles sont les modalités de paiement ?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Nous proposons plusieurs options de paiement :</p>
                        <ul>
                            <li>Paiement en une fois</li>
                            <li>Paiement en plusieurs mensualités</li>
                            <li>Possibilité de financement par des organismes partenaires</li>
                            <li>Bourses d'études pour les étudiants méritants</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const faqItems = document.querySelectorAll('.faq-item');

            faqItems.forEach(item => {
                const question = item.querySelector('.faq-question');
                question.addEventListener('click', () => {
                    const isActive = item.classList.contains('active');

                    // Ferme toutes les réponses
                    faqItems.forEach(faqItem => {
                        faqItem.classList.remove('active');
                    });

                    // Ouvre la réponse cliquée si elle n'était pas déjà ouverte
                    if (!isActive) {
                        item.classList.add('active');
                    }
                });
            });
        });
    </script>
    @endpush
@endsection
