@extends('layouts.admin')

@section('content')
    <div class="container">
        <h2>Gestion des présentations</h2>
        <a href="{{ route('admin.presentation.create') }}" class="btn btn-primary">Ajouter</a>

        <table class="table">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($presentations as $presentation)
                    <tr>
                        <td>{{ $presentation->title }}</td>
                        <td>{{ $presentation->description }}</td>
                        <td>
                            <a href="{{ route('admin.presentation.edit', $presentation) }}" class="btn btn-sm btn-warning">Modifier</a>
                            <form action="{{ route('admin.presentation.destroy', $presentation) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
