{{-- @extends('layouts.back')

@section('title', 'Backend')

@section('content')
<h1>Listing employés</h1>

@foreach ($equipe as $employe)
    <div style="border: 1px solid #ccc; padding: 10px; margin: 10px 0;">
        <p><strong>Nom:</strong> {{$employe['nom']}}</p>
        <p><strong>Prénom:</strong> {{$employe['prenom']}}</p>
        <p><strong>Email:</strong> {{$employe['email']}}</p>
        <p><strong>Phone:</strong> {{$employe['phone']}}</p>
        <p><strong>Poste:</strong> {{$posteOptions[$employe['poste']] ?? $employe['poste']}}</p>
        <p><strong>Rôle:</strong> {{$roleOptions[$employe['role']] ?? $employe['role']}}</p>
        <form action={{route('destroy', $employe->id)}} method="POST" style="display: inline;">
            @csrf
            @method('DELETE')
            <input type="submit" value="Delete" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet employé?')">
        </form>
    </div>
@endforeach

<a href={{route('form')}}>
    <button>Ajouter un nouvel employé</button>
</a>

@endsection --}}

@extends('layouts.back')
@section('title', 'Backend - Employés')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Listing des employés</h1>
    <a href="{{ route('form') }}" class="btn btn-success mb-3">Ajouter un nouvel employé</a>

    <div class="row g-3">
        @foreach ($equipe as $employe)
        <div class="col-md-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5>{{ $employe['prenom'] }} {{ $employe['nom'] }}</h5>
                    <p class="text-muted">{{ $posteOptions[$employe['poste']] ?? $employe['poste'] }}</p>
                    <p>Email : {{ $employe['email'] }}</p>
                    <p>Téléphone : {{ $employe['phone'] }}</p>
                    <form action="{{ route('destroy', $employe->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cet employé ?')">Supprimer</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
