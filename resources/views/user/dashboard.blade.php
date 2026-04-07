<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard User</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
        }

        header {
            background: #ef3b2d;
            color: white;
            padding: 18px 28px;
        }

        header h2 {
            margin: 0;
        }

        .container {
            padding: 28px;
        }

        /* ===== SLIDER ===== */
        .slider-wrapper {
            background: #fff;
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 28px;
            box-shadow: 0 6px 16px rgba(0,0,0,.08);
            position: relative;
        }

        .slider {
            display: flex;
            transition: transform .7s ease-in-out;
        }

        .slide {
            min-width: 100%;
        }

        .slide img {
            width: 100%;
            height: 260px;
            object-fit: cover;
            display: block;
        }

        .dots {
            position: absolute;
            bottom: 12px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 8px;
        }

        .dot {
            width: 10px;
            height: 10px;
            background: #ddd;
            border-radius: 50%;
            cursor: pointer;
        }

        .dot.active {
            background: #ef3b2d;
        }

        /* ===== CARD ===== */
        .card {
            background: #fff;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 6px 16px rgba(0,0,0,.08);
            margin-bottom: 24px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 14px;
        }

        table th, table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        table th {
            background: #f1f1f1;
        }

        .product {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .product img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
        }

        .btn {
            padding: 8px 16px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: #ef3b2d;
            color: white;
        }

        .btn-secondary {
            background: #999;
            color: white;
            cursor: not-allowed;
        }

        .logout {
            background: #222;
            color: #fff;
            padding: 10px 20px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>

<header>
    <h2>Dashboard User</h2>
</header>

<div class="container">

    <!-- ===== SLIDER PROMO ===== -->
    <div class="slider-wrapper">
        <div class="slider" id="slider">

            <div class="slide">
                <img src="https://images.unsplash.com/photo-1607082349566-1870b4c9c1aa">
            </div>

            <div class="slide">
                <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4c96c">
            </div>

            <div class="slide">
                <img src="https://images.unsplash.com/photo-1542838132-92c53300491e">
            </div>

        </div>

        <div class="dots">
            <div class="dot active"></div>
            <div class="dot"></div>
            <div class="dot"></div>
        </div>
    </div>

    {{-- Informasi User --}}
    @auth
    <div class="card">
        <h3>Selamat Datang 👋</h3>
        <p><strong>Nama:</strong> {{ auth()->user()->name }}</p>
        <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
        <p><strong>Role:</strong> {{ auth()->user()->role }}</p>
    </div>
    @endauth

    {{-- Menu --}}
    <div class="card">
        <h3>Menu Peminjaman</h3>
        <ul>
            <li>📋 Lihat daftar alat</li>
            <li>📝 Ajukan peminjaman</li>
            <li>🔁 Pengembalian alat</li>
        </ul>
    </div>

    {{-- Daftar Alat --}}
    <div class="card">
        <h3>Daftar Alat Tersedia</h3>

        <table>
            <thead>
                <tr>
                    <th>Alat</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>

                <tr>
                    <td>
                        <div class="product">
                            <img src="https://images.unsplash.com/photo-1519183071298-a2962eadcdb2">
                            Kamera DSLR
                        </div>
                    </td>
                    <td>3</td>
                    <td><button class="btn btn-primary">Pinjam</button></td>
                </tr>

                <tr>
                    <td>
                        <div class="product">
                            <img src="https://images.unsplash.com/photo-1509395176047-4a66953fd231">
                            Tripod
                        </div>
                    </td>
                    <td>5</td>
                    <td><button class="btn btn-primary">Pinjam</button></td>
                </tr>

                <tr>
                    <td>
                        <div class="product">
                            <img src="https://images.unsplash.com/photo-1583394838336-acd977736f90">
                            Microphone
                        </div>
                    </td>
                    <td>0</td>
                    <td><button class="btn btn-secondary" disabled>Tidak Tersedia</button></td>
                </tr>

            </tbody>
        </table>
    </div>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="logout">Logout</button>
    </form>

</div>

<script>
    const slider = document.getElementById('slider');
    const dots = document.querySelectorAll('.dot');
    let index = 0;

    function showSlide(i) {
        slider.style.transform = `translateX(-${i * 100}%)`;
        dots.forEach(d => d.classList.remove('active'));
        dots[i].classList.add('active');
    }

    setInterval(() => {
        index = (index + 1) % dots.length;
        showSlide(index);
    }, 4000);
</script>

</body>
</html>
