<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Produk - Toko Buku</title>
    <style>
        @page {
            margin: 24px 28px;
        }
        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 0;
            line-height: 1.45;
        }

        /* Kop Laporan */
        .kop-laporan {
            width: 100%;
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            border: none;
        }
        .kop-table td {
            border: none;
            padding: 0;
            vertical-align: bottom;
        }
        .brand-label {
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #4f46e5;
            margin: 0 0 3px 0;
        }
        .kop-laporan h1 {
            margin: 0;
            font-size: 20px;
            font-weight: bold;
            color: #0f172a;
            letter-spacing: 0.3px;
        }
        .meta-info {
            text-align: right;
            font-size: 10px;
            color: #64748b;
            line-height: 1.5;
        }
        .meta-info strong {
            color: #334155;
        }

        /* Tabel Data */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #cbd5e1;
        }
        table.data-table thead th {
            background-color: #1e293b;
            color: #ffffff;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 9px 10px;
            border: 1px solid #1e293b;
            text-align: left;
        }
        table.data-table tbody td {
            padding: 8px 10px;
            border-bottom: 1px solid #e2e8f0;
            border-left: 1px solid #e2e8f0;
            border-right: 1px solid #e2e8f0;
            vertical-align: top;
            font-size: 10.5px;
            color: #334155;
        }
        table.data-table tbody tr.zebra td {
            background-color: #f8fafc;
        }
        .product-title {
            font-weight: bold;
            color: #0f172a;
        }
        .price {
            font-weight: bold;
            color: #0f172a;
            white-space: nowrap;
        }
        .stock-badge {
            display: inline-block;
            padding: 2px 7px;
            font-size: 10px;
            font-weight: bold;
            border-radius: 3px;
        }
        .stock-ok {
            background-color: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }
        .stock-empty {
            background-color: #fff1f2;
            color: #be123c;
            border: 1px solid #fecdd3;
        }
        .desc {
            color: #475569;
            font-size: 10px;
            line-height: 1.4;
        }
        .empty-state {
            padding: 24px 10px !important;
            color: #64748b !important;
            font-style: italic;
        }

        /* Utilitas */
        .text-center {
            text-align: center !important;
        }
        .text-right {
            text-align: right !important;
        }

        /* Footer */
        .footer {
            margin-top: 16px;
            padding-top: 8px;
            border-top: 1px solid #e2e8f0;
            font-size: 9px;
            color: #94a3b8;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="kop-laporan">
        <table class="kop-table">
            <tr>
                <td>
                    <p class="brand-label">Toko Buku</p>
                    <h1>Laporan Data Produk</h1>
                </td>
                <td class="meta-info">
                    Dicetak pada:<br>
                    <strong>{{ now()->setTimezone('Asia/Jakarta')->format('d-m-Y H:i') }} WIB</strong>
                </td>
            </tr>
        </table>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th class="text-center" style="width: 36px;">No</th>
                <th style="width: 28%;">Nama Barang</th>
                <th class="text-right" style="width: 110px;">Harga</th>
                <th class="text-center" style="width: 60px;">Stok</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $index => $product)
                <tr class="{{ $index % 2 === 1 ? 'zebra' : '' }}">
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="product-title">{{ $product->Judul_buku }}</td>
                    <td class="text-right price">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                    <td class="text-center">
                        <span class="stock-badge {{ $product->stok > 0 ? 'stock-ok' : 'stock-empty' }}">
                            {{ $product->stok }}
                        </span>
                    </td>
                    <td class="desc">{{ $product->Deskripsi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center empty-state">Belum ada data produk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Toko Buku &mdash; Dokumen dicetak otomatis oleh sistem
    </div>
</body>
</html>