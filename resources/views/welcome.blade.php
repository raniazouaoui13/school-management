<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>School Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            margin: 0;
            font-family: "Segoe UI", system-ui, sans-serif;
            background: radial-gradient(circle at top left, #ffdf6b, #ffffff 30%),
                        linear-gradient(135deg, #2459c5, #1f9cff);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #111; /* 🔥 Texte bien visible */
        }

        .hero-wrapper {
            max-width: 1100px;
            width: 100%;
        }

        .hero-card {
            background: rgba(255,255,255,0.75); /* 🔥 Fond plus clair */
            border-radius: 24px;
            padding: 35px 40px;
            backdrop-filter: blur(12px);
            box-shadow: 0 18px 40px rgba(0,0,0,0.25);
            color: #111; /* 🔥 Texte noir */
        }

        .hero-title {
            font-size: 2.5rem;
            font-weight: 800;
            letter-spacing: 1px;
            color: #111; /* 🔥 */
        }

        .hero-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            color: #222; /* 🔥 */
        }

        .hero-badges span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(0,0,0,0.07);
            border-radius: 999px;
            padding: 6px 14px;
            font-size: 0.85rem;
            margin-right: 8px;
            margin-bottom: 8px;
            color: #111; /* 🔥 */
        }

        .btn-pill {
            border-radius: 999px;
            padding: 10px 28px;
            font-weight: 600;
            font-size: 0.98rem;
        }

        .btn-yellow {
            background: #ffcf3c;
            border: none;
            color: #1b3055;
        }

        .btn-yellow:hover {
            background: #f3be17;
        }

        .role-card {
            background: #ffffff;
            color: #1b3055;
            border-radius: 18px;
            padding: 18px 16px;
            height: 100%;
            box-shadow: 0 10px 26px rgba(0,0,0,0.15);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .role-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 18px 38px rgba(0,0,0,0.28);
        }

        .role-icon {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 8px;
        }

        .role-icon.admin   { background: #ffe08a; color: #b06b00; }
        .role-icon.teacher { background: #dff5ff; color: #0070b8; }
        .role-icon.student { background: #e7ffd7; color: #2a8a00; }

        .wave {
            position: absolute;
            inset: auto 0 0 0;
            height: 180px;
            background: url("data:image/svg+xml,%3Csvg width='100%25' height='100%25' viewBox='0 0 1440 320' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath fill='%23ffffff' fill-opacity='0.3' d='M0,256L60,224C120,192,240,128,360,106.7C480,85,600,107,720,138.7C840,171,960,213,1080,224C1200,235,1320,213,1380,202.7L1440,192L1440,320L1380,320C1320,320,1200,320,1080,320C960,320,840,320,720,320C600,320,480,320,360,320C240,320,120,320,60,320L0,320Z'%3E%3C/path%3E%3C/svg%3E") no-repeat bottom center / cover;
            pointer-events: none;
        }
    </style>
</head>
<body>
<div class="wave"></div>

<div class="hero-wrapper px-3 px-md-0">
    <div class="hero-card">
        <div class="row g-4 align-items-center">

            <!-- Texte -->
            <div class="col-md-6">
                <div class="hero-badges mb-3">
                    <span><i class="bi bi-mortarboard-fill"></i> School Management</span>
                    <span><i class="bi bi-shield-check"></i> Admin • Teacher • Student</span>
                </div>

                <h1 class="hero-title mb-3">Gérez votre école facilement.</h1>

                <p class="hero-subtitle mb-4">
                    Suivi des élèves, gestion des enseignants, classes, notes, absences
                    et rapports — tout dans une seule plateforme moderne.
                </p>

                <div class="d-flex flex-wrap gap-2 mb-3">
                    <a href="{{ route('login') }}" class="btn btn-yellow btn-pill">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Se connecter
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-dark btn-pill">
                        <i class="bi bi-person-plus me-1"></i> Créer un compte
                    </a>
                </div>
            </div>

            <!-- Cards Rôles -->
            <div class="col-md-6">
                <div class="row g-3">

                    <div class="col-sm-6">
                        <div class="role-card">
                            <div class="role-icon admin">
                                <i class="bi bi-shield-lock-fill"></i>
                            </div>
                            <h5 class="fw-bold">Admin</h5>
                            <p class="mb-2 small">
                                Gestion des élèves, enseignants, classes, matières, notes et présences.
                            </p>
                            <span class="badge bg-warning text-dark small">Statistiques en temps réel</span>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="role-card">
                            <div class="role-icon teacher">
                                <i class="bi bi-person-badge-fill"></i>
                            </div>
                            <h5 class="fw-bold">Enseignant</h5>
                            <p class="mb-2 small">
                                Saisie des notes, suivi des absences, gestion des cours et classes.
                            </p>
                            <span class="badge bg-primary-subtle text-primary small">Vue pédagogique</span>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="role-card">
                            <div class="role-icon student">
                                <i class="bi bi-mortarboard-fill"></i>
                            </div>
                            <h5 class="fw-bold">Étudiant</h5>
                            <p class="mb-2 small">
                                Consultation des notes, présences, emploi du temps, notifications.
                            </p>
                            <span class="badge bg-success-subtle text-success small">Espace personnel</span>
                        </div>
                    </div>

                    <div class="col-sm-6 d-flex align-items-stretch">
                        <div class="role-card w-100 d-flex flex-column justify-content-center text-center">
                            <i class="bi bi-graph-up-arrow fs-2 mb-2 text-primary"></i>
                            <h6 class="fw-bold mb-1">Dashboard analytique</h6>
                            <p class="small mb-0">
                                Moyennes, présences, effectifs… Une vue globale sur l’école.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
