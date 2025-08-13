{{-- @extends('layouts.app')

@section('title', 'Equipe')

@section('content')
<h1>Bienvenue sur la page équipe</h1>

@foreach ($equipe as $employe)
    <div>
        <p><strong>Nom:</strong> {{$employe['nom']}}</p>
        <p><strong>Prénom:</strong> {{$employe['prenom']}}</p>
        <p><strong>Email:</strong> {{$employe['email']}}</p>
        <p><strong>Phone:</strong> {{$employe['phone']}}</p>
        <p><strong>Poste:</strong> {{$posteOptions[$employe['poste']] ?? $employe['poste']}}</p>
        <p><strong>Rôle:</strong> {{$roleOptions[$employe['role']] ?? $employe['role']}}</p>
    </div>
@endforeach

@endsection --}}

@extends('layouts.app')
@section('title', 'Notre équipe')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-4">Notre équipe</h1>
    <div class="row g-4">
        @foreach ($equipe as $employe)
        <div class="col-md-3">
            <div class="card h-100 shadow-sm">
                <img src="https://picsum.photos/300?random={{ $loop->index }}" class="card-img-top" alt="{{ $employe['nom'] }}">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $employe['prenom'] }} {{ $employe['nom'] }}</h5>
                    <p class="text-muted">{{ $posteOptions[$employe['poste']] ?? $employe['poste'] }}</p>
                    <small class="text-secondary">{{ $roleOptions[$employe['role']] ?? $employe['role'] }}</small>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
