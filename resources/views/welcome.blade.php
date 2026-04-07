<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>iRentJogja</title>

<script src="https://cdn.tailwindcss.com"></script>

<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet"/>

<style>

body{
background:#FDF8F3;
font-family:'Instrument Sans',sans-serif;
}

/* NAVBAR */
.navbar{
position:fixed;
top:0;
left:0;
width:100%;
background:#5C4033;
color:white;
z-index:1000;
}

/* MENU */
.menu a{
color:white;
margin-left:30px;
font-weight:500;
transition:.3s;
}

.menu a:hover{
color:#F5EBDD;
}

/* BUTTON */
.btn{
background:#5C4033;
color:white;
padding:10px 22px;
border-radius:10px;
transition:.3s;
}

.btn:hover{
background:#7A5A47;
}

/* HERO */
.hero{
height:100vh;
display:flex;
align-items:center;
padding-top:90px;
}

</style>

</head>

<body>


<!-- ================= NAVBAR ================= -->

<nav class="navbar">

<div class="max-w-7xl mx-auto flex justify-between items-center px-10 py-4">

<h1 class="text-2xl font-bold">
iRentJogja
</h1>

<div class="flex items-center">

<div class="menu hidden md:flex">
<a href="#">Home</a>
<a href="#produk">Produk</a>
<a href="#sewa">Sewa</a>
</div>

@if (Route::has('login'))
<div class="flex items-center ml-6 gap-3">

@auth

@php
    $role = auth()->user()->role;
    // Pastikan admin menuju dashboard admin (bukan user)
    if ($role === 'admin') {
        $dashboardRoute = route('admin.dashboard');
    } elseif ($role === 'petugas') {
        $dashboardRoute = route('petugas.dashboard');
    } else {
        $dashboardRoute = route('user.dashboard');
    }
@endphp

<a href="{{ $dashboardRoute }}" class="btn">
Dashboard
</a>

<form action="{{ route('logout') }}" method="POST">
@csrf
<button type="submit" class="btn">
Logout
</button>
</form>

@else

<a href="{{ route('login') }}" class="btn">
Login
</a>

@if (Route::has('register'))
<a href="{{ route('register') }}" class="btn bg-white text-[#5C4033]">
Register
</a>
@endif

@endauth

</div>
@endif

</div>

</div>

</nav>


<!-- ================= HERO ================= -->

<section class="hero px-10 lg:px-20 bg-[#F5EBDD]">

<div class="grid lg:grid-cols-2 gap-12 items-center">

<div>

<h1 class="text-5xl font-bold text-[#5C4033] leading-tight">
Sewa iPhone <br>
Mudah & Terpercaya
</h1>

<p class="mt-6 text-gray-600">
Rental iPhone terbaik di Jogja dengan harga transparan.
Booking cepat dan mudah langsung dari website.
</p>

<a href="#produk" class="btn mt-6 inline-block">
Lihat Produk
</a>

</div>

<div>

<img src="https://images.unsplash.com/photo-1603899123005-9c9b6b2c32f0"
class="rounded-3xl shadow-xl">

</div>

</div>

</section>


<!-- ================= PRODUK ================= -->

<section id="produk" class="py-20 px-10 lg:px-20">

<h2 class="text-center text-4xl font-bold text-[#5C4033] mb-16">
Produk Terbaru
</h2>

<div class="grid md:grid-cols-2 lg:grid-cols-4 gap-10">

@foreach($alat as $item)
    <a href="{{ route('produk.detail', $item->id) }}">
        <div class="bg-white rounded-xl shadow p-4 hover:shadow-lg transition">

            <div class="w-full h-40 flex items-center justify-center bg-gray-100 rounded">
    <img 
        src="{{ $item->gambar ? asset('storage/' . $item->gambar) : asset('images/default.png') }}" 
        class="max-h-full"
    >
</div>


            <h3 class="text-lg font-bold mt-2">{{ $item->nama_alat }}</h3>

            <p class="text-gray-500">Stok: {{ $item->stok }}</p>

            <p class="text-green-600 font-semibold text-lg">
                Rp {{ number_format($item->harga) }}
            </p>

        </div>
    </a>
@endforeach

</div>

</section>                      


<!-- ================= SEWA ================= -->

<section id="sewa" class="py-20 px-10 lg:px-20 bg-[#F5EBDD]">

<div class="max-w-4xl mx-auto text-center">

<h2 class="text-4xl font-bold text-[#5C4033]">
Cara Sewa
</h2>

<p class="mt-6 text-gray-600 leading-relaxed">
1. Pilih produk yang ingin disewa <br>
2. Login ke akun Anda <br>
3. Tentukan tanggal peminjaman <br>
4. Konfirmasi pemesanan
</p>

</div>

</section>


</body>
</html>
