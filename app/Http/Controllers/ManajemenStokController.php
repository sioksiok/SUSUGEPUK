<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\StokMasuk;
use App\Models\StokKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ManajemenStokController extends Controller
{
    public function index()
    {
        $produks = Produk::orderBy('nama', 'asc')->get();

        $totalStok = Produk::sum('stok');
        $totalStokMasuk = StokMasuk::sum('jumlah');
        $totalStokKeluar = StokKeluar::sum('jumlah');

        return view('manajemen-stok', compact(
            'produks',
            'totalStok',
            'totalStokMasuk',
            'totalStokKeluar'
        ));
    }

    public function stokMasuk(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string'
        ]);

        DB::transaction(function () use ($request) {
            StokMasuk::create($request->all());

            $produk = Produk::findOrFail($request->produk_id);
            $produk->stok += $request->jumlah;
            $produk->save();
        });

        return back()->with('success', 'Stok masuk berhasil');
    }

    public function stokKeluar(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string'
        ]);

        DB::transaction(function () use ($request) {

            $produk = Produk::findOrFail($request->produk_id);

            if ($produk->stok < $request->jumlah) {
                throw new \Exception('Stok tidak cukup');
            }

            StokKeluar::create($request->all());

            $produk->stok -= $request->jumlah;
            $produk->save();
        });

        return back()->with('success', 'Stok keluar berhasil');
    }

    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        return view('edit-produk', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'stok' => 'required|integer|min:0'
        ]);

        $produk = Produk::findOrFail($id);

        $produk->update([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'stok' => $request->stok
        ]);

        return redirect()->route('manajemen.stok')->with('success', 'Berhasil update');
    }

    public function destroy($id)
    {
        Produk::findOrFail($id)->delete();
        return back()->with('success', 'Berhasil hapus');
    }

    public function riwayatMasuk()
    {
        $riwayatMasuk = StokMasuk::with('produk')->latest()->get();
        return view('riwayat-stok-masuk', compact('riwayatMasuk'));
    }

    public function riwayatKeluar()
    {
        $riwayatKeluar = StokKeluar::with('produk')->latest()->get();
        return view('riwayat-stok-keluar', compact('riwayatKeluar'));
    }
}
