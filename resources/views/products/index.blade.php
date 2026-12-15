<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <title>Toko Buku</title>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
    @include('navbar')
    <main class="w-full max-w-6xl mx-auto p-4 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
            <h1 class="text-xl font-bold text-slate-900">Daftar Produk / Buku</h1>
            <div class="flex flex-col sm:flex-row gap-2.5">
                <button type="button" onclick="toggle_modal()" class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm py-2.5 px-4 rounded-xl shadow-sm transition cursor-pointer">
                    <span class="material-icons text-base" aria-hidden="true">add</span>
                    Tambah Buku
                </button>
                <a href="{{ route('products.pdf') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 bg-rose-600 hover:bg-rose-700 text-white font-semibold text-sm py-2.5 px-4 rounded-xl shadow-sm transition">
                    <span class="material-icons text-base" aria-hidden="true">picture_as_pdf</span>
                    Simpan sebagai PDF
                </a>
            </div>
        </div>

        @if (session('success'))
            <div role="status" class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl mb-4 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl mb-4 text-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div tabindex="0" role="region" aria-label="Tabel Daftar Produk" class="w-full overflow-x-auto bg-white rounded-2xl border border-slate-200 shadow-sm">
            <table class="w-full border-collapse text-sm">
                <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="border-b border-slate-200 p-3.5 text-left">Judul Buku</th>
                        <th class="border-b border-slate-200 p-3.5 text-left">Penulis</th>
                        <th class="border-b border-slate-200 p-3.5 text-left">Penerbit</th>
                        <th class="border-b border-slate-200 p-3.5 text-center">Tahun Terbit</th>
                        <th class="border-b border-slate-200 p-3.5 text-left">Kategori</th>
                        <th class="border-b border-slate-200 p-3.5 text-right">Harga</th>
                        <th class="border-b border-slate-200 p-3.5 text-center">Stok</th>
                        <th class="border-b border-slate-200 p-3.5 text-left">Deskripsi</th>
                        <th class="border-b border-slate-200 p-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($products as $product)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="p-3.5 font-semibold text-slate-900">{{ $product->Judul_buku }}</td>
                            <td class="p-3.5 text-slate-600">{{ $product->Penulis }}</td>
                            <td class="p-3.5 text-slate-600">{{ $product->Penerbit }}</td>
                            <td class="p-3.5 text-center text-slate-600">{{ $product->Tahun_terbit }}</td>
                            <td class="p-3.5">
                                <span class="inline-block px-2.5 py-0.5 rounded-lg text-xs font-medium bg-slate-100 text-slate-700">{{ $product->Kategori }}</span>
                            </td>
                            <td class="p-3.5 text-right whitespace-nowrap font-semibold text-slate-900">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                            <td class="p-3.5 text-center">
                                <span class="inline-block px-2.5 py-0.5 rounded-lg text-xs font-semibold {{ $product->stok > 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                    {{ $product->stok }}
                                </span>
                            </td>
                            <td class="p-3.5 text-slate-600">{{ $product->Deskripsi }}</td>
                            <td class="p-3.5 text-center">
                                <div class="flex flex-col sm:flex-row gap-1.5 justify-center">
                                    <button type="button" data-product="{{ $product->toJson() }}" onclick="toggle_edit(this)" class="inline-flex items-center justify-center gap-1 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 font-semibold py-1.5 px-2.5 rounded-lg text-xs transition cursor-pointer">
                                        <span class="material-icons text-sm" aria-hidden="true">edit</span>
                                        Edit
                                    </button>
                                    <button type="button" onclick="if(confirm('Hapus Item?')) { document.getElementById('form-hapus-{{ $product->id }}').submit(); }" class="inline-flex items-center justify-center gap-1 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-semibold py-1.5 px-2.5 rounded-lg text-xs transition cursor-pointer">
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
                            <td colspan="9" class="p-6 text-center text-slate-500">Belum ada data produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>

    <div id="modal-tambah-item" class="fixed inset-0 bg-slate-900/50 hidden items-center justify-center p-4 z-50">
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-lg w-full max-w-md max-h-[90vh] overflow-y-auto">
            <h2 class="text-lg font-bold text-slate-900 mb-4">Tambah Item Baru</h2>
            <form action="{{ route('products.store') }}" method="POST" class="space-y-3">
                @csrf
                <input type="text" name="Judul_buku" placeholder="Judul Buku" required class="border border-slate-300 rounded-xl px-3.5 py-2 w-full text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                <input type="text" name="Penulis" placeholder="Penulis" required class="border border-slate-300 rounded-xl px-3.5 py-2 w-full text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                <input type="text" name="Penerbit" placeholder="Penerbit" required class="border border-slate-300 rounded-xl px-3.5 py-2 w-full text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                <div class="grid grid-cols-2 gap-2.5">
                    <input type="number" name="Tahun_terbit" placeholder="Tahun Terbit" required class="border border-slate-300 rounded-xl px-3.5 py-2 w-full text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                    <input type="text" name="Kategori" placeholder="Kategori" required class="border border-slate-300 rounded-xl px-3.5 py-2 w-full text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <input type="number" name="harga" min="0" placeholder="Harga (Rp)" required class="border border-slate-300 rounded-xl px-3.5 py-2 w-full text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                    <input type="number" name="stok" min="0" placeholder="Stok" required class="border border-slate-300 rounded-xl px-3.5 py-2 w-full text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                </div>
                <textarea name="Deskripsi" placeholder="Deskripsi" required class="border border-slate-300 rounded-xl px-3.5 py-2 w-full text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500"></textarea>
                <div class="flex flex-col sm:flex-row gap-2 pt-2">
                    <button type="submit" class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm py-2 px-4 rounded-xl transition cursor-pointer">Simpan</button>
                    <button type="button" onclick="toggle_modal()" class="w-full sm:w-auto bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm py-2 px-4 rounded-xl transition cursor-pointer">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modal-edit-item" class="fixed inset-0 bg-slate-900/50 hidden items-center justify-center p-4 z-50">
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-lg w-full max-w-md max-h-[90vh] overflow-y-auto">
            <h2 class="text-lg font-bold text-slate-900 mb-4">Edit Item</h2>
            <form id="edit-item-form" method="POST" class="space-y-3">
                @csrf
                @method('PUT')
                <input type="text" id="edit-judul-buku" name="Judul_buku" placeholder="Judul Buku" required class="border border-slate-300 rounded-xl px-3.5 py-2 w-full text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                <input type="text" id="edit-penulis" name="Penulis" placeholder="Penulis" required class="border border-slate-300 rounded-xl px-3.5 py-2 w-full text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                <input type="text" id="edit-penerbit" name="Penerbit" placeholder="Penerbit" required class="border border-slate-300 rounded-xl px-3.5 py-2 w-full text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                <div class="grid grid-cols-2 gap-2.5">
                    <input type="number" id="edit-tahun-terbit" name="Tahun_terbit" placeholder="Tahun Terbit" required class="border border-slate-300 rounded-xl px-3.5 py-2 w-full text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                    <input type="text" id="edit-kategori" name="Kategori" placeholder="Kategori" required class="border border-slate-300 rounded-xl px-3.5 py-2 w-full text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <input type="number" id="edit-harga" name="harga" min="0" placeholder="Harga (Rp)" required class="border border-slate-300 rounded-xl px-3.5 py-2 w-full text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                    <input type="number" id="edit-stok" name="stok" min="0" placeholder="Stok" required class="border border-slate-300 rounded-xl px-3.5 py-2 w-full text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                </div>
                <textarea id="edit-deskripsi" name="Deskripsi" placeholder="Deskripsi" required class="border border-slate-300 rounded-xl px-3.5 py-2 w-full text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500"></textarea>
                <div class="flex flex-col sm:flex-row gap-2 pt-2">
                    <button type="submit" class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm py-2 px-4 rounded-xl transition cursor-pointer">Update</button>
                    <button type="button" onclick="close_edit()" class="w-full sm:w-auto bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm py-2 px-4 rounded-xl transition cursor-pointer">Batal</button>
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
        function toggle_edit(button) {
            const item = JSON.parse(button.dataset.product);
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
