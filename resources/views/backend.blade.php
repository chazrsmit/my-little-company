@extends('layouts.app')

@section('title', 'Backend')

@section('content')
<h1>Backend</h1>

{{-- Listing de tous les employés --}}
@foreach ($employes as $employe)
    <p>{{$employe['nom']}}</p>
    <p>{{$employe['prenom']}}</p>
    <form action={{route('destroy', $employe->id)}} method="POST">
        @csrf
        @method('DELETE')
        <input type="submit" value="Delete">
    </form>
@endforeach

{{-- Un form pour ajouter les employés --}}
<form action={{route('add')}} method="POST">
    @csrf
    <label for="nom">Nom</label><br>
    <input type="text" name="nom" id="nom"><br>
    <label for="nom">Prénom</label><br>
    <input type="text" name="prenom" id="prenom"><br>
    <label for="email">Email</label><br>
    <input type="email" name="email" id="email"><br>
    <label for="phone">Phone</label><br>
    <input type="text" name="phone" id="phone"><br>
    <label for="classe">Poste</label><br>
    <input type="text" name="poste" id="poste"><br>
    <label for="classe">Rôle</label><br>
    <input type="text" name="role" id="role"><br>
    <input type="submit" value="Envoyer">
</form>

@endsection