<section class="hero" id="accueil">
    <div class="hero-slider">
        @if($page->hero_image)
            <div class="hero-slide" style="background-image: url('{{ asset('storage/' . $page->hero_image) }}')"></div>
        @endif
        @if($page->hero_image_2)
            <div class="hero-slide" style="background-image: url('{{ asset('storage/' . $page->hero_image_2) }}')"></div>
        @endif
        @if($page->hero_image_3)
            <div class="hero-slide" style="background-image: url('{{ asset('storage/' . $page->hero_image_3) }}')"></div>
        @endif
    </div>
    <div class="hero-content">
        <h1>{{ $page->hero_title }}</h1>
        <p>{{ $page->hero_description }}</p>
        <a class="btn" href="#presentation">Découvrir nos programmes</a>
    </div>
</section>
