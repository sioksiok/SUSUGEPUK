@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-4">

    {{-- HEADER --}}
    <div class="text-center mb-10">
        <h2 class="text-5xl font-black text-sky-600 drop-shadow-md">
            Mapping Gerobak
        </h2>
        <p class="text-sky-400 font-bold mt-2 uppercase tracking-widest italic">
            Susu Gepuk On The Road (SOTR)
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- MAP --}}
        <div class="lg:col-span-2">
            <div class="bg-white p-4 rounded-[2.5rem] shadow-2xl border">
                <div class="rounded-[2rem] overflow-hidden h-[600px] w-full border-4 bg-sky-50">

                    <iframe
                        id="main-map"
                        src="https://maps.google.com/maps?q=0.5071,101.4478&z=13&output=embed"
                        width="100%"
                        height="100%"
                        style="border:0;"
                        loading="lazy">
                    </iframe>

                </div>
            </div>
        </div>

        {{-- LIST --}}
        <div class="bg-white/40 backdrop-blur-xl rounded-[2.5rem] p-6 shadow-xl h-[660px] flex flex-col">

            <h3 class="text-2xl font-bold text-sky-600 mb-6 italic">
                Daftar Gerobak
            </h3>

            <div class="flex-1 overflow-y-auto custom-scrollbar space-y-5">

                @php
                // ================= FULL DATA SOTR =================
                $locations = [
                    'Marpoyan - Simpang Tiga' => [
                        ['info' => 'Gerbang UIR (Kaharudin Nasution)', 'link' => 'https://maps.google.com/maps?q=0.4682,101.4485&output=embed'],
                        ['info' => 'Simpang Tiga Panam', 'link' => 'https://maps.google.com/maps?q=0.4701,101.4470&output=embed']
                    ],

                    'Panam' => [
                        ['info' => 'Graha Pena HR Soebrantas', 'link' => 'https://maps.google.com/maps?q=0.4700,101.3800&output=embed'],
                        ['info' => 'Simpang Panam Atas', 'link' => 'https://maps.google.com/maps?q=0.4712,101.3820&output=embed']
                    ],

                    'Kartama - Inpres' => [
                        ['info' => 'Bakso Doa Ibu Kartama', 'link' => 'https://maps.google.com/maps?q=0.5200,101.4300&output=embed'],
                        ['info' => 'Apotek Keluarga Inpres', 'link' => 'https://maps.google.com/maps?q=0.5210,101.4310&output=embed']
                    ],

                    'Arifin Ahmad' => [
                        ['info' => 'Istana Cosmetic', 'link' => 'https://maps.google.com/maps?q=0.5100,101.4200&output=embed'],
                        ['info' => 'Seberang KFC Arifin Ahmad', 'link' => 'https://maps.google.com/maps?q=0.5110,101.4210&output=embed']
                    ],

                    'Harapan Raya' => [
                        ['info' => 'Batrai-B Harapan Raya', 'link' => 'https://maps.google.com/maps?q=0.4900,101.4600&output=embed']
                    ],

                    'Gobah' => [
                        ['info' => 'Hutan Kota Gobah', 'link' => 'https://maps.google.com/maps?q=0.5150,101.4500&output=embed'],
                        ['info' => 'Ujung RSUD Gobah', 'link' => 'https://maps.google.com/maps?q=0.5160,101.4510&output=embed']
                    ],

                    'Jalan Paus' => [
                        ['info' => 'U-Winfly Paus', 'link' => 'https://maps.google.com/maps?q=0.5000,101.4400&output=embed']
                    ],

                    'Soekarno Hatta' => [
                        ['info' => 'RS Budhi Mulia', 'link' => 'https://maps.google.com/maps?q=0.4950,101.4350&output=embed']
                    ],

                    'Nangka' => [
                        ['info' => 'Kampus UMRI', 'link' => 'https://maps.google.com/maps?q=0.4800,101.4300&output=embed']
                    ],

                    'Kantor Gubernur - Puswil' => [
                        ['info' => 'Puswil Pekanbaru', 'link' => 'https://maps.google.com/maps?q=0.5120,101.4550&output=embed']
                    ]
                ];

                // ================= TAMBAH DARI DATABASE =================
                foreach($gerobaks as $g) {
                    $locations[$g->lokasi][] = [
                        'info' => $g->nama_gerobak,
                        'lat' => $g->latitude,
                        'lng' => $g->longitude,
                        'status' => $g->status
                    ];
                }
                @endphp

                {{-- LOOP --}}
                @foreach($locations as $area => $spots)
                    <div>
                        <h4 class="text-sky-500 font-extrabold text-[10px] uppercase mb-2 border-l-4 border-sky-400 pl-2 tracking-widest">
                            {{ $area }}
                        </h4>

                        <div class="space-y-2">

                            @foreach($spots as $spot)
                                <button
                                    @if(isset($spot['link']))
                                        onclick="document.getElementById('main-map').src='{{ $spot['link'] }}'"
                                    @else
                                        onclick="updateMap({{ $spot['lat'] }}, {{ $spot['lng'] }})"
                                    @endif

                                    class="w-full text-left p-3 rounded-xl bg-white/60 hover:bg-sky-500 hover:text-white transition-all shadow-sm border">

                                    <p class="text-sm font-bold">
                                        {{ $spot['info'] }}
                                    </p>

                                    @if(isset($spot['status']))
                                        <span class="text-[10px] font-semibold
                                            {{ $spot['status']=='aktif' ? 'text-green-600' : 'text-red-500' }}">
                                            {{ ucfirst($spot['status']) }}
                                        </span>
                                    @endif

                                </button>
                            @endforeach

                        </div>
                    </div>
                @endforeach

            </div>
        </div>

    </div>
</div>

<script>
function updateMap(lat, lng) {
    document.getElementById("main-map").src =
        `https://maps.google.com/maps?q=${lat},${lng}&z=15&output=embed`;
}
</script>

<style>
.custom-scrollbar::-webkit-scrollbar { width: 4px; }
.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: #38bdf8; border-radius: 10px; }
</style>

@endsection
