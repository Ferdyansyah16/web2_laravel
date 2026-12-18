<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Produk - Toko Buku</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #1f2937;
            margin: 20px;
        }
        .kop-laporan {
            text-align: center;
            border-bottom: 2px solid #111827;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .kop-laporan h1 {
            margin: 0 0 4px 0;
            font-size: 18px;
            text-transform: uppercase;
        }
        .kop-laporan p {
            margin: 0;
            font-size: 12px;
            color: #4b5563;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #111827;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f3f4f6;
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="kop-laporan">
        <h1>Laporan Data Produk</h1>
        <p>Toko Buku &mdash; Dicetak pada {{ now()->setTimezone('Asia/Jakarta')->format('d-m-Y H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 40px;">No</th>
                <th>Nama Barang</th>
                <th class="text-right" style="width: 110px;">Harga</th>
                <th class="text-center" style="width: 60px;">Stok</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $index => $product)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $product->Judul_buku }}</td>
                    <td class="text-right">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $product->stok }}</td>
                    <td>{{ $product->Deskripsi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data produk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
