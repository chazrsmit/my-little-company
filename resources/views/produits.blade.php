{{-- @extends('layouts.app')

@section('title', 'Produits')

@section('content')
<h1>Bienvenue sur la page produits</h1>

@foreach ($produits as $produit)
    <div style="border: 1px solid #ccc; padding: 10px; margin: 10px 0;">
        <p><strong>Nom:</strong> {{$produit['nom']}}</p>
        <p><strong>Type:</strong> {{$produit['type']}}</p>
        <p><strong>Descriptif:</strong> {{$produit['descriptif']}}</p>
        <p><strong>Prix:</strong> {{$produit['prix']}}</p>
        <img src={{$produit['img']}} alt="">
    </div>
@endforeach

@endsection --}}

@extends('layouts.app')
@section('title', 'Produits')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-4">Nos produits</h1>
    <div class="row g-4">
        @foreach ($produits as $produit)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ $produit['img'] ?? 'https://picsum.photos/400?random='.$loop->index }}" class="card-img-top" alt="{{ $produit['nom'] }}">
                <div class="card-body">
                    <h5 class="card-title">{{ $produit['nom'] }}</h5>
                    <p class="card-text">{{ $produit['descriptif'] }}</p>
                    <p class="fw-bold text-primary">{{ $produit['prix'] }} €</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
