@extends('layout.app')

@section('content')

<h2 class="text-primary">Admin Dashboard</h2>
<p>Bienvenue Administrateur.</p>

<div class="card mt-3">
    <div class="card-body">
        <ul class="list-group">
            <li class="list-group-item">📚 Gestion des élèves</li>
            <li class="list-group-item">👨‍🏫 Gestion des enseignants</li>
            <li class="list-group-item">🏫 Gestion des classes</li>
            <li class="list-group-item">📝 Gestion des matières</li>
        </ul>
    </div>
</div>

@endsection
