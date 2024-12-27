@extends('layouts.admin')

@section('title', 'Modifier la section Programmes')

@section('content')
<form action="{{ route('admin.sections.programmes.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="card mb-4">
        <div class="card-body">
            <div class="mb-4">
                <label class="form-label">Titre de la section</label>
                <input type="text" class="form-control" name="title" value="{{ $content->title ?? 'Nos Programmes' }}">
            </div>

            <!-- Licences -->
            <div class="mb-4">
                <h5 class="border-bottom pb-2">Licences</h5>
                <div id="licences-container">
                    @foreach($content->licences ?? [] as $index => $licence)
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Titre</label>
                                    <input type="text" class="form-control" name="licences[{{ $index }}][title]" value="{{ $licence['title'] }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Sous-titre</label>
                                    <input type="text" class="form-control" name="licences[{{ $index }}][subtitle]" value="{{ $licence['subtitle'] }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control" name="licences[{{ $index }}][description]" rows="3">{{ $licence['description'] }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Image de fond</label>
                                    <input type="file" class="form-control" name="licences[{{ $index }}][image]">
                                    @if(isset($licence['image']))
                                        <div class="mt-2">
                                            <img src="{{ asset($licence['image']) }}" class="img-thumbnail" style="height: 100px">
                                        </div>
                                    @endif
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Lien "En savoir plus"</label>
                                    <input type="text" class="form-control" name="licences[{{ $index }}][link]" value="{{ $licence['link'] }}">
                                </div>
                                <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.card').remove()">
                                    <i class="bi bi-trash"></i> Supprimer
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-success" onclick="addLicence()">
                    <i class="bi bi-plus-circle"></i> Ajouter une licence
                </button>
            </div>

            <!-- Masters -->
            <div class="mb-4">
                <h5 class="border-bottom pb-2">Masters</h5>
                <div id="masters-container">
                    @foreach($content->masters ?? [] as $index => $master)
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Titre</label>
                                    <input type="text" class="form-control" name="masters[{{ $index }}][title]" value="{{ $master['title'] }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Sous-titre</label>
                                    <input type="text" class="form-control" name="masters[{{ $index }}][subtitle]" value="{{ $master['subtitle'] }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control" name="masters[{{ $index }}][description]" rows="3">{{ $master['description'] }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Image de fond</label>
                                    <input type="file" class="form-control" name="masters[{{ $index }}][image]">
                                    @if(isset($master['image']))
                                        <div class="mt-2">
                                            <img src="{{ asset($master['image']) }}" class="img-thumbnail" style="height: 100px">
                                        </div>
                                    @endif
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Lien "En savoir plus"</label>
                                    <input type="text" class="form-control" name="masters[{{ $index }}][link]" value="{{ $master['link'] }}">
                                </div>
                                <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.card').remove()">
                                    <i class="bi bi-trash"></i> Supprimer
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-success" onclick="addMaster()">
                    <i class="bi bi-plus-circle"></i> Ajouter un master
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
let licenceCount = {{ count($content->licences ?? []) }};
let masterCount = {{ count($content->masters ?? []) }};

function addLicence() {
    const container = document.getElementById('licences-container');
    const newLicence = `
        <div class="card mb-3">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Titre</label>
                    <input type="text" class="form-control" name="licences[${licenceCount}][title]">
                </div>
                <div class="mb-3">
                    <label class="form-label">Sous-titre</label>
                    <input type="text" class="form-control" name="licences[${licenceCount}][subtitle]">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="licences[${licenceCount}][description]" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Image de fond</label>
                    <input type="file" class="form-control" name="licences[${licenceCount}][image]">
                </div>
                <div class="mb-3">
                    <label class="form-label">Lien "En savoir plus"</label>
                    <input type="text" class="form-control" name="licences[${licenceCount}][link]">
                </div>
                <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.card').remove()">
                    <i class="bi bi-trash"></i> Supprimer
                </button>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', newLicence);
    licenceCount++;
}

function addMaster() {
    const container = document.getElementById('masters-container');
    const newMaster = `
        <div class="card mb-3">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Titre</label>
                    <input type="text" class="form-control" name="masters[${masterCount}][title]">
                </div>
                <div class="mb-3">
                    <label class="form-label">Sous-titre</label>
                    <input type="text" class="form-control" name="masters[${masterCount}][subtitle]">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="masters[${masterCount}][description]" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Image de fond</label>
                    <input type="file" class="form-control" name="masters[${masterCount}][image]">
                </div>
                <div class="mb-3">
                    <label class="form-label">Lien "En savoir plus"</label>
                    <input type="text" class="form-control" name="masters[${masterCount}][link]">
                </div>
                <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.card').remove()">
                    <i class="bi bi-trash"></i> Supprimer
                </button>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', newMaster);
    masterCount++;
}
</script>
@endsection
