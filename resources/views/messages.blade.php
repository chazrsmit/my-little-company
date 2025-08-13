@extends('layouts.back')

@section('title', 'Ajouter un produit')

@section('content')
<h1>Messages</h1>

{{-- Listing des messages reçus --}}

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

@endsection