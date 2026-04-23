<?php

namespace App\Http\Controllers;

use App\Models\PenjualanHarian;

class PenjualanHarianController extends Controller
{
    public function index()
    {
        // cek login
        if (!session('admin_logged_in')) {
            return redirect()->route('login');
        }

        // ambil data + relasi produk & user
        $data = PenjualanHarian::with(['produk', 'user'])
                    ->latest()
                    ->get();

        return view('penjualan-harian', compact('data'));
    }
}
