<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - School Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            margin: 0;
            font-family: "Segoe UI", system-ui, sans-serif;
            background: linear-gradient(135deg, #fffd84ff, #1f9cff);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-wrapper {
            max-width: 1000px;
            width: 100%;
            background: #ffffff;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 18px 40px rgba(0,0,0,0.25);
        }

        .reg-aside {
            background: radial-gradient(circle at top left, #ffde6b, #ffe9ae);
            padding: 35px 25px;
            color: #1b3055;
        }

        .reg-form {
            padding: 35px 30px;
        }

        .title-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(0,0,0,0.06);
            border-radius: 999px;
            padding: 5px 12px;
            font-size: 0.85rem;
            margin-bottom: 12px;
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

        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 0.15rem rgba(36,89,197,0.25);
            border-color: #2459c5;
        }

        @media (max-width: 768px) {
            .reg-aside {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="register-wrapper">
    <div class="row g-0">
        <!-- Aside gauche -->
        <div class="col-md-4 reg-aside d-flex flex-column justify-content-between">
            <div>
                <span class="title-badge">
                    <i class="bi bi-mortarboard-fill"></i> School Management
                </span>
                <h3 class="fw-bold mb-2">Créer un compte</h3>
                <p class="mb-3">Rejoignez la plateforme et choisissez votre rôle :</p>
                <ul class="small ps-3">
                    <li>Admin : gérer toute l’école</li>
                    <li>Enseignant : gérer cours & notes</li>
                    <li>Étudiant : consulter ses résultats</li>
                </ul>
            </div>
            <div class="small">
                <p class="mb-1"><i class="bi bi-check-circle-fill text-success"></i> Sécurisé & moderne</p>
                <p class="mb-1"><i class="bi bi-check-circle-fill text-success"></i> Adapté à votre rôle</p>
            </div>
        </div>

        <!-- Formulaire droite -->
        <div class="col-md-8">
            <div class="reg-form">
                <h4 class="mb-3">Formulaire d’inscription</h4>

                @if($errors->any())
                    <div class="alert alert-danger py-2">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li class="small">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.post') }}">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom complet</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" name="name" class="form-control"
                                       value="{{ old('name') }}" required>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Adresse email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" class="form-control"
                                       value="{{ old('email') }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Mot de passe</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Confirmer le mot de passe</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Rôle</label>
                        <select name="role" class="form-select" required>
                            <option value="">Sélectionnez votre rôle</option>
                            <option value="admin"   {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="teacher" {{ old('role') == 'teacher' ? 'selected' : '' }}>Enseignant</option>
                            <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Étudiant</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-yellow w-100 mt-2">
                        Créer mon compte
                    </button>

                    <p class="text-center mt-3 mb-0">
                        Vous avez déjà un compte ?
                        <a href="{{ route('login') }}">Se connecter</a>
                    </p>
                </form>
            </div>
        </div>

    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
