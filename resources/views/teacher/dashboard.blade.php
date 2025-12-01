@extends('layouts.dashboard')

@section('title', 'Tableau de bord - Enseignant')

@section('sidebar')
    <a href="#"><i class="bi bi-collection"></i> Mes classes</a>
    <a href="#"><i class="bi bi-journal-bookmark"></i> Mes cours</a>
    <a href="#"><i class="bi bi-clipboard-check"></i> Notes des élèves</a>
    <a href="#"><i class="bi bi-calendar-check"></i> Présences</a>
@endsection

@section('content')

<div class="row g-4 mb-3">

    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex gap-3 align-items-center">
                <div class="stat-icon">
                    <i class="bi bi-collection"></i>
                </div>
                <div>
                    <div class="stat-title">Classes suivies</div>
                    <div class="stat-number">5</div>
                    <div class="stat-sub">Niveaux différents</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex gap-3 align-items-center">
                <div class="stat-icon">
                    <i class="bi bi-journal-text"></i>
                </div>
                <div>
                    <div class="stat-title">Cours actifs</div>
                    <div class="stat-number">8</div>
                    <div class="stat-sub">Cette semaine</div>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="row g-4">

    <div class="col-lg-8">
        <div class="stat-card">
            <h5 class="mb-3">Mes prochaines tâches</h5>
            <ul class="mb-0">
                <li>Corriger les devoirs de la classe 3A</li>
                <li>Entrer les notes de contrôle de maths (2B)</li>
                <li>Préparer le cours de physique chapitre 4</li>
            </ul>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="stat-card">
            <h6 class="mb-3">Actions rapides</h6>
            <a href="#" class="btn btn-sm btn-primary w-100 mb-2">➕ Ajouter une note</a>
            <a href="#" class="btn btn-sm btn-outline-primary w-100 mb-2">📋 Voir mes classes</a>
        </div>
    </div>

</div>

@endsection
