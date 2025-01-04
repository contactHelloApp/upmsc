<section class="gallery" id="gallery-section">
    <div class="container">
        <h2>Notre Galerie</h2>
        <div class="gallery-grid" id="gallery-content">
            @foreach($gallery_images as $image)
                <div class="gallery-item">
                    <img src="{{ asset('storage/' . $image->path) }}" alt="{{ $image->title }}">
                    @if($image->title)
                        <div class="gallery-overlay">
                            <h3>{{ $image->title }}</h3>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="gallery-pagination" id="gallery-pagination">
            {{ $gallery_images->links('pagination::bootstrap-5') }}
        </div>

        <!-- Ajout du bouton "Voir tout" -->
        <div class="gallery-view-all">
            <button id="view-all-gallery" class="btn-view-all">Voir toute la galerie</button>
        </div>
    </div>
</section>

<!-- Lightbox -->
<div class="lightbox" id="lightbox">
    <span class="lightbox-close">&times;</span>
    <img class="lightbox-content" id="lightbox-img">
    <div class="lightbox-caption"></div>
</div>

<!-- Nouvelle modal pour toute la galerie -->
<div class="gallery-modal" id="gallery-modal">
    <div class="gallery-modal-content">
        <span class="gallery-modal-close">&times;</span>
        <h2>Notre Galerie Complète</h2>
        <div class="gallery-modal-grid">
            @foreach($all_gallery_images as $image)
                <div class="gallery-modal-item">
                    <img src="{{ asset('storage/' . $image->path) }}" alt="{{ $image->title }}">
                    @if($image->title)
                        <div class="gallery-modal-overlay">
                            <h3>{{ $image->title }}</h3>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
