<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\Produk;

class PenjualanController extends Controller
{
    // 📝 TAMPIL FORM
    public function create()
    {
        // 🔥 WAJIB: ambil data produk dari database
        $produk = Produk::all();

        return view('form_penjualan', compact('produk'));
    }

    // 💾 SIMPAN DATA
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'produk_id' => 'required',
            'qty' => 'required|numeric|min:1',
            'harga' => 'required|numeric|min:0',
            'lokasi' => 'required'
        ]);

        // SIMPAN DATA
        Penjualan::create([
            'tanggal' => $request->tanggal,
            'produk_id' => $request->produk_id,
            'qty' => $request->qty,
            'harga' => $request->harga,
            'lokasi' => $request->lokasi
        ]);

        // 🔥 OPTIONAL: KURANGI STOK (AMAN)
        $produk = Produk::find($request->produk_id);

        if ($produk) {
            // kalau tidak ada kolom stok, bagian ini aman dihapus
            if (isset($produk->stok)) {
                if ($produk->stok >= $request->qty) {
                    $produk->stok -= $request->qty;
                    $produk->save();
                }
            }
        }

        return redirect()->route('penjualan.harian')
            ->with('success', 'Penjualan berhasil ditambahkan!');
    }
}
