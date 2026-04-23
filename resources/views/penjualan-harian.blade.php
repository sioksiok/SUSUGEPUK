@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">

    <!-- HEADER -->
    <div class="text-center mb-10 relative">
        <h2 class="text-4xl font-bold text-sky-600">Penjualan Harian</h2>

        <div class="absolute right-0 top-0 bg-white/60 backdrop-blur-sm p-2 px-4 rounded-xl border border-white/50 shadow-sm text-left">
            <p class="text-[10px] text-sky-400 font-bold uppercase">Date</p>
            <p class="text-sm font-bold text-gray-600">{{ date('d M Y') }}</p>
        </div>
    </div>

    <!-- CONTAINER -->
    <div class="bg-white/40 backdrop-blur-lg rounded-[3rem] p-12 border border-white/40 shadow-xl">

        <!-- GRID PRODUK -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

            @php
                $products = [
                    ['name' => 'Melon', 'qty' => '30 pcs', 'img' => 'melon.png', 'tag' => 'Best Seller'],
                    ['name' => 'Vanilla', 'qty' => '70 pcs', 'img' => 'vanilla.png', 'tag' => null],
                    ['name' => 'Plain', 'qty' => '55 pcs', 'img' => 'plain.png', 'tag' => null],
                    ['name' => 'Coklat Swiss', 'qty' => '49 pcs', 'img' => 'coklat.png', 'tag' => null],
                    ['name' => 'Matcha', 'qty' => '48 pcs', 'img' => 'matcha.png', 'tag' => null],
                    ['name' => 'Kopi Susu', 'qty' => '32 pcs', 'img' => 'sukop.png', 'tag' => 'New'],
                    ['name' => 'Thai Tea', 'qty' => '66 pcs', 'img' => 'thai_tea.png', 'tag' => 'Most Popular'],
                ];
            @endphp

            @foreach($products as $item)
            <div class="bg-white rounded-3xl p-6 shadow-sm flex flex-col items-center hover:scale-105 transition border">

                <div class="relative w-full flex justify-center mb-4">

                    @if($item['tag'])
                        <span class="absolute -top-2 -left-2 bg-red-500 text-white text-[9px] px-2 py-1 rounded-full font-extrabold uppercase shadow-md">
                            {{ $item['tag'] }}
                        </span>
                    @endif

                    <img src="{{ asset('images/products/' . $item['img']) }}"
                         class="h-36 object-contain">
                </div>

                <div class="flex justify-between w-full items-center">
                    <span class="font-bold text-gray-700">{{ $item['name'] }}</span>
                    <span class="text-sky-400 font-bold text-sm bg-sky-50 px-3 py-1 rounded-lg">
                        {{ $item['qty'] }}
                    </span>
                </div>

            </div>
            @endforeach

        </div>

        <!-- BUTTON (FIX ROUTE) -->
        <div class="mt-12 flex justify-start">
            <a href="{{ route('form.penjualan') }}"
               class="bg-sky-400 hover:bg-sky-500 text-white px-10 py-3 rounded-2xl font-bold shadow-lg transition active:scale-95 flex items-center gap-2">
                <i class="fas fa-plus-circle"></i>
                Form Penjualan
            </a>
        </div>

    </div>
</div>
@endsection
