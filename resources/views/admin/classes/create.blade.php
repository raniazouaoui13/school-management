@extends('layouts.dashboard')

@section('title', 'Ajouter une Classe')

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}">
        <i class="bi bi-speedometer2"></i> Dashboard Admin
    </a>
    <a href="{{ route('classes.index') }}">Liste des classes</a>
    <a href="{{ route('classes.create') }}">Ajouter une classe</a>
@endsection

@section('content')
<div class="container" style="max-width: 600px;">
    
    <h3 class="mb-4 fw-bold">Créer une nouvelle classe</h3>

    <div class="card shadow-sm p-4">

        <form action="{{ route('classes.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nom de la classe</label>
                <input type="text" name="name" class="form-control"
                       placeholder="Ex : 3ème B" required>
            </div>

            <button class="btn btn-primary w-100">
                <i class="bi bi-check-circle"></i> Enregistrer
            </button>

        </form>

    </div>

</div>
@endsection
