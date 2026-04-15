@extends('layouts.app')

@section('title', 'Messages reçus')

@section('content')
    <h1>Messages reçus ({{ $messages->count() }})</h1>
    
    <table class="table">
        <thead>
            <tr><th>Nom</th><th>Email</th><th>Sujet</th><th>Date</th><th>Action</th></tr>
        </thead>
        <tbody>
            @foreach($messages as $message)
            <tr>
                <td>{{ $message->nom }}</td>
                <td>{{ $message->email }}</td>
                <td>{{ $message->sujet }}</td>
                <td>{{ $message->created_at->format('d/m/Y') }}</td>
                <td>
                    <button class="btn btn-sm btn-info" onclick="alert('Message: {{ $message->message }}')">Voir</button>
                    <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection