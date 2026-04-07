<!DOCTYPE html>
<html>
<head>
    <title>Detail Produk</title>
</head>
<body>

<h1>{{ $alat->nama_alat }}</h1>

<p>Stok: {{ $alat->stok }}</p>

<p>
    Harga: Rp {{ number_format($alat->harga, 0, ',', '.') }}
</p>

<img 
    src="{{ $alat->gambar ? asset('storage/' . $alat->gambar) : asset('images/default.png') }}" 
    width="200"
>

<br><br>

<!-- 🔥 INI FORM PEMINJAMAN -->
<hr>

<h2>Form Peminjaman</h2>

<form action="{{ route('peminjaman.store') }}" method="POST">
    @csrf

    <input type="hidden" name="alat_id" value="{{ $alat->id }}">

    <label>Nama Peminjam:</label><br>
    <input type="text" name="nama_peminjam" required><br><br>

    <!-- ✅ TEMPEL DI SINI -->
<label>No Telepon:</label><br>
<input type="text" name="no_telp" required><br><br>

<label>Alamat:</label><br>
<textarea name="alamat" required></textarea><br><br>

<label>Metode Pembayaran:</label><br>
<select name="metode_pembayaran" required>
    <option value="">-- Pilih --</option>
    <option value="cash">Cash</option>
    <option value="transfer">Transfer</option>
    <option value="ewallet">E-Wallet</option>
</select><br><br>

    <label>Jumlah Pinjam:</label><br>
    <input type="number" name="jumlah" min="1" max="{{ $alat->stok }}" required><br><br>

    <label>Tanggal Pinjam:</label><br>
    <input type="date" name="tanggal_pinjam" required><br><br>

    <label>Tanggal Kembali:</label><br>
    <input type="date" name="tanggal_kembali" required><br><br>

    <button type="submit">Pinjam Sekarang</button>
</form>

<br>
<a href="/">Kembali</a>

</body>
</html>