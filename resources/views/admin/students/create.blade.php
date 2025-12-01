@extends('layouts.dashboard')

@section('title', 'Ajouter un élève')
@section('sidebar')
    <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard Admin</a>
    <a href="{{ route('students.index') }}"><i class="bi bi-people-fill"></i> Élèves</a>
@endsection

@section('content')

<h4 class="mb-3">Ajouter un élève</h4>

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Veuillez corriger les erreurs suivantes :</strong>
        <ul class="mt-2 mb-0">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('students.store') }}" method="POST">
    @csrf

    <div class="row">

        <!-- Nom -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="last_name" class="form-control" required value="{{ old('last_name') }}">
        </div>

        <!-- Prénom -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Prénom</label>
            <input type="text" name="first_name" class="form-control" required value="{{ old('first_name') }}">
        </div>

        <!-- Email -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
        </div>

        <!-- Téléphone -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Téléphone</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
        </div>

        <!-- Sexe -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Sexe</label>
            <select name="gender" class="form-select" required>
                <option value="">-- Choisir --</option>
                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Homme</option>
                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Femme</option>
            </select>
        </div>

        <!-- Classe -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Classe</label>
            <select name="class_id" class="form-select" required>
                <option value="">-- Choisir --</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}"
                        {{ old('class_id') == $class->id ? 'selected' : '' }}>
                        {{ $class->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Date de naissance -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Date de naissance</label>
            <input type="date" name="birth_date" class="form-control"
                   required value="{{ old('birth_date') }}">
        </div>

    </div>

    <button class="btn btn-primary mt-2">Enregistrer</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary mt-2">Annuler</a>

</form>

@endsection
