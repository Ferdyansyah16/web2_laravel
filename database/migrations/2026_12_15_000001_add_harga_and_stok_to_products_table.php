<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'harga')) {
                $table->integer('harga')->default(0)->after('Kategori');
            }
            if (! Schema::hasColumn('products', 'stok')) {
                $table->integer('stok')->default(0)->after('harga');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $columns = array_filter(['harga', 'stok'], fn ($col) => Schema::hasColumn('products', $col));
            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
