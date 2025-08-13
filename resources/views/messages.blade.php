{{-- @extends('layouts.back')

@section('title', 'Ajouter un produit')

@section('content')
<h1>Messages</h1>


@foreach ($messages as $message)
    <div style="border: 1px solid #ccc; padding: 10px; margin: 10px 0;">
        <p><strong>Nom:</strong> {{$message['nom']}}</p>
        <p><strong>Prenom:</strong> {{$message['prenom']}}</p>
        <p><strong>Sujet:</strong> {{$message['sujet']}}</p>
        <p><strong>Message:</strong> {{$message['message']}}</p>
        <form action={{route('destroyMessage', $message->id)}} method="POST" style="display: inline;">
            @csrf
            @method('DELETE')
            <input type="submit" value="Delete" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce message?')">
        </form>
    </div>
@endforeach

@endsection --}}

@extends('layouts.back')
@section('title', 'Backend - Messages')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Messages reçus</h1>

    <div class="list-group">
        @foreach ($messages as $message)
        <div class="list-group-item">
            <h5 class="mb-1">{{ $message['prenom'] }} {{ $message['nom'] }}</h5>
            <p class="mb-1"><strong>Sujet :</strong> {{ $message['sujet'] }}</p>
            <p>{{ $message['message'] }}</p>
            <form action="{{ route('destroyMessage', $message->id) }}" method="POST" class="mt-2">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce message ?')">Supprimer</button>
            </form>
        </div>
        @endforeach
    </div>
</div>
@endsection
