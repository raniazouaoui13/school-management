@extends('layouts.dashboard')

@section('title', 'Modifier une matière')

@section('sidebar')
<a href="{{ route('admin.dashboard') }}">
        <i class="bi bi-speedometer2"></i> Dashboard Admin
    </a>
    <a href="{{ route('subjects.index') }}">Liste des matières</a>
    <a href="{{ route('subjects.create') }}">Ajouter une matière</a>
@endsection

@section('content')

<h3 class="fw-bold mb-4">Modifier : {{ $subject->name }}</h3>

<div class="card shadow-sm p-4" style="max-width:600px">

    <form action="{{ route('subjects.update', $subject->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="name" class="form-control" value="{{ $subject->name }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Code</label>
            <input type="text" name="code" class="form-control" value="{{ $subject->code }}" required>
        </div>

        <button class="btn btn-warning w-100">Mettre à jour</button>
    </form>

</div>

@endsection
