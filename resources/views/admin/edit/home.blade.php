@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Modifier la page d'accueil</h1>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Retour</a>
    </div>

    <div class="accordion" id="sectionsAccordion">
        <!-- Section Héro -->
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#heroSection">
                    Section Héro
                </button>
            </h2>
            <div id="heroSection" class="accordion-collapse collapse show" data-bs-parent="#sectionsAccordion">
                <div class="accordion-body">
                    <form action="{{ route('admin.sections.hero.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="hero_title" class="form-label">Titre principal</label>
                            <input type="text" class="form-control" id="hero_title" name="title"
                                value="{{ $sections['hero']->content['title'] ?? '' }}">
                        </div>
                        <div class="mb-3">
                            <label for="hero_subtitle" class="form-label">Sous-titre</label>
                            <input type="text" class="form-control" id="hero_subtitle" name="subtitle"
                                value="{{ $sections['hero']->content['subtitle'] ?? '' }}">
                        </div>
                        <div class="mb-3">
                            <label for="hero_image" class="form-label">Image de fond</label>
                            <input type="file" class="form-control" id="hero_image" name="image">
                            @if(isset($sections['hero']->content['image']))
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $sections['hero']->content['image']) }}"
                                        class="img-thumbnail" style="max-height: 200px">
                                </div>
                            @endif
                        </div>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Section Galerie -->
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#gallerySection">
                    Galerie d'images
                </button>
            </h2>
            <div id="gallerySection" class="accordion-collapse collapse" data-bs-parent="#sectionsAccordion">
                <div class="accordion-body">
                    <form action="{{ route('admin.sections.gallery.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label">Ajouter des images</label>
                            <input type="file" class="form-control" name="images[]" multiple accept="image/*">
                            <small class="text-muted">Vous pourrez ajouter les titres après l'upload</small>
                        </div>

                        <div class="row g-3 mb-4">
                            @foreach($galleryImages as $image)
                            <div class="col-md-4 gallery-item" data-image-id="{{ $image->id }}">
                                <div class="card">
                                    <img src="{{ asset('storage/' . $image->path) }}" class="card-img-top" alt="">
                                    <div class="card-body">
                                        <input type="text" class="form-control mb-2"
                                            name="existing_image_titles[{{ $image->id }}]"
                                            value="{{ $image->title }}"
                                            placeholder="Titre de l'image">
                                        <button type="button" class="btn btn-danger btn-sm delete-image"
                                            data-image-id="{{ $image->id }}">
                                            Supprimer
                                        </button>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.querySelectorAll('.remove-image').forEach(button => {
    button.addEventListener('click', function() {
        if(confirm('Voulez-vous vraiment supprimer cette image ?')) {
            this.closest('.gallery-item').remove();
        }
    });
});
</script>
@endpush
@endsection
