@extends('layouts.admin')

@section('title', 'Modifier la section Galerie')

@section('content')
<form action="{{ route('admin.sections.gallery.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="card mb-4">
        <div class="card-body">
            <!-- En-tête -->
            <div class="mb-4">
                <label class="form-label">Titre de la section</label>
                <input type="text" class="form-control" name="title"
                       value="{{ $content->title ?? 'Galerie Photos' }}">
            </div>

            <!-- Images de la galerie -->
            <div class="mb-4">
                <h5 class="border-bottom pb-2">Images</h5>
                <div id="gallery-container" class="row g-3">
                    @foreach($content->images ?? [] as $index => $image)
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <div class="mb-3">
                                        <img src="{{ asset($image['url']) }}"
                                             class="img-fluid rounded mb-2"
                                             alt="{{ $image['title'] }}">
                                        <input type="hidden" name="images[{{ $index }}][current_url]"
                                               value="{{ $image['url'] }}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Nouvelle image</label>
                                        <input type="file" class="form-control"
                                               name="images[{{ $index }}][file]" accept="image/*">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Titre</label>
                                        <input type="text" class="form-control"
                                               name="images[{{ $index }}][title]"
                                               value="{{ $image['title'] }}">
                                    </div>
                                    <div class="text-end">
                                        <button type="button" class="btn btn-danger btn-sm"
                                                onclick="this.closest('.col-md-4').remove()">
                                            <i class="bi bi-trash"></i> Supprimer
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-3">
                    <button type="button" class="btn btn-success" onclick="addGalleryImage()">
                        <i class="bi bi-plus-circle"></i> Ajouter une image
                    </button>
                </div>
            </div>

            <!-- Paramètres de pagination -->
            <div class="mb-4">
                <h5 class="border-bottom pb-2">Paramètres d'affichage</h5>
                <div class="mb-3">
                    <label class="form-label">Images par page</label>
                    <input type="number" class="form-control" name="images_per_page"
                           value="{{ $content->images_per_page ?? 6 }}" min="1">
                    <div class="form-text">Nombre d'images à afficher par page</div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Annuler
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Enregistrer
                </button>
            </div>
        </div>
    </div>
</form>

<script>
let imageCount = {{ count($content->images ?? []) }};

function addGalleryImage() {
    const container = document.getElementById('gallery-container');
    const newImage = `
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" class="form-control"
                               name="images[${imageCount}][file]" accept="image/*" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Titre</label>
                        <input type="text" class="form-control"
                               name="images[${imageCount}][title]" required>
                    </div>
                    <div class="text-end">
                        <button type="button" class="btn btn-danger btn-sm"
                                onclick="this.closest('.col-md-4').remove()">
                            <i class="bi bi-trash"></i> Supprimer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', newImage);
    imageCount++;
}

// Prévisualisation des images avant upload
document.addEventListener('change', function(e) {
    if (e.target.matches('input[type="file"]')) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.createElement('img');
                preview.src = e.target.result;
                preview.className = 'img-fluid rounded mb-2';
                const container = e.target.closest('.card-body');
                const existingPreview = container.querySelector('img');
                if (existingPreview) {
                    existingPreview.remove();
                }
                e.target.parentNode.insertBefore(preview, e.target);
            }
            reader.readAsDataURL(file);
        }
    }
});
</script>
@endsection
