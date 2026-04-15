@extends('layouts.app')

@section('title', $project->title)

@section('content')
    <h1>{{ $project->title }}</h1>
    <p>{{ $project->description }}</p>
    <p><strong>Technologies:</strong> {{ $project->technologies }}</p>
    @if($project->lien_demo)
        <a href="{{ $project->lien_demo }}" class="btn btn-primary">Voir la démo</a>
    @endif
    @if($project->lien_code)
        <a href="{{ $project->lien_code }}" class="btn btn-secondary">Voir le code</a>
    @endif
    <a href="{{ route('home') }}" class="btn btn-link">Retour</a>
@endsection