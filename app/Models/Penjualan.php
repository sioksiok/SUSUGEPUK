<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    // 🔥 WAJIB: SESUAIKAN NAMA TABEL DI DATABASE
    protected $table = 'penjualans'; // ⬅️ ubah kalau beda

    protected $fillable = [
        'tanggal',
        'produk_id',
        'qty',
        'harga',
        'lokasi'
    ];

    // 🔥 RELASI KE PRODUK
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }
}
