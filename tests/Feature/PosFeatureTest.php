<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function createProduct(array $overrides = []): Product
    {
        return Product::create(array_merge([
            'Judul_buku' => 'Laravel Praktis',
            'Penulis' => 'Budi Santoso',
            'Penerbit' => 'Informatika',
            'Tahun_terbit' => 2026,
            'Kategori' => 'Pemrograman',
            'harga' => 75000,
            'stok' => 10,
            'Deskripsi' => 'Panduan lengkap Laravel.',
        ], $overrides));
    }

    public function test_guest_is_redirected_from_protected_pos_routes(): void
    {
        $this->get(route('products.pdf'))->assertRedirect(route('login'));
        $this->get(route('transactions.index'))->assertRedirect(route('login'));
        $this->post(route('transactions.store'))->assertRedirect(route('login'));
        $this->get(route('transactions.history'))->assertRedirect(route('login'));
        $this->get(route('transactions.pdf'))->assertRedirect(route('login'));
    }

    public function test_products_index_and_pdf_download_work(): void
    {
        $user = User::factory()->create();
        $product = $this->createProduct();

        $indexResponse = $this->actingAs($user)->get(route('products.index'));
        $indexResponse->assertOk()
            ->assertSee('Simpan sebagai PDF')
            ->assertSee(route('products.pdf'))
            ->assertSee($product->Judul_buku)
            ->assertSee('Rp 75.000');

        $pdfView = view('products.product_pdf', ['products' => collect([$product])])->render();
        $this->assertStringContainsString('border-collapse: collapse', $pdfView);
        $this->assertStringContainsString('Nama Barang', $pdfView);
        $this->assertStringContainsString('Rp 75.000', $pdfView);
        $this->assertStringNotContainsString('<nav', $pdfView);

        $pdfResponse = $this->actingAs($user)->get(route('products.pdf'));
        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));
        $this->assertStringContainsString('laporan-data-produk.pdf', (string) $pdfResponse->headers->get('content-disposition'));
        $this->assertStringStartsWith('%PDF-', $pdfResponse->getContent());
    }

    public function test_transaction_index_only_shows_in_stock_products(): void
    {
        $user = User::factory()->create();
        $inStock = $this->createProduct(['Judul_buku' => 'Buku Tersedia', 'stok' => 5]);
        $outOfStock = $this->createProduct(['Judul_buku' => 'Buku Habis', 'stok' => 0]);

        $response = $this->actingAs($user)->get(route('transactions.index'));
        $response->assertOk()
            ->assertSee($inStock->Judul_buku)
            ->assertDontSee($outOfStock->Judul_buku);
    }

    public function test_transaction_store_fails_when_quantity_exceeds_stock(): void
    {
        $user = User::factory()->create();
        $product = $this->createProduct(['stok' => 3]);

        $response = $this->actingAs($user)
            ->from(route('transactions.index'))
            ->post(route('transactions.store'), [
                'product_id' => $product->id,
                'quantity' => 5,
            ]);

        $response->assertRedirect(route('transactions.index'))
            ->assertSessionHasErrors('quantity_error');

        $this->assertDatabaseCount('transactions', 0);
        $this->assertDatabaseCount('transaction_details', 0);
        $this->assertSame(3, $product->fresh()->stok);
    }

    public function test_transaction_store_succeeds_decrements_stock_and_appears_in_history_and_pdf(): void
    {
        $user = User::factory()->create();
        $product = $this->createProduct(['harga' => 50000, 'stok' => 10]);

        $response = $this->actingAs($user)->post(route('transactions.store'), [
            'product_id' => $product->id,
            'quantity' => 4,
        ]);

        $response->assertRedirect(route('transactions.index'))
            ->assertSessionHas('success', 'Transaksi berhasil disimpan');

        $this->assertSame(6, $product->fresh()->stok);
        $this->assertDatabaseCount('transactions', 1);
        $this->assertDatabaseCount('transaction_details', 1);

        $transaction = Transaction::first();
        $this->assertStringStartsWith('TRX', $transaction->nomor_nota);
        $this->assertSame(200000, $transaction->total_harga);

        $detail = TransactionDetail::first();
        $this->assertSame($transaction->id, $detail->transaction_id);
        $this->assertSame($product->id, $detail->product_id);
        $this->assertSame(4, $detail->quantity);
        $this->assertSame(50000, $detail->harga_satuan);
        $this->assertSame(200000, $detail->subtotal);

        $historyResponse = $this->actingAs($user)->get(route('transactions.history'));
        $historyResponse->assertOk()
            ->assertSee('Simpan sebagai PDF')
            ->assertSee(route('transactions.pdf'))
            ->assertSee($transaction->nomor_nota)
            ->assertSee($product->Judul_buku)
            ->assertSee('Rp 200.000')
            ->assertSee('WIB');

        $transactions = Transaction::with('details.product')->latest()->get();
        $historyPdfView = view('transactions.history_pdf', [
            'transactions' => $transactions,
            'totalPendapatan' => $transactions->sum('total_harga'),
        ])->render();
        $this->assertStringContainsString('border-collapse: collapse', $historyPdfView);
        $this->assertStringContainsString('Laporan Riwayat Transaksi', $historyPdfView);
        $this->assertStringContainsString('Grand Total Pendapatan', $historyPdfView);
        $this->assertStringContainsString('Rp 200.000', $historyPdfView);
        $this->assertStringNotContainsString('<nav', $historyPdfView);

        $historyPdfResponse = $this->actingAs($user)->get(route('transactions.pdf'));
        $historyPdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $historyPdfResponse->headers->get('content-type'));
        $this->assertStringContainsString('laporan-riwayat-transaksi.pdf', (string) $historyPdfResponse->headers->get('content-disposition'));
        $this->assertStringStartsWith('%PDF-', $historyPdfResponse->getContent());
    }

    public function test_history_shows_empty_message_when_no_transactions(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('transactions.history'))
            ->assertOk()
            ->assertSee('Belum ada transaksi tercatat.')
            ->assertSee(route('transactions.pdf'));
    }
}
