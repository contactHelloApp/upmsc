<section class="gallery">
    <div class="container">
        <h2>Notre Galerie</h2>
        <div class="gallery-grid">
            @foreach($galleryImages as $image)
                <div class="gallery-item">
                    <img src="{{ asset($image->path) }}" alt="{{ $image->title }}">
                    <div class="gallery-overlay">
                        <h3>{{ $image->title }}</h3>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
