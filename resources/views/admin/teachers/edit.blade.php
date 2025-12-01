@extends('layouts.dashboard')

@section('title', 'Modifier enseignant')
@section('sidebar')
    <a href="{{ route('admin.dashboard') }}">
        <i class="bi bi-speedometer2"></i> Dashboard Admin
    </a>
    
    <a href="{{ route('teachers.index') }}">
        <i class="bi bi-person-badge-fill"></i> Enseignants
    </a>
@endsection

@section('content')

<h4 class="mb-4">Modifier enseignant</h4>

<div class="card shadow-sm p-4">
<form action="{{ route('teachers.update', $teacher) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="row g-3">

        <div class="mb-3">
            <label>Prénom</label>
            <input type="text" name="name" class="form-control" value="{{ $teacher->name }}" required>
        </div>

        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="surname" class="form-control" value="{{ $teacher->surname }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ $teacher->email }}" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Téléphone</label>
            <input type="text" name="phone" class="form-control" value="{{ $teacher->phone }}">
        </div>

        <div class="col-md-12">
            <label class="form-label">Matière enseignée</label>
            <input type="text" name="subject" class="form-control" value="{{ $teacher->subject }}">
        </div>

        <div class="mb-3">
            <label>Classe enseignée</label>
            <input type="text" name="class" class="form-control" value="{{ $teacher->class }}" required>
        </div>
    </div>

    <button class="btn btn-primary w-100 mt-4">Mettre à jour</button>
</form>
</div>

@endsection
