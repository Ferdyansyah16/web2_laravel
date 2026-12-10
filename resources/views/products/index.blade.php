<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <title>Data Produk - Toko Buku</title>
</head>
<body class="bg-gray-50 min-h-screen">
    @include('navbar')
    <main class="w-full max-w-6xl mx-auto p-4 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
            <h1 class="text-xl font-bold text-gray-800">Daftar Produk / Buku</h1>
            <div class="flex flex-col sm:flex-row gap-2">
                <button type="button" onclick="toggle_modal()" class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                    <span class="material-icons text-base" aria-hidden="true">add</span>
                    Tambah Item
                </button>
                <a href="{{ route('products.pdf') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                    <span class="material-icons text-base" aria-hidden="true">picture_as_pdf</span>
                    Simpan sebagai PDF
                </a>
            </div>
        </div>

        @if (session('success'))
            <div role="status" class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded-lg mb-4 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div tabindex="0" role="region" aria-label="Tabel Daftar Produk" class="w-full overflow-x-auto bg-white rounded-xl shadow-sm border border-gray-200">
            <table class="w-full border-collapse text-sm sm:text-base">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="border-b border-gray-300 p-3 text-left">Judul Buku</th>
                        <th class="border-b border-gray-300 p-3 text-left">Penulis</th>
                        <th class="border-b border-gray-300 p-3 text-left">Penerbit</th>
                        <th class="border-b border-gray-300 p-3 text-left">Tahun</th>
                        <th class="border-b border-gray-300 p-3 text-left">Kategori</th>
                        <th class="border-b border-gray-300 p-3 text-right">Harga</th>
                        <th class="border-b border-gray-300 p-3 text-center">Stok</th>
                        <th class="border-b border-gray-300 p-3 text-left">Deskripsi</th>
                        <th class="border-b border-gray-300 p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($products as $product)
                        <tr class="hover:bg-gray-50">
                            <td class="p-3 font-medium text-gray-900">{{ $product->Judul_buku }}</td>
                            <td class="p-3 text-gray-700">{{ $product->Penulis }}</td>
                            <td class="p-3 text-gray-700">{{ $product->Penerbit }}</td>
                            <td class="p-3 text-gray-700">{{ $product->Tahun_terbit }}</td>
                            <td class="p-3 text-gray-700">{{ $product->Kategori }}</td>
                            <td class="p-3 text-right whitespace-nowrap text-gray-800">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                            <td class="p-3 text-center text-gray-800">{{ $product->stok }}</td>
                            <td class="p-3 text-gray-700">{{ $product->Deskripsi }}</td>
                            <td class="p-3 text-center">
                                <div class="flex flex-col sm:flex-row gap-2 justify-center">
                                    <button type="button" onclick="toggle_edit({{ $product }})" class="inline-flex items-center justify-center gap-1 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-1 px-2.5 rounded transition text-sm">
                                        <span class="material-icons text-sm" aria-hidden="true">edit</span>
                                        Edit
                                    </button>
                                    <button type="button" onclick="if(confirm('Hapus Item?')) { document.getElementById('form-hapus-{{ $product->id }}').submit(); }" class="inline-flex items-center justify-center gap-1 bg-red-500 hover:bg-red-600 text-white font-semibold py-1 px-2.5 rounded transition text-sm">
                                        <span class="material-icons text-sm" aria-hidden="true">delete</span>
                                        Hapus
                                    </button>
                                    <form id="form-hapus-{{ $product->id }}" action="{{ route('products.destroy', $product->id) }}" method="POST" class="hidden">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="p-6 text-center text-gray-500">Belum ada data produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>

    <div id="modal-tambah-item" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center p-4 z-50">
        <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-lg w-full max-w-md max-h-[90vh] overflow-y-auto">
            <h2 class="text-lg font-bold mb-4">Tambah Item Baru</h2>
            <form action="{{ route('products.store') }}" method="POST" class="space-y-2.5">
                @csrf
                <div>
                    <label for="add-judul-buku" class="block text-sm font-medium text-gray-700 mb-1">Judul Buku</label>
                    <input type="text" id="add-judul-buku" name="Judul_buku" required class="border border-gray-300 rounded px-2.5 py-1.5 w-full text-sm sm:text-base">
                </div>
                <div>
                    <label for="add-penulis" class="block text-sm font-medium text-gray-700 mb-1">Penulis</label>
                    <input type="text" id="add-penulis" name="Penulis" required class="border border-gray-300 rounded px-2.5 py-1.5 w-full text-sm sm:text-base">
                </div>
                <div>
                    <label for="add-penerbit" class="block text-sm font-medium text-gray-700 mb-1">Penerbit</label>
                    <input type="text" id="add-penerbit" name="Penerbit" required class="border border-gray-300 rounded px-2.5 py-1.5 w-full text-sm sm:text-base">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label for="add-tahun-terbit" class="block text-sm font-medium text-gray-700 mb-1">Tahun Terbit</label>
                        <input type="number" id="add-tahun-terbit" name="Tahun_terbit" required class="border border-gray-300 rounded px-2.5 py-1.5 w-full text-sm sm:text-base">
                    </div>
                    <div>
                        <label for="add-kategori" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                        <input type="text" id="add-kategori" name="Kategori" required class="border border-gray-300 rounded px-2.5 py-1.5 w-full text-sm sm:text-base">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label for="add-harga" class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                        <input type="number" id="add-harga" name="harga" min="0" required class="border border-gray-300 rounded px-2.5 py-1.5 w-full text-sm sm:text-base">
                    </div>
                    <div>
                        <label for="add-stok" class="block text-sm font-medium text-gray-700 mb-1">Stok</label>
                        <input type="number" id="add-stok" name="stok" min="0" required class="border border-gray-300 rounded px-2.5 py-1.5 w-full text-sm sm:text-base">
                    </div>
                </div>
                <div>
                    <label for="add-deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea id="add-deskripsi" name="Deskripsi" required class="border border-gray-300 rounded px-2.5 py-1.5 w-full text-sm sm:text-base"></textarea>
                </div>
                <div class="flex flex-col sm:flex-row gap-2 pt-2">
                    <button type="submit" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Simpan</button>
                    <button type="button" onclick="toggle_modal()" class="w-full sm:w-auto bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modal-edit-item" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center p-4 z-50">
        <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-lg w-full max-w-md max-h-[90vh] overflow-y-auto">
            <h2 class="text-lg font-bold mb-4">Edit Item</h2>
            <form id="edit-item-form" method="POST" class="space-y-2.5">
                @csrf
                @method('PUT')
                <div>
                    <label for="edit-judul-buku" class="block text-sm font-medium text-gray-700 mb-1">Judul Buku</label>
                    <input type="text" id="edit-judul-buku" name="Judul_buku" required class="border border-gray-300 rounded px-2.5 py-1.5 w-full text-sm sm:text-base">
                </div>
                <div>
                    <label for="edit-penulis" class="block text-sm font-medium text-gray-700 mb-1">Penulis</label>
                    <input type="text" id="edit-penulis" name="Penulis" required class="border border-gray-300 rounded px-2.5 py-1.5 w-full text-sm sm:text-base">
                </div>
                <div>
                    <label for="edit-penerbit" class="block text-sm font-medium text-gray-700 mb-1">Penerbit</label>
                    <input type="text" id="edit-penerbit" name="Penerbit" required class="border border-gray-300 rounded px-2.5 py-1.5 w-full text-sm sm:text-base">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label for="edit-tahun-terbit" class="block text-sm font-medium text-gray-700 mb-1">Tahun Terbit</label>
                        <input type="number" id="edit-tahun-terbit" name="Tahun_terbit" required class="border border-gray-300 rounded px-2.5 py-1.5 w-full text-sm sm:text-base">
                    </div>
                    <div>
                        <label for="edit-kategori" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                        <input type="text" id="edit-kategori" name="Kategori" required class="border border-gray-300 rounded px-2.5 py-1.5 w-full text-sm sm:text-base">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label for="edit-harga" class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                        <input type="number" id="edit-harga" name="harga" min="0" required class="border border-gray-300 rounded px-2.5 py-1.5 w-full text-sm sm:text-base">
                    </div>
                    <div>
                        <label for="edit-stok" class="block text-sm font-medium text-gray-700 mb-1">Stok</label>
                        <input type="number" id="edit-stok" name="stok" min="0" required class="border border-gray-300 rounded px-2.5 py-1.5 w-full text-sm sm:text-base">
                    </div>
                </div>
                <div>
                    <label for="edit-deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea id="edit-deskripsi" name="Deskripsi" required class="border border-gray-300 rounded px-2.5 py-1.5 w-full text-sm sm:text-base"></textarea>
                </div>
                <div class="flex flex-col sm:flex-row gap-2 pt-2">
                    <button type="submit" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update</button>
                    <button type="button" onclick="close_edit()" class="w-full sm:w-auto bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Batal</button>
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
            document.getElementById('edit-judul-buku').value = item.Judul_buku ?? '';
            document.getElementById('edit-penulis').value = item.Penulis ?? '';
            document.getElementById('edit-penerbit').value = item.Penerbit ?? '';
            document.getElementById('edit-tahun-terbit').value = item.Tahun_terbit ?? '';
            document.getElementById('edit-kategori').value = item.Kategori ?? '';
            document.getElementById('edit-harga').value = item.harga ?? 0;
            document.getElementById('edit-stok').value = item.stok ?? 0;
            document.getElementById('edit-deskripsi').value = item.Deskripsi ?? '';
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function close_edit() {
            const modal = document.getElementById('modal-edit-item');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
</body>
</html>
