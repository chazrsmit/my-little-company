@extends('layouts.app')

@section('title', 'Backend')

@section('content')
<h1>Backend</h1>

{{-- Display success message --}}
@if(session('success'))
    <div style="color: green; margin-bottom: 20px;">
        {{ session('success') }}
    </div>
@endif

{{-- Display validation errors --}}
@if($errors->any())
    <div style="color: red; margin-bottom: 20px;">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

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

<hr>

{{-- Un form pour ajouter les employés --}}
<h2>Ajouter un nouvel employé</h2>
<form action={{route('add')}} method="POST">
    @csrf
    <label for="nom">Nom *</label><br>
    <input type="text" name="nom" id="nom" value="{{ old('nom') }}" required><br><br>
    
    <label for="prenom">Prénom *</label><br>
    <input type="text" name="prenom" id="prenom" value="{{ old('prenom') }}" required><br><br>
    
    <label for="email">Email *</label><br>
    <input type="email" name="email" id="email" value="{{ old('email') }}" required><br><br>
    
    <label for="phone">Phone *</label><br>
    <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required><br><br>

    <label for="phone">Salaire *</label><br>
    <input type="text" name="salaire" id="salaire" value="{{ old('salaire') }}" required><br><br>
    
    <label for="poste">Poste *</label><br>
    <select name="poste" id="poste" required>
        <option value="">-- Sélectionnez un poste --</option>
        @foreach($posteOptions as $value => $label)
            <option value="{{ $value }}" {{ old('poste') == $value ? 'selected' : '' }}>
                {{ $label }}
            </option>
        @endforeach
    </select><br><br>
    
    <label for="role">Rôle *</label><br>
    <select name="role" id="role" required>
        <option value="">-- Sélectionnez un rôle --</option>
        @foreach($roleOptions as $value => $label)
            <option value="{{ $value }}" {{ old('role') == $value ? 'selected' : '' }}>
                {{ $label }}
            </option>
        @endforeach
    </select><br><br>
    
    <input type="submit" value="Ajouter l'employé">
</form>

@endsection