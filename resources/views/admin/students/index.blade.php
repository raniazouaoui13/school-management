@extends('layouts.dashboard')

@section('title', 'Gestion des élèves')

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard Admin</a>
    <a href="{{ route('students.index') }}"><i class="bi bi-people-fill"></i> Élèves</a>
@endsection

@section('content')

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Liste des élèves</h5>
    <a href="{{ route('students.create') }}" class="btn btn-sm btn-primary">
        <i class="bi bi-plus-circle"></i> Ajouter un élève
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nom complet</th>
                    <th>Email</th>
                    <th>Sexe</th>
                    <th>Classe</th>
                    <th>Date de naissance</th>
                    <th>Téléphone</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>

                @forelse($students as $student)
                    <tr>
                        <td>{{ $student->last_name }} {{ $student->first_name }}</td>
                        <td>{{ $student->email }}</td>

                        <!-- Sexe -->
                        <td>
                            @if($student->gender === 'male')
                                Homme
                            @elseif($student->gender === 'female')
                                Femme
                            @else
                                —
                            @endif
                        </td>

                        <!-- Classe -->
                        <td>
                            {{ $student->class ? $student->class->name : '—' }}
                        </td>

                        <!-- Date de naissance -->
                        <td>
                            {{ \Carbon\Carbon::parse($student->birth_date)->format('d/m/Y') }}
                        </td>

                        <td>{{ $student->phone }}</td>

                        <td class="text-end">
                            <a href="{{ route('students.edit', $student) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('students.destroy', $student) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Supprimer cet élève ?');">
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
                        <td colspan="7" class="text-center py-3">
                            Aucun élève pour le moment.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $students->links() }}
</div>

@endsection
