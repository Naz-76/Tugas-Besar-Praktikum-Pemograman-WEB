<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sistem</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background:
                linear-gradient(rgba(0,0,0,.45), rgba(0,0,0,.45)),
                url("{{ asset('images/anak/login.png') }}") no-repeat center center;
            background-size: cover;
        }

        .login-card {
            border-radius: 20px;
            background: #ffffff;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="col-md-4">

        <div class="card login-card shadow-lg border-0 p-4">

            {{-- HEADER --}}
            <div class="text-center mb-4">
                <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-3"
                     style="width: 60px; height: 60px; font-size: 24px;">
                    🔐
                </div>

                <h4 class="fw-bold mb-1">Login Sistem</h4>
                <small class="text-muted">Posyandu (Admin & Ibu)</small>
            </div>

            {{-- ERROR --}}
            @if(session('error'))
                <div class="alert alert-danger small text-center">
                    {{ session('error') }}
                </div>
            @endif

            {{-- FORM --}}
            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="form-floating mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                    <label>Email</label>
                </div>

                <div class="form-floating mb-4">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                    <label>Password</label>
                </div>

                <button class="btn btn-primary w-100 py-2 fw-semibold rounded-3">
                    Login
                </button>
            </form>

        </div>

        <p class="text-center text-white mt-3 small">
            © {{ date('Y') }} Sistem Posyandu
        </p>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
