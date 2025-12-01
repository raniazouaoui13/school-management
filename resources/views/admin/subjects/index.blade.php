@extends('layouts.dashboard')

@section('title', 'Liste des matières')

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}">
        <i class="bi bi-speedometer2"></i> Dashboard Admin
    </a>
    <a href="{{ route('subjects.index') }}">Liste des matières</a>
    <a href="{{ route('subjects.create') }}">Ajouter une matière</a>
@endsection

@section('content')

<h3 class="fw-bold mb-3">Liste des matières</h3>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<a href="{{ route('subjects.create') }}" class="btn btn-primary mb-3">
    <i class="bi bi-plus-circle"></i> Nouvelle Matière
</a>

<div class="card shadow-sm">
    <table class="table table-hover mb-0">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Matière</th>
                <th>Code</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($subjects as $subject)
            <tr>
                <td>{{ $subject->id }}</td>
                <td>{{ $subject->name }}</td>
                <td>{{ $subject->code }}</td>
                <td>
                    <a href="{{ route('subjects.edit', $subject->id) }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('subjects.destroy', $subject->id) }}"
                          method="POST" style="display:inline-block;"
                          onsubmit="return confirm('Supprimer ?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>
</div>

@endsection
