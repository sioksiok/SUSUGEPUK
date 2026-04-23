@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto relative">

    <!-- NOTIF -->
    <div class="absolute -top-10 left-0 bg-sky-400/80 backdrop-blur-md text-white p-4 rounded-2xl shadow-lg flex items-center gap-4 border border-white/30 z-20">
        <div class="bg-white/20 p-2 rounded-xl">
            <i class="fas fa-bell"></i>
        </div>
        <div>
            <p class="text-[10px] font-bold opacity-80 uppercase">Reminder</p>
            <p class="text-xs font-bold italic">Jangan lupa input penjualan hari ini</p>
        </div>
    </div>

    <div class="flex items-center gap-10">

        <!-- IMAGE -->
        <div class="hidden lg:block w-1/3">
            <img src="/images/susu.png" class="w-full drop-shadow-2xl">
        </div>

        <!-- FORM -->
        <div class="flex-1">

            <h2 class="text-4xl font-extrabold text-sky-600 mb-6 text-center lg:text-left">
                Form Penjualan
            </h2>

            <div class="bg-white/90 backdrop-blur-xl rounded-[3rem] p-10 shadow-2xl border border-white">

                <form action="{{ route('form.penjualan.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- TANGGAL -->
                    <div>
                        <label class="text-sm font-bold text-gray-700 block mb-2">Tanggal</label>
                        <input type="date" name="tanggal"
                               value="{{ date('Y-m-d') }}"
                               class="w-full border border-gray-200 rounded-2xl px-4 py-3 text-gray-600"
                               required>
                    </div>

                    <!-- LOKASI -->
                    <div>
                        <label class="text-sm font-bold text-gray-700 block mb-2">Lokasi</label>
                        <select name="lokasi"
                                class="w-full border border-gray-200 rounded-2xl px-4 py-3 text-gray-600"
                                required>
                            <option value="">Pilih Lokasi</option>
                            <option value="Ruko">Ruko</option>
                            <option value="Gerobak">Gerobak</option>
                        </select>
                    </div>

                    <!-- PRODUK -->
                    <div>
                        <label class="text-sm font-bold text-gray-700 block mb-2">Produk</label>
                        <select name="produk_id" id="produk"
                                class="w-full border border-gray-200 rounded-2xl px-4 py-3 text-gray-600"
                                required>
                            <option value="">Pilih Produk</option>
                            <option value="1" data-harga="5000">Melon</option>
                            <option value="2" data-harga="5000">Vanilla</option>
                            <option value="3" data-harga="6000">Kopi Susu</option>
                            <option value="4" data-harga="6000">Thai Tea</option>
                            <option value="5" data-harga="7000">Matcha</option>
                            <option value="6" data-harga="6000">Coklat</option>
                            <option value="7" data-harga="4000">Plain</option>
                        </select>
                    </div>

                    <!-- HARGA -->
                    <div>
                        <label class="text-sm font-bold text-gray-700 block mb-2">Harga</label>
                        <input type="number" name="harga" id="harga"
                               class="w-full border border-gray-200 rounded-2xl px-4 py-3 bg-gray-100"
                               readonly required>
                    </div>

                    <!-- QTY -->
                    <div>
                        <label class="text-sm font-bold text-gray-700 block mb-2">Kuantitas</label>
                        <input type="number" name="qty" id="qty"
                               class="w-full border border-gray-200 rounded-2xl px-4 py-3"
                               min="1" required>
                    </div>

                    <!-- TOTAL -->
                    <div>
                        <label class="text-sm font-bold text-gray-700 block mb-2">Total</label>
                        <input type="text" id="total"
                               class="w-full border border-gray-200 rounded-2xl px-4 py-3 bg-gray-100"
                               readonly>
                    </div>

                    <!-- BUTTON -->
                    <button type="submit"
                            class="bg-sky-400 hover:bg-sky-500 text-white px-10 py-3 rounded-2xl font-bold shadow-lg flex items-center gap-2">
                        Submit <i class="fas fa-arrow-right text-xs"></i>
                    </button>

                </form>

            </div>
        </div>
    </div>
</div>

<!-- SCRIPT TOTAL -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const produk = document.getElementById('produk');
    const harga = document.getElementById('harga');
    const qty = document.getElementById('qty');
    const total = document.getElementById('total');

    produk.addEventListener('change', function () {
        const selected = this.options[this.selectedIndex];
        harga.value = selected.getAttribute('data-harga') || 0;
        hitung();
    });

    qty.addEventListener('input', hitung);

    function hitung() {
        total.value = (harga.value || 0) * (qty.value || 0);
    }

});
</script>
@endsection
