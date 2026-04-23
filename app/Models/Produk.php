<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produks';

    protected $fillable = [
        'nama',
        'harga',
        'stok',
    ];

    // RELASI
    public function stokMasuks()
    {
        return $this->hasMany(StokMasuk::class, 'produk_id');
    }

    public function stokKeluars()
    {
        return $this->hasMany(StokKeluar::class, 'produk_id');
    }
}
