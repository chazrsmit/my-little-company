{{-- @extends('layouts.app')

@section('title', 'Backend')

@section('content')
<h1>Page contact</h1>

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

@endsection --}}

@extends('layouts.app')
@section('title', 'Contactez-nous')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-4">Contactez-nous</h1>

    <div class="row g-5">
        <div class="col-md-6">
            <img src="https://picsum.photos/600/400?business" class="img-fluid rounded shadow-sm" alt="Notre entreprise">
        </div>
        <div class="col-md-6">
            <form action="{{ route('addMessage') }}" method="POST" class="p-4 border rounded shadow-sm bg-light">
                @csrf
                <div class="mb-3">
                    <label for="nom" class="form-label">Nom</label>
                    <input type="text" name="nom" id="nom" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="prenom" class="form-label">Prénom</label>
                    <input type="text" name="prenom" id="prenom" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Téléphone</label>
                    <input type="text" name="phone" id="phone" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="sujet" class="form-label">Sujet</label>
                    <input type="text" name="sujet" id="sujet" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label">Message</label>
                    <textarea name="message" id="message" rows="4" class="form-control"></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100">Envoyer</button>
            </form>
        </div>
    </div>
</div>
@endsection
