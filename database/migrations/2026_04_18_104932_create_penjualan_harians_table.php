<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('penjualan_harians', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('produk_id');
        $table->integer('qty');
        $table->integer('harga_satuan');
        $table->text('catatan')->nullable();
        $table->unsignedBigInteger('user_id');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualan_harians');
    }
};
