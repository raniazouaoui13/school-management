@extends('layout.app')

@section('content')

<h2 class="text-info">Student Dashboard</h2>
<p>Bienvenue Élève.</p>

<div class="card mt-3">
    <div class="card-body">
        <ul class="list-group">
            <li class="list-group-item">📚 Mes cours</li>
            <li class="list-group-item">🎯 Mes devoirs</li>
            <li class="list-group-item">📈 Mes résultats</li>
        </ul>
    </div>
</div>

@endsection
