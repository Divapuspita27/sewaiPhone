<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        /* BACKGROUND IMAGE */
        .bg-img {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -2;
        }

        /* OVERLAY TIPIS */
        .bg-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.25);
            z-index: -1;
        }

        /* TRANSPARENT / GLASS CARD */
        .register-card {
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .register-title {
            color: #5a3b24;
            font-weight: 600;
        }

        label {
            color: #4a2f1c;
            font-weight: 500;
        }

        .form-control {
            border-radius: 10px;
            border: 1px solid #d6c4b2;
            background-color: rgba(255, 255, 255, 0.85);
        }

        .form-control:focus {
            border-color: #8b5e3c;
            box-shadow: 0 0 0 0.2rem rgba(139, 94, 60, 0.15);
            background-color: #fff;
        }

        .btn-brown {
            background-color: #8b5e3c;
            border: none;
            border-radius: 10px;
            font-weight: 500;
            color: #fff;
        }

        .btn-brown:hover {
            background-color: #73492f;
        }

        .login-link a {
            color: #5a3b24;
            text-decoration: none;
            font-weight: 500;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<!-- BACKGROUND -->
<img src="{{ asset('iphone1.jpeg') }}" alt="background" class="bg-img">
<div class="bg-overlay"></div>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card register-card shadow p-4" style="width: 380px;">
        <h4 class="text-center register-title mb-4">🤎 Register Akun</h4>

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="name" class="form-control" placeholder="masukkan nama" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="masukkan email" required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="masukkan password" required>
            </div>

            <div class="mb-3">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="ulang password" required>
            </div>

            <button class="btn btn-brown w-100 mt-2">Register</button>
        </form>

        <div class="text-center mt-3 login-link">
            <a href="{{ route('login') }}">Sudah punya akun? Login</a>
        </div>
    </div>
</div>

</body>
</html>
