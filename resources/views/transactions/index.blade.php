<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <title>Transaksi Kasir - Toko Buku</title>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
    @include('navbar')

    <main class="w-full max-w-2xl mx-auto p-4 sm:p-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-7">
            <h1 class="text-xl font-bold text-slate-900 mb-1 flex items-center gap-2">
                <span class="material-icons text-indigo-600" aria-hidden="true">point_of_sale</span>
                Input Transaksi Kasir
            </h1>
            <p class="text-sm text-slate-500 mb-6">Pilih produk yang tersedia dan masukkan jumlah pembelian.</p>

            @if (session('success'))
                <div role="status" class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl mb-4 text-sm flex items-center gap-2">
                    <span class="material-icons text-base text-emerald-600" aria-hidden="true">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->has('quantity_error'))
                <div role="alert" class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl mb-4 text-sm flex items-center gap-2">
                    <span class="material-icons text-base text-rose-600" aria-hidden="true">error</span>
                    <span>{{ $errors->first('quantity_error') }}</span>
                </div>
            @endif

            @if ($errors->any() && !$errors->has('quantity_error'))
                <div role="alert" class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl mb-4 text-sm">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($products->isEmpty())
                <div class="bg-amber-50 border border-amber-200 text-amber-800 px-4 py-4 rounded-xl text-sm">
                    Belum ada produk dengan stok tersedia. Silakan tambah produk atau perbarui stok di halaman
                    <a href="{{ route('products.index') }}" class="font-semibold underline">Item/Produk</a>.
                </div>
            @else
                <form action="{{ route('transactions.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label for="product_id" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Pilih Produk <span class="text-rose-600" aria-hidden="true">*</span>
                        </label>
                        <select id="product_id" name="product_id" required
                                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                            <option value="">-- Pilih Produk --</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->Judul_buku }} (Stok: {{ $product->stok }} - Rp {{ number_format($product->harga, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="quantity" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Jumlah (Quantity) <span class="text-rose-600" aria-hidden="true">*</span>
                        </label>
                        <input type="number" id="quantity" name="quantity" min="1" value="{{ old('quantity', 1) }}" required
                               @if ($errors->has('quantity_error')) aria-invalid="true" @endif
                               class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm py-2.5 px-6 rounded-xl shadow-sm transition cursor-pointer">
                            <span class="material-icons text-base" aria-hidden="true">save</span>
                            Simpan Transaksi
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </main>
</body>
</html>
