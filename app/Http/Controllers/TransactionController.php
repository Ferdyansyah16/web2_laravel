<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $products = Product::where('stok', '>', 0)->get();

        return view('transactions.index', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:1',
        ]);

        $quantity = (int) $request->quantity;
        $product = Product::findOrFail($request->product_id);

        if ($product->stok < $quantity) {
            return back()
                ->withErrors(['quantity_error' => 'Stok tidak mencukupi'])
                ->withInput();
        }

        DB::transaction(function () use ($product, $quantity) {
            $subtotal = $product->harga * $quantity;
            $nomorNota = 'TRX' . strtoupper(uniqid());

            $transaction = Transaction::create([
                'nomor_nota' => $nomorNota,
                'total_harga' => $subtotal,
            ]);

            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'harga_satuan' => $product->harga,
                'subtotal' => $subtotal,
            ]);

            $product->decrement('stok', $quantity);
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil disimpan');
    }

    public function history()
    {
        $transactions = Transaction::with('details.product')->latest()->get();

        return view('transactions.history', compact('transactions'));
    }

    public function downloadPdf()
    {
        $transactions = Transaction::with('details.product')->latest()->get();
        $totalPendapatan = $transactions->sum('total_harga');
        $pdf = Pdf::loadView('transactions.history_pdf', compact('transactions', 'totalPendapatan'));

        return $pdf->download('laporan-riwayat-transaksi.pdf');
    }
}

