<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') - School Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", system-ui, sans-serif;
            background: radial-gradient(circle at top left, #ffef9f, #ffffff 35%),
                        linear-gradient(135deg, #f4f6ff, #e6edff);
            display: flex;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #2459c5, #1f9cff);
            color: #fff;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 16px rgba(0,0,0,0.20);
            z-index: 10;
        }

        .sidebar-title {
            font-size: 1.5rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 25px;
        }

        .sidebar a {
            color: #e9f1ff;
            padding: 12px 16px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 0.98rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
            transition: 0.25s ease;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.22);
            color: #ffffff;
            transform: translateX(5px);
        }

        /* CONTENT */
        .content {
            flex: 1;
            padding: 30px 36px;
        }

        .topbar {
            background: #ffffff;
            border-radius: 18px;
            padding: 16px 22px;
            margin-bottom: 26px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 10px 28px rgba(0,0,0,0.12);
        }

        .topbar h4 {
            margin: 0;
            font-weight: 700;
            color: #1b3055;
        }

        /* STATS CARDS */
        .stat-card {
            background: #ffffff;
            padding: 22px;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
            transition: 0.3s ease;
            border: 1px solid rgba(255,255,255,0.6);
        }

        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 32px rgba(0,0,0,0.18);
        }

        .stat-icon {
            font-size: 34px;
            padding: 10px;
            border-radius: 999px;
            background: #fff7d5;
            color: #c98a00;
        }

        .stat-title {
            font-weight: 600;
            font-size: 1rem;
            color: #333;
        }

        .stat-number {
            font-size: 1.9rem;
            font-weight: 800;
            color: #2459c5;
        }

        .stat-sub {
            font-size: 0.85rem;
            color: #777;
        }

        
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="sidebar-title">
            <i class="bi bi-mortarboard-fill me-1"></i> School
        </div>
        @yield('sidebar')
    </div>

    <!-- MAIN CONTENT -->
    <div class="content">

        <!-- TOPBAR -->
        <div class="topbar">
            <h4>@yield('title')</h4>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-box-arrow-right"></i> Déconnexion
                </button>
            </form>
        </div>

        @yield('content')

    </div>

</body>
</html>
