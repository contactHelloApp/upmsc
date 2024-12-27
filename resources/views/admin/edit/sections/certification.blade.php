@extends('layouts.admin')

@section('title', 'Modifier la section Certification')

@section('content')
<form action="{{ route('admin.sections.certification.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="card mb-4">
        <div class="card-body">
            <!-- En-tête de section -->
            <div class="mb-4">
                <h5 class="border-bottom pb-2">En-tête</h5>
                <div class="mb-3">
                    <label class="form-label">Titre principal</label>
                    <input type="text" class="form-control" name="header_title"
                           value="{{ $content->header_title ?? 'Excellence Académique Certifiée FEDE' }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="header_description" rows="3">{{ $content->header_description ?? '' }}</textarea>
                </div>
            </div>

            <!-- Caractéristiques -->
            <div class="mb-4">
                <h5 class="border-bottom pb-2">Caractéristiques</h5>
                <div id="features-container">
                    @foreach($content->features ?? [] as $index => $feature)
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Titre</label>
                                    <input type="text" class="form-control" name="features[{{ $index }}][title]"
                                           value="{{ $feature['title'] }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control" name="features[{{ $index }}][description]"
                                              rows="2">{{ $feature['description'] }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Icône SVG</label>
                                    <textarea class="form-control" name="features[{{ $index }}][icon]"
                                              rows="3">{{ $feature['icon'] }}</textarea>
                                    <div class="form-text">Entrez le code SVG de l'icône</div>
                                </div>
                                <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.card').remove()">
                                    <i class="bi bi-trash"></i> Supprimer
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-success" onclick="addFeature()">
                    <i class="bi bi-plus-circle"></i> Ajouter une caractéristique
                </button>
            </div>

            <!-- Statistiques -->
            <div class="mb-4">
                <h5 class="border-bottom pb-2">Statistiques</h5>
                <div id="stats-container">
                    @foreach($content->stats ?? [] as $index => $stat)
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label">Nombre</label>
                                        <input type="text" class="form-control" name="stats[{{ $index }}][number]"
                                               value="{{ $stat['number'] }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Label</label>
                                        <input type="text" class="form-control" name="stats[{{ $index }}][label]"
                                               value="{{ $stat['label'] }}">
                                    </div>
                                </div>
                                <button type="button" class="btn btn-danger btn-sm mt-2" onclick="this.closest('.card').remove()">
                                    <i class="bi bi-trash"></i> Supprimer
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-success" onclick="addStat()">
                    <i class="bi bi-plus-circle"></i> Ajouter une statistique
                </button>
            </div>

            <!-- Images et Logos -->
            <div class="mb-4">
                <h5 class="border-bottom pb-2">Images et Logos</h5>
                <div class="mb-3">
                    <label class="form-label">Logo FEDE principal</label>
                    <input type="file" class="form-control" name="fede_logo">
                    @if(isset($content->fede_logo))
                        <div class="mt-2">
                            <img src="{{ asset($content->fede_logo) }}" class="img-thumbnail" style="height: 100px">
                        </div>
                    @endif
                </div>
                <div class="mb-3">
                    <label class="form-label">Image du professeur</label>
                    <input type="file" class="form-control" name="teacher_image">
                    @if(isset($content->teacher_image))
                        <div class="mt-2">
                            <img src="{{ asset($content->teacher_image) }}" class="img-thumbnail" style="height: 100px">
                        </div>
                    @endif
                </div>
                <div class="mb-3">
                    <label class="form-label">Titre de l'overlay de l'image</label>
                    <input type="text" class="form-control" name="teacher_overlay_title"
                           value="{{ $content->teacher_overlay_title ?? 'Excellence Académique' }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Texte de l'overlay de l'image</label>
                    <input type="text" class="form-control" name="teacher_overlay_text"
                           value="{{ $content->teacher_overlay_text ?? '' }}">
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
let featureCount = {{ count($content->features ?? []) }};
let statCount = {{ count($content->stats ?? []) }};

function addFeature() {
    const container = document.getElementById('features-container');
    const newFeature = `
        <div class="card mb-3">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Titre</label>
                    <input type="text" class="form-control" name="features[${featureCount}][title]">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="features[${featureCount}][description]" rows="2"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Icône SVG</label>
                    <textarea class="form-control" name="features[${featureCount}][icon]" rows="3"></textarea>
                    <div class="form-text">Entrez le code SVG de l'icône</div>
                </div>
                <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.card').remove()">
                    <i class="bi bi-trash"></i> Supprimer
                </button>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', newFeature);
    featureCount++;
}

function addStat() {
    const container = document.getElementById('stats-container');
    const newStat = `
        <div class="card mb-3">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Nombre</label>
                        <input type="text" class="form-control" name="stats[${statCount}][number]">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Label</label>
                        <input type="text" class="form-control" name="stats[${statCount}][label]">
                    </div>
                </div>
                <button type="button" class="btn btn-danger btn-sm mt-2" onclick="this.closest('.card').remove()">
                    <i class="bi bi-trash"></i> Supprimer
                </button>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', newStat);
    statCount++;
}
</script>
@endsection
