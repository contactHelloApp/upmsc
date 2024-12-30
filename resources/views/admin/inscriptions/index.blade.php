@extends('layouts.admin')

@section('title', 'Gestion des inscriptions')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Gestion des inscriptions</h1>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Formation</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($inscriptions as $inscription)
                        <tr>
                            <td>{{ $inscription->created_at->format('d/m/Y') }}</td>
                            <td>{{ $inscription->nom }}</td>
                            <td>{{ $inscription->prenom }}</td>
                            <td>{{ ucfirst($inscription->cycle) }} - {{ $inscription->filiere }}</td>
                            <td>
                                <span class="badge bg-{{ $inscription->statut === 'en_attente' ? 'warning' : ($inscription->statut === 'acceptee' ? 'success' : 'danger') }}">
                                    {{ ucfirst($inscription->statut) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.inscriptions.show', $inscription) }}"
                                   class="btn btn-sm btn-primary">
                                    Voir détails
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $inscriptions->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
