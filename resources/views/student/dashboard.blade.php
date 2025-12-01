@extends('layouts.dashboard')

@section('title', 'Tableau de bord - Étudiant')

@section('sidebar')
    <div class="sidebar-links">

        <a href="{{ route('student.courses') }}" class="sidebar-item">
            <i class="bi bi-book sidebar-icon"></i>
            <span>Mes cours</span>
        </a>

        <a href="{{ route('student.notes') }}" class="sidebar-item">
            <i class="bi bi-clipboard-data sidebar-icon"></i>
            <span>Mes notes</span>
        </a>

        <a href="{{ route('student.schedule') }}" class="sidebar-item">
            <i class="bi bi-calendar-week sidebar-icon"></i>
            <span>Emploi du temps</span>
        </a>

        <a href="{{ route('student.profile') }}" class="sidebar-item">
            <i class="bi bi-person-circle sidebar-icon"></i>
            <span>Mon profil</span>
        </a>

    </div>
@endsection

@section('content')

<h3 class="fw-bold mb-4">👋 Bienvenue, {{ Auth::user()->name }}</h3>

<div class="row g-4 mb-3">

    <!-- Moyenne générale -->
    <div class="col-md-4">
        <div class="stat-card shadow-sm p-3">
            <div class="d-flex gap-3 align-items-center">
                <div class="stat-icon">
                    <i class="bi bi-award-fill"></i>
                </div>
                <div>
                    <div class="stat-title">Moyenne générale</div>
                    <div class="stat-number text-primary">13.4</div>
                    <div class="stat-sub">Trimestre actuel</div>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="row g-4">

    <!-- Dernières notes -->
    <div class="col-lg-8">
        <div class="stat-card shadow-sm p-4">
            <h5 class="mb-3 fw-bold">📝 Dernières notes</h5>
            <p class="mb-2 text-muted">Ces données sont temporaires :</p>

            <ul class="mb-0 list-group">
                <li class="list-group-item d-flex justify-content-between">
                    <span>Maths</span>
                    <strong>15/20</strong>
                </li>

                <li class="list-group-item d-flex justify-content-between">
                    <span>Physique</span>
                    <strong>14/20</strong>
                </li>

                <li class="list-group-item d-flex justify-content-between">
                    <span>Français</span>
                    <strong>12/20</strong>
                </li>
            </ul>
        </div>
    </div>

    <!-- Raccourcis -->
    <div class="col-lg-4">
        <div class="stat-card shadow-sm p-4">
            <h6 class="fw-bold mb-3">⚡ Raccourcis</h6>

            <a href="{{ route('student.notes') }}" class="btn btn-primary w-100 mb-2">
                📊 Voir toutes mes notes
            </a>

            <a href="{{ route('student.schedule') }}" class="btn btn-outline-primary w-100">
                📅 Voir mon emploi du temps
            </a>
        </div>
    </div>

</div>

@endsection
