<section class="hero" id="accueil">
    <div class="hero-slider">
        <div class="hero-slide" style="background-image: url('{{ asset('images/heroes/hero1.jpg') }}')"></div>
        <div class="hero-slide" style="background-image: url('{{ asset('images/heroes/hero_programme.jpg') }}')"></div>
        <div class="hero-slide" style="background-image: url('{{ asset('images/heroes/hero3.jpg') }}')"></div>
        {{-- <div class="hero-slide" style="background-image: url('{{ asset('images/heroes/hero4.jpg') }}')"></div> --}}
    </div>
    <div class="hero-content">
        <h1>{{ $page->hero_title }}</h1>
        <p>{{ $page->hero_description }}</p>
        <a class="btn" href="#programmes">Découvrir nos programmes</a>
    </div>
</section>
