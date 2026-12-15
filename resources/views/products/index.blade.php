<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <title>Toko Buku</title>
</head>
<body>
    @include('navbar')
    <div class="w-full max-w-6xl mx-auto p-4 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
            <button onclick="toggle_modal()" class="w-full sm:w-auto bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Tambah Buku
            </button>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="w-full overflow-x-auto">
            <table class="w-full border-collapse border border-gray-400 text-sm sm:text-base">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border border-gray-400 p-2 text-left">Judul Buku</th>
                        <th class="border border-gray-400 p-2 text-left">Penulis</th>
                        <th class="border border-gray-400 p-2 text-left">Penerbit</th>
                        <th class="border border-gray-400 p-2 text-left">Tahun Terbit</th>
                        <th class="border border-gray-400 p-2 text-left">Kategori</th>
                        <th class="border border-gray-400 p-2 text-left">Deskripsi</th>
                        <th class="border border-gray-400 p-2 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td class="border border-gray-400 p-2">{{ $product->Judul_buku }}</td>
                            <td class="border border-gray-400 p-2">{{ $product->Penulis }}</td>
                            <td class="border border-gray-400 p-2">{{ $product->Penerbit }}</td>
                            <td class="border border-gray-400 p-2">{{ $product->Tahun_terbit }}</td>
                            <td class="border border-gray-400 p-2">{{ $product->Kategori }}</td>
                            <td class="border border-gray-400 p-2">{{ $product->Deskripsi }}</td>
                            <td class="border border-gray-400 p-2 text-center">
                                <div class="flex flex-col sm:flex-row gap-2 justify-center">
                                    <button onclick="toggle_edit({{ $product }})" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-1 px-2 rounded">
                                        edit
                                    </button>
                                    <button onclick="if(confirm('Hapus Item?')) { document.getElementById('form-hapus-{{ $product->id }}').submit(); }" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 rounded">
                                        hapus
                                    </button>
                                    <form id="form-hapus-{{ $product->id }}" action="{{ route('products.destroy', $product->id) }}" method="POST" class="hidden">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div id="modal-tambah-item" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center p-4">
        <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-lg w-full max-w-md">
            <h2 class="text-lg font-bold mb-4">Tambah Item Baru</h2>
            <form action="{{ route('products.store') }}" method="POST">
                @csrf
                <input type="text" name="judul_buku" placeholder="Judul Buku" class="border border-gray-300 rounded px-2.5 py-1.5 mb-2 w-full text-sm sm:text-base">
                <input type="text" name="penulis" placeholder="Penulis" class="border border-gray-300 rounded px-2.5 py-1.5 mb-2 w-full text-sm sm:text-base">
                <input type="text" name="penerbit" placeholder="Penerbit" class="border border-gray-300 rounded px-2.5 py-1.5 mb-2 w-full text-sm sm:text-base">
                <input type="number" name="tahun_terbit" placeholder="Tahun Terbit" class="border border-gray-300 rounded px-2.5 py-1.5 mb-2 w-full text-sm sm:text-base">
                <input type="text" name="kategori" placeholder="Kategori" class="border border-gray-300 rounded px-2.5 py-1.5 mb-2 w-full text-sm sm:text-base">
                <textarea name="deskripsi" placeholder="Deskripsi" class="border border-gray-300 rounded px-2.5 py-1.5 mb-3 w-full text-sm sm:text-base"></textarea>
                <div class="flex flex-col sm:flex-row gap-2">
                    <button type="submit" class="w-full sm:w-auto bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Simpan</button>
                    <button type="button" onclick="toggle_modal()" class="w-full sm:w-auto bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Batal</button>
                </div>
            </form>
        </div>
    </div>
<div id="modal-edit-item" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center p-4">
        <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-lg w-full max-w-md">
            <h2 class="text-lg font-bold mb-4">Edit Item</h2>
            <form id="edit-item-form" method="POST">
                @csrf
                @method('PUT')
                <input type="text" id="edit-judul-buku" name="Judul_buku" placeholder="Judul Buku" class="border border-gray-300 rounded px-2.5 py-1.5 mb-2 w-full text-sm sm:text-base">
                <input type="text" id="edit-penulis" name="Penulis" placeholder="Penulis" class="border border-gray-300 rounded px-2.5 py-1.5 mb-2 w-full text-sm sm:text-base">
                <input type="text" id="edit-penerbit" name="Penerbit" placeholder="Penerbit" class="border border-gray-300 rounded px-2.5 py-1.5 mb-2 w-full text-sm sm:text-base">
                <input type="number" id="edit-tahun-terbit" name="Tahun_terbit" placeholder="Tahun Terbit" class="border border-gray-300 rounded px-2.5 py-1.5 mb-2 w-full text-sm sm:text-base">
                <input type="text" id="edit-kategori" name="Kategori" placeholder="Kategori" class="border border-gray-300 rounded px-2.5 py-1.5 mb-2 w-full text-sm sm:text-base">
                <textarea id="edit-deskripsi" name="Deskripsi" placeholder="Deskripsi" class="border border-gray-300 rounded px-2.5 py-1.5 mb-3 w-full text-sm sm:text-base"></textarea>
                <div class="flex flex-col sm:flex-row gap-2">
                    <button type="submit" class="w-full sm:w-auto bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update</button>
                    <button type="button" onclick="document.getElementById('modal-edit-item').classList.add('hidden')" class="w-full sm:w-auto bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Batal</button>
                </div>
            </form>
        </div>
    </div>
    <script>
        function toggle_modal() {
            const modal = document.getElementById('modal-tambah-item');
            modal.classList.toggle('hidden');
            modal.classList.toggle('flex');
        }
        function toggle_edit(item) {
            const modal = document.getElementById('modal-edit-item');
            document.getElementById('edit-item-form').action = '/products/' + item.id;
            document.getElementById('edit-judul-buku').value = item.Judul_buku;
            document.getElementById('edit-penulis').value = item.Penulis;
            document.getElementById('edit-penerbit').value = item.Penerbit;
            document.getElementById('edit-tahun-terbit').value = item.Tahun_terbit;
            document.getElementById('edit-kategori').value = item.Kategori;
            document.getElementById('edit-deskripsi').value = item.Deskripsi;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    </script>
</body>
</html>