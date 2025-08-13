{{-- @extends('layouts.app')

@section('title', 'Bienvenue')

@section('content')
<h1>Bienvenue sur la page d'accueil</h1>



@endsection --}}

@extends('layouts.app')
@section('title', 'Bienvenue')

@section('content')

{{-- Carousel --}}
<div id="carouselAccueil" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="https://images.unsplash.com/photo-1497215728101-856f4ea42174?q=80&w=1470&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="d-block w-100" alt="Salle de réunion moderne" style="height: 600px; object-fit: cover;">
            <div class="carousel-caption d-none d-md-block">
                <h5>Environnement Lumineux</h5>
                <p>Des bureaux baignés de lumière naturelle pour une productivité optimale.</p>
            </div>
        </div>
        <div class="carousel-item">
            <img src="https://plus.unsplash.com/premium_photo-1683120730432-b5ea74bd9047?q=80&w=1470&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="d-block w-100" alt="Bureaux modernes et lumineux" style="height: 600px; object-fit: cover;">
            <div class="carousel-caption d-none d-md-block">
                <h5>Réunions Collaboratives</h5>
                <p>Des espaces conçus pour favoriser l'échange et la créativité.</p>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselAccueil" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Précédent</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselAccueil" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Suivant</span>
    </button>
</div>


{{-- Présentation --}}
<section class="container text-center my-5">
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
