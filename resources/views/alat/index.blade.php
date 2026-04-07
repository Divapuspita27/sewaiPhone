<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Alat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">

<div class="max-w-4xl mx-auto bg-white p-6 rounded-2xl shadow-lg">
    
    <h2 class="text-2xl font-bold mb-4 text-gray-700">
        Data Alat Peminjaman
    </h2>

    <a href="{{ route('alat.create') }}" 
       class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 inline-block mb-4">
       + Tambah Alat
    </a>

    <table class="w-full border border-gray-200 rounded-lg overflow-hidden">
        <thead class="bg-gray-200 text-gray-700">
            <tr>
                <th class="p-3 text-left">Gambar</th> <!-- TAMBAHAN -->
                <th class="p-3 text-left">Nama Alat</th>
                <th class="p-3 text-left">Stok</th>
                <th class="p-3 text-left">Harga</th>
                <th class="p-3 text-center">Aksi</th>
            </tr>
        </thead>

        <tbody>
            
            @foreach($alats as $alat)
            
            <tr class="border-t hover:bg-gray-50">
                  <!-- ✅ GAMBAR DI DALAM TR -->
    <td class="p-3">
        <img 
            src="{{ $alat->gambar ? asset('storage/' . $alat->gambar) : asset('images/default.png') }}" 
            width="80"
            class="rounded-lg"
        >
    </td>
                <td class="p-3">{{ $alat->nama_alat }}</td>
                <td class="p-3">{{ $alat->stok }}</td>
                <td class="p-3 text-green-600 font-semibold">
                    Rp {{ number_format($alat->harga) }}
                </td>
                <td class="p-3 text-center space-x-2">

                    <a href="{{ route('alat.edit',$alat->id) }}" 
                       class="bg-yellow-400 px-3 py-1 rounded-lg hover:bg-yellow-500">
                        Edit
                    </a>

                    <form action="{{ route('alat.destroy',$alat->id) }}" method="POST" class="inline">
                        @csrf 
                        @method('DELETE')
                        <button 
                            class="bg-red-500 text-white px-3 py-1 rounded-lg hover:bg-red-600"
                            onclick="return confirm('Yakin mau hapus?')">
                            Hapus
                        </button>
                    </form>

                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

</body>
</html>