@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Modifier la page Programmes</h1>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Retour</a>
    </div>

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
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addFormationModal">
                            <i class="bi bi-plus-circle"></i> Ajouter une formation
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Titre</th>
                                    <th>Description</th>
                                    <th>Durée</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sections['formations']->content['formations'] ?? [] as $index => $formation)
                                <tr>
                                    <td>{{ $formation['title'] }}</td>
                                    <td>{{ Str::limit($formation['description'], 100) }}</td>
                                    <td>{{ $formation['duration'] }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-warning edit-formation"
                                            data-formation="{{ json_encode($formation) }}"
                                            data-index="{{ $index }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger delete-formation"
                                            data-index="{{ $index }}">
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

<!-- Modal Ajout/Modification Formation -->
<div class="modal fade" id="formationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formationForm" action="{{ route('admin.sections.formations.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Gérer une formation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="index" id="formationIndex">
                    <div class="mb-3">
                        <label class="form-label">Titre</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Durée</label>
                        <input type="text" class="form-control" name="duration" required>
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
const formationModal = new bootstrap.Modal(document.getElementById('formationModal'));
const formationForm = document.getElementById('formationForm');

// Ouvrir le modal pour ajouter une formation
document.querySelector('[data-bs-target="#addFormationModal"]').addEventListener('click', function() {
    formationForm.reset();
    document.getElementById('formationIndex').value = '';
    document.querySelector('#formationModal .modal-title').textContent = 'Ajouter une formation';
    formationModal.show();
});

// Éditer une formation existante
document.querySelectorAll('.edit-formation').forEach(button => {
    button.addEventListener('click', function() {
        const formation = JSON.parse(this.dataset.formation);
        const index = this.dataset.index;

        formationForm.elements['title'].value = formation.title;
        formationForm.elements['description'].value = formation.description;
        formationForm.elements['duration'].value = formation.duration;
        document.getElementById('formationIndex').value = index;

        document.querySelector('#formationModal .modal-title').textContent = 'Modifier la formation';
        formationModal.show();
    });
});

// Supprimer une formation
document.querySelectorAll('.delete-formation').forEach(button => {
    button.addEventListener('click', function() {
        if (confirm('Voulez-vous vraiment supprimer cette formation ?')) {
            const index = this.dataset.index;
            fetch(`/admin/sections/formations/${index}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            }).then(() => window.location.reload());
        }
    });
});

// Gérer la soumission du formulaire
formationForm.addEventListener('submit', function(e) {
    e.preventDefault();
    const index = document.getElementById('formationIndex').value;
    const url = index ? `/admin/sections/formations/${index}` : '/admin/sections/formations';

    fetch(url, {
        method: index ? 'PUT' : 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            title: this.elements['title'].value,
            description: this.elements['description'].value,
            duration: this.elements['duration'].value
        })
    }).then(() => window.location.reload());
});
</script>
@endpush
@endsection
