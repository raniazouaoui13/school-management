@extends('layouts.student')

@section('content')
<div class="page-title">👤 Mon profil</div>

<div class="card profile-card">

    <img src="https://cdn-icons-png.flaticon.com/512/3177/3177440.png"
         class="profile-img" alt="Avatar">

    <h2>{{ Auth::user()->name }}</h2>
    <p class="email">{{ Auth::user()->email }}</p>

    <div class="info">
        <p><strong>Rôle :</strong> Étudiant</p>
        <p><strong>Date d'inscription :</strong> {{ Auth::user()->created_at->format('d/m/Y') }}</p>
    </div>

</div>
@endsection
