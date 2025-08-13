{{-- @extends('layouts.back')

@section('title', 'Backend')

@section('content')
<h1>Listing produits</h1>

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

@endsection --}}

@extends('layouts.back')
@section('title', 'Backend - Produits')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Listing des produits</h1>
    <a href="{{ route('produitform') }}" class="btn btn-success mb-3">Ajouter un nouveau produit</a>

    <div class="row g-3">
        @foreach ($produits as $produit)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ $produit['img'] ?? 'https://picsum.photos/400?random='.$loop->index }}" class="card-img-top">
                <div class="card-body">
                    <h5>{{ $produit['nom'] }}</h5>
                    <p>{{ $produit['descriptif'] }}</p>
                    <p class="fw-bold text-primary">{{ $produit['prix'] }} €</p>
                    <form action="{{ route('destroyProduit', $produit->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce produit ?')">Supprimer</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
