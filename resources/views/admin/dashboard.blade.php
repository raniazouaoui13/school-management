@extends('layouts.dashboard')

@section('title', 'Tableau de bord - Admin')

@section('sidebar')
    <a href="{{ route('students.index') }}">
        <i class="bi bi-people-fill"></i> Gérer les élèves
    </a>

    <a href="{{ route('teachers.index') }}">
        <i class="bi bi-person-badge-fill"></i> Gérer les enseignants
    </a>

    <a href="{{ route('classes.index') }}">
        <i class="bi bi-building-fill"></i> Gérer les classes
    </a>

    <a href="{{ route('subjects.index') }}">
        <i class="bi bi-journal-check"></i> Gérer les matières & notes
    </a>

    <a href="{{ route('admin.statistics') }}">
    <i class="bi bi-graph-up-arrow"></i> Statistiques
</a>

@endsection


@section('content')

<div class="row g-4 mb-3">

    {{-- ✔ Élèves inscrits --}}
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <div class="stat-title">Élèves inscrits</div>

                    {{-- 🔥 Nombre réel depuis la base de données --}}
                    <div class="stat-number">{{ $studentsCount }}</div>

                    <div class="stat-sub">Cette année scolaire</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ✔ Enseignants --}}
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon">
                    <i class="bi bi-person-badge-fill"></i>
                </div>
                <div>
                    <div class="stat-title">Enseignants</div>

                    {{-- 🔥 Nombre réel --}}
                    <div class="stat-number">{{ $teachersCount }}</div>

                    <div class="stat-sub">Toutes disciplines</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ✔ Classes actives --}}
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon">
                    <i class="bi bi-building-check"></i>
                </div>
                <div>
                    <div class="stat-title">Classes actives</div>

                    {{-- 🔥 Nombre réel --}}
                    <div class="stat-number">{{ $classesCount }}</div>

                    <div class="stat-sub">Collège & lycée</div>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="row g-4 mt-1">

    <div class="col-lg-8">
        <div class="stat-card">
            <h5 class="mb-3">Aperçu rapide</h5>
            <p class="mb-2">
                ✅ Gestion des élèves, enseignants, classes, matières, notes et absences.<br>
                ✅ Vue globale sur les performances et la présence.<br>
                ✅ Interface simple et rapide pour administrer toute l’école.
            </p>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="stat-card">
            <h6 class="mb-3">Actions rapides</h6>
            <a href="{{ route('students.create') }}" class="btn btn-sm btn-primary w-100 mb-2">➕ Ajouter un élève</a>
            <a href="{{ route('teachers.create') }}" class="btn btn-sm btn-outline-primary w-100 mb-2">➕ Ajouter un enseignant</a>
            <a href="{{ route('classes.index') }}" class="btn btn-sm btn-outline-secondary w-100">Voir toutes les classes</a>
        </div>
    </div>

</div>

@endsection
