<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { margin: 0; font-family: 'Segoe UI', sans-serif; }
        .bg-img { position: fixed; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: -2; }
        .bg-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.25); z-index: -1; }
        .login-card { border-radius: 18px; border: 1px solid rgba(255,255,255,0.3); background: rgba(255,255,255,0.65); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }
        .login-title { color: #4a2f1a; font-weight: 600; }
        .form-label { color: #4a2f1a; font-weight: 500; }
        .form-control { border-radius: 10px; border: 1px solid rgba(139,94,60,0.4); background: rgba(255,255,255,0.35); color: #2f1f14; }
        .form-control::placeholder { color: rgba(47,31,20,0.7); }
        .form-control:focus { border-color: #8b5e3c; box-shadow: 0 0 0 0.2rem rgba(139,94,60,0.25); background: rgba(255,255,255,0.45); }
        .btn-brown { background-color: rgba(139,94,60,0.85); border: none; border-radius: 10px; font-weight: 500; color: #fff; }
        .btn-brown:hover { background-color: rgba(115,73,47,0.95); }
    </style>
</head>
<body>

<img src="{{ asset('iphone1.jpeg') }}" alt="background" class="bg-img">
<div class="bg-overlay"></div>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card login-card shadow p-4" style="width: 360px;">
        <h4 class="text-center login-title mb-4">🤎 Login Akun</h4>

        {{-- Error --}}
        @if($errors->any())
            <div class="alert alert-danger text-center">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Sukses --}}
        @if(session('success'))
            <div class="alert alert-success text-center">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="masukkan email" value="{{ old('email') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="masukkan password" required>
            </div>

            <button class="btn btn-brown w-100 mt-2">Login</button>
        </form>
    </div>
</div>

</body>
</html>