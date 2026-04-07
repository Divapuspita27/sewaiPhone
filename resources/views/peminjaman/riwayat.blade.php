<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Peminjaman - {{ $namaPeminjam }}</title>
</head>
<body>

<h1>Riwayat Peminjaman: {{ $namaPeminjam }}</h1>

@if($riwayat->isEmpty())
    <p>Belum ada riwayat peminjaman untuk nama ini.</p>
@else
    <table border="1" cellpadding="10">
        <tr>
            <th>Alat</th>
            <th>Jumlah</th>
            <th>No HP</th>
            <th>Alamat</th>
            <th>Pembayaran</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
        </tr>

        @foreach($riwayat as $item)
            <tr>
                <td>{{ $item->nama_alat }}</td>
                <td>{{ $item->jumlah }}</td>
                <td>{{ $item->no_telp }}</td>
                <td>{{ $item->alamat }}</td>
                <td>{{ $item->metode_pembayaran }}</td>
                <td>{{ $item->tanggal_pinjam }}</td>
                <td>{{ $item->tanggal_kembali }}</td>
            </tr>
        @endforeach
    </table>
@endif

<br>
<a href="{{ route('peminjaman.index') }}">Kembali ke daftar peminjaman</a>

</body>
</html>
