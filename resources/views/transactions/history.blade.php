<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <title>Riwayat Transaksi - Toko Buku</title>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
    @include('navbar')

    <main class="w-full max-w-6xl mx-auto p-4 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
            <h1 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                <span class="material-icons text-indigo-600" aria-hidden="true">receipt_long</span>
                Riwayat Transaksi
            </h1>
            <div class="flex flex-col sm:flex-row gap-2.5">
                <a href="{{ route('transactions.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm py-2.5 px-4 rounded-xl shadow-sm transition">
                    <span class="material-icons text-base" aria-hidden="true">add_shopping_cart</span>
                    Transaksi Baru
                </a>
                <a href="{{ route('transactions.pdf') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 bg-rose-600 hover:bg-rose-700 text-white font-semibold text-sm py-2.5 px-4 rounded-xl shadow-sm transition">
                    <span class="material-icons text-base" aria-hidden="true">picture_as_pdf</span>
                    Simpan sebagai PDF
                </a>
            </div>
        </div>

        @if ($transactions->isEmpty())
            <div class="bg-white border border-slate-200 rounded-2xl p-8 text-center text-slate-500 shadow-sm">
                <span class="material-icons text-4xl text-slate-300 mb-2 block" aria-hidden="true">inbox</span>
                <p class="text-base font-semibold text-slate-700">Belum ada transaksi tercatat.</p>
                <p class="text-sm mt-1">Silakan lakukan transaksi di menu <a href="{{ route('transactions.index') }}" class="text-indigo-600 underline font-semibold">Transaksi</a>.</p>
            </div>
        @else
            <div tabindex="0" role="region" aria-label="Tabel Riwayat Transaksi" class="w-full overflow-x-auto bg-white rounded-2xl shadow-sm border border-slate-200">
                <table class="w-full border-collapse text-sm">
                    <thead class="bg-slate-50 text-slate-600 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="border-b border-slate-200 p-3.5 text-left">Waktu Transaksi</th>
                            <th class="border-b border-slate-200 p-3.5 text-left">Nomor Nota</th>
                            <th class="border-b border-slate-200 p-3.5 text-left">Daftar Item &amp; Kuantitas</th>
                            <th class="border-b border-slate-200 p-3.5 text-right">Total Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($transactions as $transaction)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="p-3.5 whitespace-nowrap text-slate-600">
                                    {{ $transaction->created_at->setTimezone('Asia/Jakarta')->format('d-m-Y H:i') }} WIB
                                </td>
                                <td class="p-3.5 whitespace-nowrap">
                                    <span class="inline-block px-2.5 py-0.5 rounded-lg bg-slate-100 text-slate-800 font-mono text-xs font-semibold">
                                        {{ $transaction->nomor_nota }}
                                    </span>
                                </td>
                                <td class="p-3.5 text-slate-700">
                                    <ul class="list-disc pl-5 space-y-1">
                                        @foreach ($transaction->details as $detail)
                                            <li>
                                                {{ $detail->product ? $detail->product->Judul_buku : 'Produk dihapus' }}
                                                &times; {{ $detail->quantity }}
                                                <span class="text-xs text-slate-500">(Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }})</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="p-3.5 text-right font-semibold text-slate-900 whitespace-nowrap">
                                    Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </main>
</body>
</html>
