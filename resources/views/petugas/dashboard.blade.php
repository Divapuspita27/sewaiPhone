<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Petugas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    {{-- Header --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h1 class="h3 mb-1">Dashboard Petugas</h1>
            <p class="text-muted mb-0">
                Selamat datang, <strong>{{ auth()->user()->name }}</strong>.
                Anda login sebagai <span class="badge bg-warning text-dark">Petugas</span>
            </p>
        </div>
    </div>

    {{-- Konten Utama --}}
    <div class="row g-4">

        {{-- Card 1 --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Kelola Data</h5>
                    <p class="card-text text-muted">
                        Mengelola data sesuai tugas petugas.
                    </p>
                    <a href="#" class="btn btn-primary btn-sm">Masuk</a>
                </div>
            </div>
        </div>

        {{-- Card 2 --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Laporan</h5>
                    <p class="card-text text-muted">
                        Melihat dan memproses laporan.
                    </p>
                    <a href="#" class="btn btn-primary btn-sm">Lihat</a>
                </div>
            </div>
        </div>

        {{-- Card 3 --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Profil</h5>
                    <p class="card-text text-muted">
                        Informasi akun petugas.
                    </p>
                    <a href="#" class="btn btn-primary btn-sm">Detail</a>
                </div>
            </div>
        </div>

    </div>

    {{-- Logout --}}
    <div class="mt-5 text-end">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-danger">
                Logout
            </button>
        </form>
    </div>

</div>

</body>
</html>
