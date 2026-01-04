<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Sistem Posyandu')</title>

    <!-- BOOTSTRAP 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background: linear-gradient(90deg, #2563eb, #0ea5e9);
            backdrop-filter: blur(6px);
        }

        .navbar-brand {
            font-weight: 800;
            letter-spacing: 1px;
        }

        .navbar-nav .nav-link {
            color: #fff !important;
            padding: 8px 14px;
            border-radius: 8px;
            transition: all .25s ease;
            font-weight: 500;
        }

        .navbar-nav .nav-link:hover {
            background: rgba(255,255,255,.15);
            transform: translateY(-1px);
        }

        .navbar-nav .nav-link.active {
            background: rgba(255,255,255,.25);
        }

        /* ===== USER BADGE ===== */
        .user-badge {
            background: rgba(255,255,255,.85);
            border-radius: 999px;
            padding: 6px 14px;
            font-weight: 600;
        }

        /* ===== PAGE HEADER ===== */
        .page-header {
            background: linear-gradient(135deg, #2563eb, #38bdf8);
            color: white;
            padding: 22px;
            border-radius: 16px;
            margin-bottom: 20px;
        }

        /* ===== CONTENT CARD ===== */
        .content-card {
            border-radius: 16px;
        }

        /* ===== MOBILE ===== */
        @media (max-width: 992px) {
            .navbar-nav .nav-link {
                margin-bottom: 6px;
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="/dashboard">🩺 POSYANDU</a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mt-3 mt-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}"
                       href="/dashboard">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('ibu*') ? 'active' : '' }}"
                       href="/ibu">Ibu</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('balita*') ? 'active' : '' }}"
                       href="/balita">Balita</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('penimbangan*') ? 'active' : '' }}"
                       href="/penimbangan">Penimbangan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('vaksin*') ? 'active' : '' }}"
                       href="/vaksin">Vaksin</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('imunisasi*') ? 'active' : '' }}"
                       href="/imunisasi">Imunisasi</a>
                </li>
            </ul>

            @auth
                <div class="d-flex align-items-center gap-2">
                    <span class="user-badge">
                        👤 {{ auth()->user()->name }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn btn-outline-light btn-sm px-3">
                            Logout
                        </button>
                    </form>
                </div>
            @endauth
        </div>
    </div>
</nav>

<div class="container mt-4">

    <!-- HEADER HALAMAN -->
    <div class="page-header shadow-sm">
        <h4 class="mb-0">@yield('title', 'Dashboard')</h4>
        <small>Sistem Informasi Posyandu</small>
    </div>

    <!-- KONTEN -->
    <div class="card shadow content-card">
        <div class="card-body">
            @yield('content')
        </div>
    </div>
</div>

<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
