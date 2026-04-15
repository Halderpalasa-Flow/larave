@extends('layouts.app')

@section('title', 'Admin - Projets')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h1>Gestion des projets</h1>
        <a href="{{ route('admin.projets.create') }}" class="btn btn-success">+ Nouveau projet</a>
    </div>

    <table class="table">
        <thead>
            <tr><th>Titre</th><th>Technologies</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @foreach($projects as $project)
            <tr>
                <td>{{ $project->title }}</td>
                <td>{{ $project->technologies }}</td>
                <td>
                    <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-info">Voir</a>
                    <a href="{{ route('admin.projets.edit', $project) }}" class="btn btn-sm btn-warning">Modifier</a>
                    <form action="{{ route('admin.projets.destroy', $project) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ?')">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection