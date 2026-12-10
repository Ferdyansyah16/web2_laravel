<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'Judul_buku',
        'Penulis',
        'Penerbit',
        'Tahun_terbit',
        'Kategori',
        'harga',
        'stok',
        'Deskripsi',
    ];
}
