<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord - Étudiant</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f6f7fb;
        }

        .sidebar {
            width: 230px;
            background: linear-gradient(#0062ff, #00a3ff);
            height: 100vh;
            position: fixed;
            color: white;
            padding-top: 20px;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            padding: 12px 20px;
            text-decoration: none;
            color: white;
            font-size: 16px;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.15);
        }

        .content {
            margin-left: 240px;
            padding: 30px;
        }

        .page-title {
            font-size: 26px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            margin-bottom: 25px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th, .table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        .profile-img {
            width: 110px;
            margin-bottom: 10px;
        }

        .profile-card {
            text-align: center;
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2>📚 School</h2>
    <a href="{{ route('student.dashboard') }}"><i class="fa fa-home"></i> Tableau de bord</a>
    <a href="{{ route('student.courses') }}"><i class="fa fa-book"></i> Mes cours</a>
    <a href="{{ route('student.notes') }}"><i class="fa fa-graduation-cap"></i> Mes notes</a>
    <a href="{{ route('student.schedule') }}"><i class="fa fa-calendar"></i> Emploi du temps</a>
    <a href="{{ route('student.profile') }}"><i class="fa fa-user"></i> Mon profil</a>
</div>

<div class="content">
    @yield('content')
</div>

</body>
</html>
