@extends('layouts.admin')

@section('title', 'Modifier la section Inscription')

@section('content')
<form action="{{ route('admin.sections.inscription.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="card mb-4">
        <div class="card-body">
            <!-- En-tête -->
            <div class="mb-4">
                <label class="form-label">Titre de la section</label>
                <input type="text" class="form-control" name="title"
                       value="{{ $content->title ?? 'Comment s\'inscrire' }}">
            </div>

            <!-- Étapes d'inscription -->
            <div class="mb-4">
                <h5 class="border-bottom pb-2">Étapes d'inscription</h5>
                <div id="steps-container">
                    @foreach($content->steps ?? [] as $index => $step)
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Numéro de l'étape</label>
                                    <input type="number" class="form-control" name="steps[{{ $index }}][number]"
                                           value="{{ $step['number'] }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Titre</label>
                                    <input type="text" class="form-control" name="steps[{{ $index }}][title]"
                                           value="{{ $step['title'] }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control" name="steps[{{ $index }}][description]"
                                              rows="3">{{ $step['description'] }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Lien (optionnel)</label>
                                    <input type="text" class="form-control" name="steps[{{ $index }}][link]"
                                           value="{{ $step['link'] ?? '' }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Texte du bouton (si lien)</label>
                                    <input type="text" class="form-control" name="steps[{{ $index }}][button_text]"
                                           value="{{ $step['button_text'] ?? '' }}">
                                </div>
                                <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.card').remove()">
                                    <i class="bi bi-trash"></i> Supprimer
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-success" onclick="addStep()">
                    <i class="bi bi-plus-circle"></i> Ajouter une étape
                </button>
            </div>

            <!-- Documents requis -->
            <div class="mb-4">
                <h5 class="border-bottom pb-2">Documents requis</h5>
                <div class="mb-3">
                    <label class="form-label">Titre de la section documents</label>
                    <input type="text" class="form-control" name="documents_title"
                           value="{{ $content->documents_title ?? 'Documents requis pour l\'inscription' }}">
                </div>
                <div id="documents-container">
                    @foreach($content->documents ?? [] as $index => $document)
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" name="documents[]"
                                   value="{{ $document }}">
                            <button type="button" class="btn btn-danger" onclick="this.closest('.input-group').remove()">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-success" onclick="addDocument()">
                    <i class="bi bi-plus-circle"></i> Ajouter un document
                </button>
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
let stepCount = {{ count($content->steps ?? []) }};

function addStep() {
    const container = document.getElementById('steps-container');
    const newStep = `
        <div class="card mb-3">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Numéro de l'étape</label>
                    <input type="number" class="form-control" name="steps[${stepCount}][number]">
                </div>
                <div class="mb-3">
                    <label class="form-label">Titre</label>
                    <input type="text" class="form-control" name="steps[${stepCount}][title]">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="steps[${stepCount}][description]" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Lien (optionnel)</label>
                    <input type="text" class="form-control" name="steps[${stepCount}][link]">
                </div>
                <div class="mb-3">
                    <label class="form-label">Texte du bouton (si lien)</label>
                    <input type="text" class="form-control" name="steps[${stepCount}][button_text]">
                </div>
                <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.card').remove()">
                    <i class="bi bi-trash"></i> Supprimer
                </button>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', newStep);
    stepCount++;
}

function addDocument() {
    const container = document.getElementById('documents-container');
    const newDocument = `
        <div class="input-group mb-3">
            <input type="text" class="form-control" name="documents[]">
            <button type="button" class="btn btn-danger" onclick="this.closest('.input-group').remove()">
                <i class="bi bi-trash"></i>
            </button>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', newDocument);
}
</script>
@endsection
