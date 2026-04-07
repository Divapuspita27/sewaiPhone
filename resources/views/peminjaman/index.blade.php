<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Peminjaman</title>
</head>
<body>

<h1>Riwayat Peminjaman</h1>

<table border="1" cellpadding="10">
    <tr>
        <th>Nama</th>
        <th>Alat</th>
        <th>Jumlah</th>
        <th>No HP</th>
        <th>Alamat</th>
        <th>Pembayaran</th>
        <th>Tanggal Pinjam</th>
        <th>Tanggal Kembali</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $item)
    <tr>
        <td>{{ $item->nama_peminjam }}</td>
        <td>{{ $item->nama_alat }}</td>
        <td>{{ $item->jumlah }}</td>
        <td>{{ $item->no_telp }}</td>
        <td>{{ $item->alamat }}</td>
        <td>{{ $item->metode_pembayaran }}</td>
        <td>{{ $item->tanggal_pinjam }}</td>
        <td>{{ $item->tanggal_kembali }}</td>
        <td>
            <a href="{{ route('peminjaman.riwayat', $item->nama_peminjam) }}">Riwayat</a>
        </td>
    </tr>
    @endforeach

</table>

<br>
<a href="/">Kembali</a>

</body>
</html>
