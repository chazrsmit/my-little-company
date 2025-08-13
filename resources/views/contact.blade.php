@extends('layouts.app')

@section('title', 'Backend')

@section('content')
<h1>Page contact</h1>

{{-- Un form pour envoyer un message --}}
<form action={{route('addMessage')}} method="POST">
    @csrf
    <label for="nom">Nom</label><br>
    <input type="text" name="nom" id="nom" ><br><br>
    
    <label for="prenom">Prénom</label><br>
    <input type="text" name="prenom" id="prenom"><br><br>
    
    <label for="email">Email</label><br>
    <input type="email" name="email" id="email"><br><br>
    
    <label for="phone">Phone</label><br>
    <input type="text" name="phone" id="phone"><br><br>

    <label for="sujet">Sujet</label><br>
    <input type="text" name="sujet" id="sujet"><br><br>
    
    <label for="message">Message</label><br>
    <textarea name="messae" id="" cols="30" rows="10"></textarea><br><br>

    <input type="submit" value="Envoyer le message">
</form>

@endsection