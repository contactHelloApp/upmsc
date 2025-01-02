@extends('layouts.admin')

@section('title', 'Modifier la page d\'accueil')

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
                    <form action="{{ route('admin.pages.home.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="hero_title" class="form-label">Titre principal</label>
                            <input type="text" class="form-control" id="hero_title" name="hero_title"
                                value="{{ $page->hero_title ?? '' }}">
                        </div>
                        <div class="mb-3">
                            <label for="hero_description" class="form-label">Description</label>
                            <textarea class="form-control" id="hero_description" name="hero_description" rows="3">{{ $page->hero_description ?? '' }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Images du slider</label>
                            <div class="row">
                                <div class="col-md-4">
                                    <label for="hero_image" class="form-label">Image principale</label>
                                    <input type="file" class="form-control" id="hero_image" name="hero_image">
                                    @if($page->hero_image)
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/' . $page->hero_image) }}"
                                                class="img-thumbnail" style="max-height: 200px" alt="Image principale">
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-4">
                                    <label for="hero_image_2" class="form-label">Image 2</label>
                                    <input type="file" class="form-control" id="hero_image_2" name="hero_image_2">
                                    @if($page->hero_image_2)
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/' . $page->hero_image_2) }}"
                                                class="img-thumbnail" style="max-height: 200px" alt="Image 2">
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-4">
                                    <label for="hero_image_3" class="form-label">Image 3</label>
                                    <input type="file" class="form-control" id="hero_image_3" name="hero_image_3">
                                    @if($page->hero_image_3)
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/' . $page->hero_image_3) }}"
                                                class="img-thumbnail" style="max-height: 200px" alt="Image 3">
                                        </div>
                                    @endif
                                </div>
                            </div>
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
                    <form action="{{ route('admin.gallery.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label class="form-label">Ajouter des images</label>
                            <div id="newImagesContainer">
                                <div class="new-image-input mb-2">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="file" class="form-control" name="new_images[]" accept="image/*">
                                        </div>
                                        <div class="col-md-5">
                                            <input type="text" class="form-control" name="new_image_titles[]" placeholder="Titre de l'image">
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-danger remove-image-input">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="button" class="btn btn-secondary mt-2" id="addImageInput">
                                <i class="bi bi-plus-circle"></i> Ajouter une image
                            </button>
                        </div>

                        <div class="row g-3 mb-4">
                            @foreach($gallery_images ?? [] as $image)
                            <div class="col-md-4 gallery-item" data-image-id="{{ $image->id }}">
                                <div class="card h-100">
                                    <div class="card-img-container" style="height: 200px; overflow: hidden;">
                                        <img src="{{ asset('storage/' . $image->path) }}"
                                             class="card-img-top"
                                             alt="{{ $image->title }}"
                                             style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                    <div class="card-body d-flex flex-column">
                                        <input type="text" class="form-control mb-2"
                                            name="image_titles[{{ $image->id }}]"
                                            value="{{ $image->title }}"
                                            placeholder="Titre de l'image">
                                        <button type="button" class="btn btn-danger btn-sm mt-auto delete-gallery-image"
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
document.addEventListener('DOMContentLoaded', function() {
    console.log('Script de suppression des images chargé.');

    // Gestion de la suppression des images existantes
    document.querySelectorAll('.delete-gallery-image').forEach(button => {
        button.addEventListener('click', function() {
            console.log('Bouton de suppression cliqué.');
            if(confirm('Voulez-vous vraiment supprimer cette image ?')) {
                const imageId = this.dataset.imageId;
                // Utilisation du helper route pour générer l'URL correcte
                const url = `{{ route('admin.gallery.destroy', ['id' => '__ID__']) }}`.replace('__ID__', imageId);
                fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        this.closest('.gallery-item').remove();
                        console.log(`Image ${imageId} supprimée avec succès.`);
                    } else {
                        alert('Erreur lors de la suppression de l\'image.');
                        console.error('Erreur:', data);
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Une erreur est survenue.');
                });
            }
        });
    });

    // Gestion de l'ajout de nouveaux champs d'image
    const container = document.getElementById('newImagesContainer');
    const addButton = document.getElementById('addImageInput');

    addButton.addEventListener('click', function() {
        const newInput = document.createElement('div');
        newInput.className = 'new-image-input mb-2';
        newInput.innerHTML = `
            <div class="row">
                <div class="col-md-6">
                    <input type="file" class="form-control" name="new_images[]" accept="image/*">
                </div>
                <div class="col-md-5">
                    <input type="text" class="form-control" name="new_image_titles[]" placeholder="Titre de l'image">
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger remove-image-input">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        `;
        container.appendChild(newInput);

        // Ajouter l'événement de suppression au nouveau bouton
        newInput.querySelector('.remove-image-input').addEventListener('click', function() {
            console.log('Bouton de suppression de nouvelle image cliqué.');
            newInput.remove();
        });
    });

    // Ajouter les événements de suppression aux boutons existants
    document.querySelectorAll('.remove-image-input').forEach(button => {
        button.addEventListener('click', function() {
            console.log('Bouton de suppression d\'image existante cliqué.');
            this.closest('.new-image-input').remove();
        });
    });

    // Ouvrir automatiquement la section galerie si l'URL contient #gallerySection
    if (window.location.hash === '#gallerySection') {
        const galleryCollapse = new bootstrap.Collapse(document.querySelector('#gallerySection'), {
            show: true
        });
    }
});
</script>
@endpush
@endsection
