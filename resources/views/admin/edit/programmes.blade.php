@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Modifier la page Programmes</h1>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Retour</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="accordion" id="sectionsAccordion">
        <!-- Section Héro -->
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#heroSection">
                    En-tête de page
                </button>
            </h2>
            <div id="heroSection" class="accordion-collapse collapse show" data-bs-parent="#sectionsAccordion">
                <div class="accordion-body">
                    <form action="{{ route('admin.pages.programmes.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="section" value="hero">
                        <div class="mb-3">
                            <label for="hero_title" class="form-label">Titre principal</label>
                            <input type="text" class="form-control" id="hero_title" name="title"
                                value="{{ $page->hero_title }}">
                        </div>
                        <div class="mb-3">
                            <label for="hero_subtitle" class="form-label">Sous-titre</label>
                            <input type="text" class="form-control" id="hero_subtitle" name="subtitle"
                                value="{{ $page->hero_description }}">
                        </div>
                        <div class="mb-3">
                            <label for="hero_image" class="form-label">Image de fond</label>
                            <input type="file" class="form-control" id="hero_image" name="image">
                            @if($page->hero_image)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $page->hero_image) }}"
                                        class="img-thumbnail" style="max-height: 200px">
                                </div>
                            @endif
                        </div>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Liste des Formations -->
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#formationsList">
                    Formations disponibles
                </button>
            </h2>
            <div id="formationsList" class="accordion-collapse collapse" data-bs-parent="#sectionsAccordion">
                <div class="accordion-body">
                    <div class="mb-3">
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#formationModal">
                            <i class="bi bi-plus-circle"></i> Ajouter une formation
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Titre</th>
                                    <th>Cycle</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($formations as $formation)
                                <tr>
                                    <td>{{ $formation->name }}</td>
                                    <td>{{ ucfirst($formation->type) }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-warning edit-formation"
                                            data-formation="{{ $formation->toJson() }}"
                                            data-id="{{ $formation->id }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger delete-formation"
                                            data-id="{{ $formation->id }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Formation -->
<div class="modal fade" id="formationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.formations.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="section" value="formations">
                <input type="hidden" name="index" id="formationIndex">
                <div class="modal-header">
                    <h5 class="modal-title">Gérer une formation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Titre</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cycle</label>
                        <select class="form-select" name="type" required>
                            <option value="">Sélectionner un cycle</option>
                            <option value="licence">Licence</option>
                            <option value="master">Master</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" class="form-control" name="image" accept="image/*">
                        <div id="preview-image" class="mt-2"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('formationModal');
    const form = modal.querySelector('form');

    // Éditer une formation
    document.querySelectorAll('.edit-formation').forEach(button => {
        button.addEventListener('click', function() {
            const formation = JSON.parse(this.dataset.formation);
            const id = this.dataset.id;

            // Changer l'action et la méthode du formulaire pour l'édition
            form.action = `{{ url('/admin/formations') }}/${id}`;
            form.method = 'POST';
            form.innerHTML += `@method('PUT')`;

            form.elements['name'].value = formation.name;
            form.elements['type'].value = formation.type;
            form.elements['description'].value = formation.description;

            // Afficher l'image existante
            const previewDiv = document.getElementById('preview-image');
            if (formation.image) {
                // Ajouter le préfixe storage/ à l'URL de l'image
                const imageUrl = `{{ asset('storage') }}/${formation.image}`;
                previewDiv.innerHTML = `<img src="${imageUrl}" class="img-thumbnail" style="max-height: 100px">`;
            } else {
                previewDiv.innerHTML = '';
            }

            form.elements['index'].value = id;
            new bootstrap.Modal(modal).show();
        });
    });

    // Prévisualisation de l'image
    form.elements['image'].addEventListener('change', function(e) {
        const file = e.target.files[0];
        const previewDiv = document.getElementById('preview-image');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewDiv.innerHTML = `<img src="${e.target.result}" class="img-thumbnail" style="max-height: 100px">`;
            }
            reader.readAsDataURL(file);
        } else {
            previewDiv.innerHTML = '';
        }
    });

    // Supprimer une formation
    document.querySelectorAll('.delete-formation').forEach(button => {
        button.addEventListener('click', function() {
            if (confirm('Voulez-vous vraiment supprimer cette formation ?')) {
                const id = this.dataset.id;
                fetch(`{{ url('/admin/formations') }}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                }).then(response => response.json())
                  .then(() => window.location.reload());
            }
        });
    });

    // Réinitialiser le formulaire pour une nouvelle formation
    modal.addEventListener('hidden.bs.modal', function() {
        form.action = "{{ route('admin.formations.store') }}";
        form.method = 'POST';
        form.reset();
        const methodInput = form.querySelector('input[name="_method"]');
        if (methodInput) methodInput.remove();
    });
});
</script>
@endpush
@endsection
