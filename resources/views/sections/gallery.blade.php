<section class="gallery">
    <div class="container">
        <h2>Notre Galerie</h2>
        <div class="gallery-grid">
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
    </div>
</section>
