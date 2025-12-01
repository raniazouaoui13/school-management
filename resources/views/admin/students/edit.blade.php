@extends('layouts.dashboard')

@section('title', 'Modifier un élève')

@section('sidebar')
    <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard Admin</a>
    <a href="{{ route('students.index') }}"><i class="bi bi-people-fill"></i> Élèves</a>
@endsection

@section('content')

<h4 class="mb-3">Modifier l'élève</h4>

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Erreur !</strong> Veuillez vérifier les champs suivants :
        <ul class="mt-2 mb-0">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form action="{{ route('students.update', $student) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Prénom</label>
                    <input type="text" name="first_name" class="form-control"
                           value="{{ old('first_name', $student->first_name) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Nom</label>
                    <input type="text" name="last_name" class="form-control"
                           value="{{ old('last_name', $student->last_name) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email', $student->email) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Téléphone</label>
                    <input type="text" name="phone" class="form-control"
                           value="{{ old('phone', $student->phone) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Sexe</label>
                    <select name="gender" class="form-select" required>
                        <option value="">— Choisir —</option>
                        <option value="female"
                            {{ old('gender', $student->gender) == 'female' ? 'selected' : '' }}>
                            Femme
                        </option>
                        <option value="male"
                            {{ old('gender', $student->gender) == 'male' ? 'selected' : '' }}>
                            Homme
                        </option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Classe</label>
                    <select name="class_id" class="form-select" required>
                        <option value="">— Choisir une classe —</option>
                        @foreach($classes as $classe)
                            <option value="{{ $classe->id }}"
                                {{ old('class_id', $student->class_id) == $classe->id ? 'selected' : '' }}>
                                {{ $classe->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Date de naissance</label>
                    <input type="date" name="birth_date" class="form-control"
                           value="{{ old('birth_date', $student->birth_date) }}" required>
                </div>

            </div>

            <div class="mt-4">
                <button class="btn btn-primary">Enregistrer les modifications</button>
                <a href="{{ route('students.index') }}" class="btn btn-light">Annuler</a>
            </div>

        </form>

    </div>
</div>

@endsection
