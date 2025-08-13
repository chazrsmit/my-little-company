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