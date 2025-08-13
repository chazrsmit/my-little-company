@extends('layouts.back')

@section('title', 'Backend')

@section('content')
<h1>Listing employés</h1>

{{-- @if(session('success'))
    <div style="color: green; margin-bottom: 20px;">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div style="color: red; margin-bottom: 20px;">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif --}}

{{-- Listing de tous les employés --}}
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

@endsection