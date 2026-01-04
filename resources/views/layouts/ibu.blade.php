<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Ibu - Posyandu App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar-ibu { background: linear-gradient(to right, #007bff, #00c6ff); color: white; }
    </style>
</head>
<body>
    <nav class="navbar navbar-ibu shadow-sm mb-4">
        <div class="container d-flex justify-content-between align-items-center py-2">
            <span class="fw-bold fs-5">POSYANDU APP - Easy to Know</span>
            <div class="d-flex align-items-center">
                <span class="me-3">👤 {{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>