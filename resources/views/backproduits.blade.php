@extends('layouts.back')

@section('title', 'Backend')

@section('content')
<h1>Listing produits</h1>

{{-- Listing de tous les employés --}}
@foreach ($produits as $produit)
    <div style="border: 1px solid #ccc; padding: 10px; margin: 10px 0;">
        <p><strong>Nom:</strong> {{$produit['nom']}}</p>
        <p><strong>Type:</strong> {{$produit['type']}}</p>
        <p><strong>Descriptif:</strong> {{$produit['descriptif']}}</p>
        <p><strong>Prix:</strong> {{$produit['prix']}}</p>
        <img src={{$produit['img']}} alt="">
        <form action={{route('destroyProduit', $produit->id)}} method="POST" style="display: inline;">
            @csrf
            @method('DELETE')
            <input type="submit" value="Delete" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit?')">
        </form>
    </div>
@endforeach

<a href={{route('produitform')}}>
    <button>Ajouter un nouveau produit</button>
</a>

@endsection