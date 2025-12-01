<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - School Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            margin: 0;
            font-family: "Segoe UI", system-ui, sans-serif;
            background: linear-gradient(135deg, #e6f1a4ff, #1f9cff);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-wrapper {
            max-width: 900px;
            width: 100%;
            background: #ffffff;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 18px 40px rgba(0,0,0,0.25);
        }

        .auth-illustration {
            background: radial-gradient(circle at top left, #ffde6b, #ffe9a6);
            padding: 35px 25px;
            color: #1b3055;
        }

        .auth-illustration h2 {
            font-weight: 800;
        }

        .auth-form {
            padding: 35px 30px;
        }

        .brand-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255,255,255,0.9);
            border-radius: 999px;
            padding: 6px 12px;
            font-size: 0.85rem;
        }

        .btn-yellow {
            background: #ffcf3c;
            border: none;
            color: #1b3055;
            font-weight: 600;
        }

        .btn-yellow:hover {
            background: #f3be17;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.15rem rgba(36,89,197,0.25);
            border-color: #ebf5aeff;
        }

        @media (max-width: 768px) {
            .auth-illustration {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="auth-wrapper">
    <div class="row g-0">
        <!-- Illustration -->
        <div class="col-md-5 auth-illustration d-flex flex-column justify-content-between">
            <div>
                <span class="brand-pill mb-3">
                    <i class="bi bi-mortarboard-fill"></i> School Management
                </span>
                <h2 class="mb-3">Bienvenue !</h2>
                <p class="mb-4">
                    Connectez-vous pour accéder à votre espace : Admin, Enseignant ou Étudiant.
                </p>
            </div>
            <div class="small">
                <p class="mb-1"><i class="bi bi-check-circle-fill text-success"></i> Suivi des élèves</p>
                <p class="mb-1"><i class="bi bi-check-circle-fill text-success"></i> Notes & présences</p>
                <p class="mb-1"><i class="bi bi-check-circle-fill text-success"></i> Dashboard analytique</p>
            </div>
        </div>

        <!-- Formulaire -->
        <div class="col-md-7">
            <div class="auth-form">
                <h4 class="mb-3">Connexion</h4>
                <p class="text-muted mb-4">Veuillez entrer vos identifiants.</p>

                @if(session('error'))
                    <div class="alert alert-danger py-2">{{ session('error') }}</div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success py-2">{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Adresse email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mot de passe</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                    </div>

                    <button class="btn btn-yellow w-100 mt-2">Se connecter</button>

                    <p class="text-center mt-3 mb-0">
                        Pas encore de compte ?
                        <a href="{{ route('register') }}">Créer un compte</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
