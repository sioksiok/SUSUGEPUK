<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('produks', function (Blueprint $table) {
            // kalau ada nama_produk → rename
            if (Schema::hasColumn('produks', 'nama_produk')) {
                $table->renameColumn('nama_produk', 'nama');
            }

            // kalau belum ada kolom harga
            if (!Schema::hasColumn('produks', 'harga')) {
                $table->integer('harga')->default(0);
            }

            // pastikan stok ada
            if (!Schema::hasColumn('produks', 'stok')) {
                $table->integer('stok')->default(0);
            }
        });
    }

    public function down()
    {
        // optional rollback
    }
};
