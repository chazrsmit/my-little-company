@extends('layouts.back')

@section('title', 'Ajouter un produit')

@section('content')
<h1>Ajouter un nouveau produit</h1>

{{-- Un form pour ajouter les produits --}}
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

@endsection