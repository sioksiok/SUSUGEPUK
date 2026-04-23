<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenjualanHarian extends Model
{


    use HasFactory;

    protected $table = 'penjualan_harians';

    protected $fillable = [
        'produk_id',
        'qty',
        'harga_satuan',
        'catatan',
        'user_id',
    ];

    // ── Relasi ke Produk ─────────────────────────────────────────────────────
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    // ── Relasi ke User ───────────────────────────────────────────────────────
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // ── Accessor: Subtotal ───────────────────────────────────────────────────
    public function getSubtotalAttribute()
    {
        return $this->qty * $this->harga_satuan;
    }
}
