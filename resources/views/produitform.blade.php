{{-- @extends('layouts.back')

@section('title', 'Ajouter un produit')

@section('content')
<h1>Ajouter un nouveau produit</h1>

<h2>Ajouter un nouveau produit</h2>
<form action={{route('addProduit')}} method="POST">
    @csrf
    <label for="nom">Nom *</label><br>
    <input type="text" name="nom" id="nom" required><br><br>
    
    <label for="type">Type *</label><br>
    <input type="text" name="type" id="type" required><br><br>
    
    <label for="desc">Descriptif </label><br>
    <input type="text" name="desc" id="desc" ><br><br>
    
    <label for="prix">Prix </label><br>
    <input type="text" name="prix" id="prix" ><br><br>

    <label for="img">Image</label><br>
    <input type="text" name="img" id="img"><br><br>
    
    <input type="submit" value="Ajouter le produit">
</form>

@endsection --}}

@extends('layouts.back')
@section('title', 'Ajouter un produit')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Ajouter un produit</h1>
    <form action="{{ route('addProduit') }}" method="POST" class="p-4 border rounded bg-light shadow-sm">
        @csrf
        <div class="mb-3">
            <label for="nom" class="form-label">Nom *</label>
            <input type="text" name="nom" id="nom" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="type" class="form-label">Type *</label>
            <input type="text" name="type" id="type" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="desc" class="form-label">Descriptif</label>
            <input type="text" name="desc" id="desc" class="form-control">
        </div>
        <div class="mb-3">
            <label for="prix" class="form-label">Prix</label>
            <input type="text" name="prix" id="prix" class="form-control">
        </div>
        <div class="mb-3">
            <label for="img" class="form-label">Image (URL)</label>
            <input type="text" name="img" id="img" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary w-100">Ajouter</button>
    </form>
</div>
@endsection
