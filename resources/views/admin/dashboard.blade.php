<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f6efe6;
font-family:'Poppins', sans-serif;
}

/* Navbar */
.navbar{
background:#6b4f3b;
}

.navbar h4{
color:white;
margin:0;
font-family:'Playfair Display', serif;
font-size:26px;
letter-spacing:1px;
}

/* Judul Selamat Datang */
.welcome-title{
font-family:'Playfair Display', serif;
font-size:36px;
color:#5a3f2e;
}

/* Card dashboard */
.dashboard-card{
background:white;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,0.08);
transition:0.3s;
}

.dashboard-card:hover{
transform:translateY(-5px);
}

/* Icon besar */
.icon{
font-size:35px;
}

/* Menu button */
.menu-btn{
border-radius:10px;
padding:12px 20px;
font-weight:500;
}

.btn-coklat{
background:#6b4f3b;
color:white;
}

.btn-coklat:hover{
background:#5a3f2e;
color:white;
}

.btn-cream{
background:#e8d9c5;
color:#5a3f2e;
}

.btn-cream:hover{
background:#dcc7aa;
}

</style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar px-4 py-3">
<h4>iRentJogja</h4>
</nav>

<div class="container py-5">

<h2 class="welcome-title mb-4">Selamat Datang Admin 👋</h2>

<div class="row g-4">

<!-- Total Alat -->
<div class="col-md-4">
<div class="card dashboard-card text-center p-4">
<div class="icon mb-2">📱</div>
<h5>Total Alat</h5>
<h2 class="fw-bold">3</h2>
<small class="text-muted">Alat tersedia</small>
</div>
</div>

<!-- Data Penyewaan -->
<div class="col-md-4">
<div class="card dashboard-card text-center p-4">
<div class="icon mb-2">📦</div>
<h5>Data Penyewaan</h5>
<h2 class="fw-bold">5</h2>
<small class="text-muted">Penyewaan masuk</small>
</div>
</div>

<!-- Data User -->
<div class="col-md-4">
<div class="card dashboard-card text-center p-4">
<div class="icon mb-2">👤</div>
<h5>Data User</h5>
<h2 class="fw-bold">10</h2>
<small class="text-muted">User terdaftar</small>
</div>
</div>

</div>

<!-- MENU ADMIN -->
<div class="mt-5">

<h4 class="mb-3" style="color:#5a3f2e;">Menu Admin</h4>

<div class="d-flex gap-3 flex-wrap">

<a href="/admin/alat" class="btn menu-btn btn-coklat">
Kelola Alat
</a>

<a href="#" class="btn menu-btn btn-cream">
Data Penyewaan
</a>

<a href="#" class="btn menu-btn btn-outline-dark">
Data User
</a>

</div>

</div>

<!-- LOGOUT -->
<div class="mt-5">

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