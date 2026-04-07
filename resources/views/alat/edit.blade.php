<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Alat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-md">
    
    <h2 class="text-2xl font-bold mb-6 text-center text-gray-700">
        Edit Alat
    </h2>

    <form method="POST" action="{{ route('alat.update',$alat->id) }}" class="space-y-4">
        @csrf 
        @method('PUT')

        <input 
            type="text" 
            name="nama_alat" 
            value="{{ $alat->nama_alat }}"
            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400"
        >

        <input 
            type="number" 
            name="stok" 
            value="{{ $alat->stok }}"
            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400"
        >

        <input 
            type="number" 
            name="harga" 
            value="{{ $alat->harga }}"
            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400"
        >

        <textarea 
            name="keterangan"
            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400"
        >{{ $alat->keterangan }}</textarea>

        <button 
            type="submit"
            class="w-full bg-green-500 text-white py-2 rounded-lg hover:bg-green-600 transition">
            Update
        </button>
    </form>

</div>

</body>
</html>