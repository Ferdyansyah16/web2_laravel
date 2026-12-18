<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Riwayat Transaksi - Toko Buku</title>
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
            margin-bottom: 16px;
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
        .ringkasan {
            margin-bottom: 14px;
            font-size: 12px;
        }
        .ringkasan span {
            display: inline-block;
            margin-right: 20px;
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
        tfoot td {
            background-color: #f9fafb;
            font-weight: bold;
        }
        ul.item-list {
            margin: 0;
            padding-left: 16px;
        }
        ul.item-list li {
            margin-bottom: 2px;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .mono {
            font-family: "Courier New", Courier, monospace;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="kop-laporan">
        <h1>Laporan Riwayat Transaksi</h1>
        <p>Toko Buku &mdash; Dicetak pada {{ now()->setTimezone('Asia/Jakarta')->format('d-m-Y H:i') }} WIB</p>
    </div>

    <div class="ringkasan">
        <span><strong>Total Transaksi:</strong> {{ $transactions->count() }}</span>
        <span><strong>Total Pendapatan:</strong> Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</span>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 36px;">No</th>
                <th style="width: 120px;">Waktu Transaksi</th>
                <th style="width: 130px;">Nomor Nota</th>
                <th>Daftar Item &amp; Kuantitas</th>
                <th class="text-right" style="width: 120px;">Total Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $index => $transaction)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $transaction->created_at->setTimezone('Asia/Jakarta')->format('d-m-Y H:i') }} WIB</td>
                    <td class="mono">{{ $transaction->nomor_nota }}</td>
                    <td>
                        <ul class="item-list">
                            @foreach ($transaction->details as $detail)
                                <li>
                                    {{ $detail->product ? $detail->product->Judul_buku : 'Produk dihapus' }}
                                    ({{ $detail->quantity }}x @ Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }})
                                </li>
                            @endforeach
                        </ul>
                    </td>
                    <td class="text-right">Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada transaksi tercatat.</td>
                </tr>
            @endforelse
        </tbody>
        @if ($transactions->isNotEmpty())
            <tfoot>
                <tr>
                    <td colspan="4" class="text-right">Grand Total Pendapatan</td>
                    <td class="text-right">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>
</body>
</html>

