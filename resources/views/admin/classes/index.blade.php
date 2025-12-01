@extends('layouts.dashboard')

@section('title', 'Gestion des Classes')

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}">
        <i class="bi bi-speedometer2"></i> Dashboard Admin
    </a>
    <a href="{{ route('classes.index') }}">Liste des classes</a>
    <a href="{{ route('classes.create') }}">Ajouter une classe</a>
@endsection

@section('content')
<div class="container">

    <h3 class="mb-4 fw-bold">Liste des Classes</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('classes.create') }}" class="btn btn-primary mb-3">
        <i class="bi bi-plus-circle"></i> Nouvelle Classe
    </a>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Professeur</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($classes as $class)
                        <tr>
                            <td>{{ $class->id }}</td>
                            <td>{{ $class->name }}</td>
                            <td>{{ $class->teacher->name ?? '—' }}</td>

                            <td>
                                <a href="{{ route('classes.edit', $class->id) }}"
                                   class="btn btn-sm btn-warning">
                                   <i class="bi bi-pencil-square"></i> Modifier
                                </a>

                                <form action="{{ route('classes.destroy', $class->id) }}" method="POST"
                                      style="display:inline-block;"
                                      onsubmit="return confirm('Supprimer cette classe ?')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i> Supprimer
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>

        </div>
    </div>

</div>
@endsection
