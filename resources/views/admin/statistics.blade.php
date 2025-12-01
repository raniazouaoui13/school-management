@extends('layouts.dashboard')

@section('title', 'Statistiques de l’école')

@section('sidebar')
    <a href="{{ route('students.index') }}"><i class="bi bi-people-fill"></i> Gérer les élèves</a>
    <a href="{{ route('teachers.index') }}"><i class="bi bi-person-badge-fill"></i> Gérer les enseignants</a>
    <a href="{{ route('classes.index') }}"><i class="bi bi-building-fill"></i> Gérer les classes</a>
    <a href="{{ route('subjects.index') }}"><i class="bi bi-journal-check"></i> Gérer les matières & notes</a>
    <a href="{{ route('admin.statistics') }}" class="active">
        <i class="bi bi-graph-up-arrow"></i> Statistiques
    </a>
@endsection

@section('content')

<h3 class="mb-4 fw-bold">
    📊 Statistiques générales
</h3>

<div class="row g-4">

    <!-- Élèves -->
    <div class="col-md-4">
        <div class="stat-card p-4 shadow-sm border-0" style="border-radius: 15px;">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary text-white">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <div class="stat-title text-muted">Élèves inscrits</div>
                    <div class="stat-number text-primary fw-bold" style="font-size: 30px;">
                        {{ $studentsCount }}
                    </div>
                    <div class="stat-sub">Total des élèves enregistrés</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enseignants -->
    <div class="col-md-4">
        <div class="stat-card p-4 shadow-sm border-0" style="border-radius: 15px;">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-warning text-dark">
                    <i class="bi bi-person-badge-fill"></i>
                </div>
                <div>
                    <div class="stat-title text-muted">Enseignants</div>
                    <div class="stat-number text-warning fw-bold" style="font-size: 30px;">
                        {{ $teachersCount }}
                    </div>
                    <div class="stat-sub">Tous les enseignants actifs</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Classes -->
    <div class="col-md-4">
        <div class="stat-card p-4 shadow-sm border-0" style="border-radius: 15px;">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-success text-white">
                    <i class="bi bi-building-check"></i>
                </div>
                <div>
                    <div class="stat-title text-muted">Classes actives</div>
                    <div class="stat-number text-success fw-bold" style="font-size: 30px;">
                        {{ $classesCount }}
                    </div>
                    <div class="stat-sub">Groupes & sections ouverts</div>
                </div>
            </div>
        </div>
    </div>

</div>


<!-- SECTION DETAILS -->
<div class="mt-5">
    <h4 class="fw-bold mb-3">📈 Résumé général</h4>

    <div class="p-4 bg-white shadow-sm border-0" style="border-radius: 15px;">
        <p class="mb-2">
            ✔️ <strong>{{ $studentsCount }}</strong> élèves actuellement inscrits.<br>
            ✔️ <strong>{{ $teachersCount }}</strong> enseignants répartis par matière.<br>
            ✔️ <strong>{{ $classesCount }}</strong> classes actives.<br>
        </p>

        <p class="text-muted mb-0">
            Mise à jour automatique selon vos données.
        </p>
    </div>
</div>

@endsection
