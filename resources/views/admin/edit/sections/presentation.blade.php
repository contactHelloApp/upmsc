@extends('layouts.admin')

@section('title', 'Modifier la section Présentation')

@section('content')
<form action="{{ route('admin.sections.presentation.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="card mb-4">
        <div class="card-body">
            <div class="mb-4">
                <label class="form-label">Titre de la section</label>
                <input type="text" class="form-control" name="title" value="{{ $content->title ?? 'Notre Mission' }}">
            </div>

            <div class="mb-4">
                <label class="form-label">Description principale</label>
                <textarea class="form-control" name="description" rows="4">{{ $content->description ?? '' }}</textarea>
            </div>

            <div class="mb-4">
                <label class="form-label">Image du campus</label>
                <input type="file" class="form-control" name="mission_image">
                @if(isset($content->mission_image))
                    <div class="mt-2">
                        <img src="{{ asset($content->mission_image) }}" class="img-thumbnail" style="height: 100px">
                    </div>
                @endif
            </div>

            <div class="mb-4">
                <label class="form-label">Cartes de mission</label>
                <div id="mission-cards">
                    @foreach($content->mission_cards ?? [] as $index => $card)
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Titre</label>
                                    <input type="text" class="form-control" name="mission_cards[{{ $index }}][title]" value="{{ $card['title'] }}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control" name="mission_cards[{{ $index }}][description]" rows="3">{{ $card['description'] }}</textarea>
                                </div>
                                <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.card').remove()">
                                    <i class="bi bi-trash"></i> Supprimer
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-success" onclick="addMissionCard()">
                    <i class="bi bi-plus-circle"></i> Ajouter une carte
                </button>
            </div>

            <div class="mb-4">
                <label class="form-label">Statistiques</label>
                <div id="stats-container">
                    @foreach($content->stats ?? [] as $index => $stat)
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label">Nombre</label>
                                        <input type="number" class="form-control" name="stats[{{ $index }}][number]" value="{{ $stat['number'] }}">
                                    </div>
                                    <div class="col-md-8">
                                        <label class="form-label">Label</label>
                                        <input type="text" class="form-control" name="stats[{{ $index }}][label]" value="{{ $stat['label'] }}">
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
let missionCardCount = {{ count($content->mission_cards ?? []) }};
let statCount = {{ count($content->stats ?? []) }};

function addMissionCard() {
    const container = document.getElementById('mission-cards');
    const newCard = `
        <div class="card mb-3">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Titre</label>
                    <input type="text" class="form-control" name="mission_cards[${missionCardCount}][title]">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="mission_cards[${missionCardCount}][description]" rows="3"></textarea>
                </div>
                <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.card').remove()">
                    <i class="bi bi-trash"></i> Supprimer
                </button>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', newCard);
    missionCardCount++;
}

function addStat() {
    const container = document.getElementById('stats-container');
    const newStat = `
        <div class="card mb-3">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label">Nombre</label>
                        <input type="number" class="form-control" name="stats[${statCount}][number]">
                    </div>
                    <div class="col-md-8">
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
