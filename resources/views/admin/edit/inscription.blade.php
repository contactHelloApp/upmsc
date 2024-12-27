@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Modifier la page Inscription</h1>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Retour</a>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Documents requis pour l'inscription</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.sections.inscription.documents.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div id="documents-list">
                    @foreach($sections['inscription']->content['documents'] ?? [] as $index => $document)
                    <div class="mb-3 document-item">
                        <div class="input-group">
                            <input type="text" class="form-control" name="documents[]"
                                value="{{ $document }}" placeholder="Document requis">
                            <button type="button" class="btn btn-danger remove-document">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-secondary mb-3" id="add-document">
                    <i class="bi bi-plus-circle"></i> Ajouter un document
                </button>
                <button type="submit" class="btn btn-primary">Enregistrer la liste</button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('add-document').addEventListener('click', function() {
    const documentsList = document.getElementById('documents-list');
    const newItem = document.createElement('div');
    newItem.className = 'mb-3 document-item';
    newItem.innerHTML = `
        <div class="input-group">
            <input type="text" class="form-control" name="documents[]" placeholder="Document requis">
            <button type="button" class="btn btn-danger remove-document">
                <i class="bi bi-trash"></i>
            </button>
        </div>
    `;
    documentsList.appendChild(newItem);
});

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-document') || e.target.closest('.remove-document')) {
        e.target.closest('.document-item').remove();
    }
});
</script>
@endpush
@endsection
