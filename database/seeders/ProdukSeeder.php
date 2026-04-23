<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $produks = [
            ['nama_produk' => 'Melon',        'kategori' => 'Susu Segar', 'harga' => 15000, 'emoji' => '🍈', 'warna' => '#4ade80'],
            ['nama_produk' => 'Vanilla',       'kategori' => 'Susu Segar', 'harga' => 15000, 'emoji' => '🍦', 'warna' => '#fde68a'],
            ['nama_produk' => 'Plain',         'kategori' => 'Susu Segar', 'harga' => 12000, 'emoji' => '🥛', 'warna' => '#e5e7eb'],
            ['nama_produk' => 'Coklat Swiss',  'kategori' => 'Susu Segar', 'harga' => 15000, 'emoji' => '🍫', 'warna' => '#92400e'],
            ['nama_produk' => 'Matcha',        'kategori' => 'Susu Segar', 'harga' => 17000, 'emoji' => '🍵', 'warna' => '#16a34a'],
            ['nama_produk' => 'Kopi Susu',     'kategori' => 'Non Susu',   'harga' => 18000, 'emoji' => '☕', 'warna' => '#78350f'],
            ['nama_produk' => 'Thai Tea',      'kategori' => 'Non Susu',   'harga' => 18000, 'emoji' => '🧋', 'warna' => '#f97316'],
        ];

        foreach ($produks as $p) {
            Produk::create(array_merge($p, ['stok' => 100, 'is_active' => true]));
        }
    }
}
