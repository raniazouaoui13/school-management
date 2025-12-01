<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(to right, #667eea, #764ba2);
            color: #fff;
            min-height: 100vh;
            overflow-x: hidden;
        }
        .navbar-custom {
            background: rgba(0,0,0,0.3);
            backdrop-filter: blur(10px);
            transition: background 0.3s;
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
            color: #fff !important;
        }
        .navbar-nav .nav-link {
            color: #fff !important;
            font-weight: 500;
        }
        .hero {
            text-align: center;
            padding: 100px 20px 50px 20px;
            opacity: 0;
            transform: translateY(50px);
            animation: fadeInUp 1s forwards;
        }
        .hero h1 {
            font-size: 3rem;
            font-weight: bold;
        }
        .cards {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 50px;
        }
        .card {
            background: rgba(255,255,255,0.1);
            border-radius: 15px;
            padding: 20px;
            width: 250px;
            text-align: center;
            transition: transform 0.5s ease;
        }
        .card:hover {
            transform: translateY(-15px) scale(1.05);
            background: rgba(255,255,255,0.2);
        }
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-custom fixed-top">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">School Management</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon" style="color:#fff;">☰</span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Se connecter</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">S'inscrire</a>
                    </li>
                @endguest

                @auth
                    <!-- 🔥 Affichage dynamique selon rôle -->
                    @if(auth()->user()->role == 'admin')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                        </li>
                    @elseif(auth()->user()->role == 'teacher')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('teacher.dashboard') }}">Dashboard Teacher</a>
                        </li>
                    @elseif(auth()->user()->role == 'student')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('student.dashboard') }}">Dashboard Student</a>
                        </li>
                    @endif

                    <!-- 🔥 Logout -->
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-sm btn-light ms-2" type="submit">Déconnexion</button>
                        </form>
                    </li>
                @endauth

            </ul>
        </div>
    </div>
</nav>


<!-- HERO SECTION (seulement pour les invités) -->
@guest
<div class="hero">
    <h1>Bienvenue sur School Management</h1>
    <p>Gérez facilement vos élèves, enseignants et classes depuis une interface moderne.</p>

    <a href="{{ route('login') }}" class="btn btn-primary">Se connecter</a>
    <a href="{{ route('register') }}" class="btn btn-light btn-sm">Créer un compte</a>

    <div class="cards">
        <div class="card">
            <h3>Admin</h3>
            <p>Gérer les élèves, enseignants, classes, matières...</p>
        </div>
        <div class="card">
            <h3>Teacher</h3>
            <p>Voir les classes, gérer les cours, suivre les élèves.</p>
        </div>
        <div class="card">
            <h3>Student</h3>
            <p>Voir notes, cours et informations personnelles.</p>
        </div>
    </div>
</div>
@endguest

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
