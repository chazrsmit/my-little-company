@extends('layouts.app')

@section('title', 'Equipe')

@section('content')
<h1>Bienvenue sur la page équipe</h1>

{{-- Listing de tous les employés --}}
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

@endsection