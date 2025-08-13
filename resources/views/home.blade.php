{{-- @extends('layouts.app')

@section('title', 'Bienvenue')

@section('content')
<h1>Bienvenue sur la page d'accueil</h1>



@endsection --}}

@extends('layouts.app')
@section('title', 'Bienvenue')

@section('content')

{{-- Carousel --}}
<div id="homeCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="https://source.unsplash.com/1600x600/?business,office" class="d-block w-100" alt="Entreprise">
            <div class="carousel-caption d-none d-md-block">
                <h5>Bienvenue chez My Little Company</h5>
                <p>Innovation, qualité et proximité.</p>
            </div>
        </div>
        <div class="carousel-item">
            <img src="https://source.unsplash.com/1600x600/?team,work" class="d-block w-100" alt="Équipe">
            <div class="carousel-caption d-none d-md-block">
                <h5>Une équipe dédiée</h5>
                <p>Des experts à votre service.</p>
            </div>
        </div>
    </div>
</div>

{{-- Présentation --}}
<section class="container text-center mb-5">
    <h2 class="mb-4">Qui sommes-nous ?</h2>
    <p class="lead">My Little Company est spécialisée dans le conseil, le développement et la fourniture de solutions innovantes pour les entreprises.</p>
</section>

{{-- Produits --}}
<section class="container mb-5">
    <h2 class="text-center mb-4">Nos Produits</h2>
    <div class="row g-4">
        @foreach ($produits as $produit)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ $produit['img'] }}" class="card-img-top" alt="{{ $produit['nom'] }}">
                <div class="card-body">
                    <h5 class="card-title">{{ $produit['nom'] }}</h5>
                    <p class="card-text">{{ $produit['descriptif'] }}</p>
                    <p class="fw-bold text-primary">{{ $produit['prix'] }} €</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

{{-- Équipe --}}
<section class="bg-light py-5">
    <div class="container">
        <h2 class="text-center mb-4">Notre Équipe</h2>
        <div class="row g-4">
            @foreach ($equipe as $employe)
            <div class="col-md-3">
                <div class="card h-100 shadow-sm">
                    <img src="https://source.unsplash.com/300x300/?portrait,person" class="card-img-top" alt="{{ $employe['nom'] }}">
                    <div class="card-body text-center">
                        <h5>{{ $employe['prenom'] }} {{ $employe['nom'] }}</h5>
                        <p class="text-muted">{{ $posteOptions[$employe['poste']] ?? $employe['poste'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
