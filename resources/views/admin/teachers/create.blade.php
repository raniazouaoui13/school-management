@extends('layouts.dashboard')

@section('title', 'Ajouter un enseignant')
@section('sidebar')
    <a href="{{ route('admin.dashboard') }}">
        <i class="bi bi-speedometer2"></i> Dashboard Admin
    </a>
    
    <a href="{{ route('teachers.index') }}">
        <i class="bi bi-person-badge-fill"></i> Enseignants
    </a>
@endsection



@section('content')

<h4 class="mb-4">Ajouter un enseignant</h4>

<div class="card shadow-sm p-4">
<form action="{{ route('teachers.store') }}" method="POST">
    @csrf

    <div class="row g-3">

        <div class="mb-3">
    <label>Prénom</label>
    <input type="text" name="name" class="form-control" required>
</div>

<div class="mb-3">
    <label>Nom</label>
    <input type="text" name="surname" class="form-control" required>
</div>

<div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
    <label>Téléphone</label>
    <input type="text" name="phone" class="form-control">
</div>

<div class="mb-3">
    <label>Matière enseignée</label>
    <input type="text" name="subject" class="form-control">
</div>

<div class="mb-3">
    <label>Classe (optionnel)</label>
    <input type="text" name="class" class="form-control">
</div>



    </div>

    <button class="btn btn-success w-100 mt-4">Enregistrer</button>
</form>
</div>

@endsection
