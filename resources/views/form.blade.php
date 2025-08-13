{{-- @extends('layouts.app')

@section('title', 'Backend')

@section('content')
<h1>Backend</h1>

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

@endsection --}}

@extends('layouts.back')
@section('title', 'Ajouter un employé')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Ajouter un employé</h1>
    <form action="{{ route('add') }}" method="POST" class="p-4 border rounded bg-light shadow-sm">
        @csrf
        <div class="mb-3">
            <label for="nom" class="form-label">Nom *</label>
            <input type="text" name="nom" id="nom" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom *</label>
            <input type="text" name="prenom" id="prenom" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email *</label>
            <input type="email" name="email" id="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="phone" class="form-label">Téléphone *</label>
            <input type="text" name="phone" id="phone" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="salaire" class="form-label">Salaire *</label>
            <input type="text" name="salaire" id="salaire" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="poste" class="form-label">Poste *</label>
            <select name="poste" id="poste" class="form-select" required>
                <option value="">-- Sélectionnez --</option>
                @foreach($posteOptions as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="role" class="form-label">Rôle *</label>
            <select name="role" id="role" class="form-select" required>
                <option value="">-- Sélectionnez --</option>
                @foreach($roleOptions as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary w-100">Ajouter</button>
    </form>
</div>
@endsection
