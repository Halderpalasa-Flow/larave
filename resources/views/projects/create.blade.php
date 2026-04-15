@extends('layouts.app')

@section('title', 'Ajouter un projet')

@section('content')
    <h1>Ajouter un projet</h1>
    <form action="{{ route('admin.projets.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Titre</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label>Technologies</label>
            <input type="text" name="technologies" class="form-control">
        </div>
        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image_url" class="form-control">
        </div>
        <div class="mb-3">
            <label>Lien démo</label>
            <input type="url" name="lien_demo" class="form-control">
        </div>
        <div class="mb-3">
            <label>Lien code</label>
            <input type="url" name="lien_code" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Enregistrer</button>
    </form>
@endsection