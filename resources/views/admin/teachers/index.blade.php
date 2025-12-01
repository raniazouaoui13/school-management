@extends('layouts.dashboard')

@section('title', 'Gestion des enseignants')
@section('sidebar')
    <a href="{{ route('admin.dashboard') }}">
        <i class="bi bi-speedometer2"></i> Dashboard Admin
    </a>
    
    <a href="{{ route('teachers.index') }}">
        <i class="bi bi-person-badge-fill"></i> Enseignants
    </a>
@endsection

@section('content')

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Liste des enseignants</h4>
    <a href="{{ route('teachers.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle"></i> Ajouter un enseignant
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nom complet</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Matière</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($teachers as $teacher)
                <tr>
                    <td>{{ $teacher->first_name }} {{ $teacher->last_name }}</td>
                    <td>{{ $teacher->email }}</td>
                    <td>{{ $teacher->phone ?? '—' }}</td>
                    <td>{{ $teacher->subject ?? '—' }}</td>

                    <td class="text-end">
                        <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <form action="{{ route('teachers.destroy', $teacher) }}" method="POST" class="d-inline" 
                              onsubmit="return confirm('Supprimer cet enseignant ?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-3">Aucun enseignant pour le moment.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>



@endsection
