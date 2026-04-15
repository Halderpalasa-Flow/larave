@extends('layouts.app')

@section('title', 'Modifier projet')

@section('content')
    <h1>Modifier le projet</h1>
    <form action="{{ route('admin.projets.update', $project) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Titre</label>
            <input type="text" name="title" class="form-control" value="{{ $project->title }}" required>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" required>{{ $project->description }}</textarea>
        </div>
        <div class="mb-3">
            <label>Technologies</label>
            <input type="text" name="technologies" class="form-control" value="{{ $project->technologies }}">
        </div>
        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image_url" class="form-control">
        </div>
        <div class="mb-3">
            <label>Lien démo</label>
            <input type="url" name="lien_demo" class="form-control" value="{{ $project->lien_demo }}">
        </div>
        <div class="mb-3">
            <label>Lien code</label>
            <input type="url" name="lien_code" class="form-control" value="{{ $project->lien_code }}">
        </div>
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
    </form>
@endsection