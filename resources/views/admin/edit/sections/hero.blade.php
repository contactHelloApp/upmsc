@extends('layouts.admin')

@section('title', 'Modifier la section Hero')

@section('content')
<form action="{{ route('admin.sections.hero.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="card">
        <div class="card-body">
            <div class="mb-4">
                <label class="form-label">Titre principal</label>
                <input type="text" class="form-control" name="title" value="{{ $content->title ?? 'UPMSC Bamako' }}">
            </div>

            <div class="mb-4">
                <label class="form-label">Sous-titre</label>
                <input type="text" class="form-control" name="subtitle" value="{{ $content->subtitle ?? 'L\'excellence académique au cœur du Mali' }}">
            </div>

            <div class="mb-4">
                <label class="form-label">Texte du bouton</label>
                <input type="text" class="form-control" name="button_text" value="{{ $content->button_text ?? 'Découvrir nos programmes' }}">
            </div>

            <div class="mb-4">
                <label class="form-label">Images du slider</label>
                <div class="hero-images-container">
                    @foreach($content->slides ?? [] as $index => $slide)
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ asset($slide) }}" class="img-thumbnail" style="height: 100px">
                                    <div class="flex-grow-1">
                                        <input type="file" class="form-control" name="slides[]">
                                        <div class="form-text">Image actuelle : {{ basename($slide) }}</div>
                                    </div>
                                    <button type="button" class="btn btn-danger" onclick="this.closest('.card').remove()">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-success" onclick="addSlide()">
                    <i class="bi bi-plus-circle"></i> Ajouter une image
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
function addSlide() {
    const container = document.querySelector('.hero-images-container');
    const newSlide = `
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <div class="flex-grow-1">
                        <input type="file" class="form-control" name="slides[]">
                    </div>
                    <button type="button" class="btn btn-danger" onclick="this.closest('.card').remove()">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', newSlide);
}
</script>
@endsection
