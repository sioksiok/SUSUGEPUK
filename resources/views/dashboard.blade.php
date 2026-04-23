@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">

    {{-- CARD --}}
    <div class="grid grid-cols-3 gap-8 mb-10">

        <div class="bg-white/80 p-7 rounded-3xl shadow flex items-center gap-5">
            <i class="fas fa-dollar-sign text-teal-500 text-2xl"></i>
            <div>
                <p class="text-gray-400 text-sm">Total Penjualan Hari Ini</p>
                <h3 class="text-2xl font-bold">3.000.000</h3>
            </div>
        </div>

        <div class="bg-white/80 p-7 rounded-3xl shadow flex items-center gap-5">
            <i class="fas fa-calculator text-pink-400 text-2xl"></i>
            <div>
                <p class="text-gray-400 text-sm">Jumlah Transaksi</p>
                <h3 class="text-2xl font-bold">220</h3>
            </div>
        </div>

        <div class="bg-white/80 p-7 rounded-3xl shadow flex items-center gap-5">
            <i class="fas fa-sync-alt text-blue-500 text-2xl"></i>
            <div>
                <p class="text-gray-400 text-sm">Gerobak Aktif</p>
                <h3 class="text-2xl font-bold">15</h3>
            </div>
        </div>

    </div>

    {{-- CHART --}}
    <div class="grid grid-cols-2 gap-8 mb-10">

        <div class="bg-white/80 p-6 rounded-3xl shadow">
            <h4 class="text-sky-500 font-bold mb-4">Pendapatan Mingguan</h4>
            <canvas id="weeklyChart" height="120"></canvas>
        </div>

        <div class="bg-white/80 p-6 rounded-3xl shadow">
            <h4 class="text-sky-500 font-bold mb-4">Pendapatan Bulanan</h4>
            <canvas id="monthlyChart" height="120"></canvas>
        </div>

    </div>

    {{-- LOKASI --}}
    <div class="text-center mb-4 font-bold text-sky-500">
        Lokasi Penjualan Terbanyak
    </div>

    <div class="space-y-4">

        <div class="bg-white p-5 rounded-2xl flex justify-between">
            <div>
                <div class="font-bold">Gerobak 2 Air Dingin</div>
                <div class="text-xs text-sky-400">Gerobak</div>
            </div>
            <div class="text-right">
                <div class="font-bold">700.000</div>
                <div class="text-xs text-gray-400">+16%</div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl flex justify-between">
            <div>
                <div class="font-bold">Ruko Manyar Sakti</div>
                <div class="text-xs text-sky-400">Ruko</div>
            </div>
            <div class="text-right">
                <div class="font-bold">650.000</div>
                <div class="text-xs text-red-400">-4%</div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl flex justify-between">
            <div>
                <div class="font-bold">Gerobak 6 Air Dingin</div>
                <div class="text-xs text-sky-400">Gerobak</div>
            </div>
            <div class="text-right">
                <div class="font-bold">570.000</div>
                <div class="text-xs text-green-400">+25%</div>
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
const w = new Chart(document.getElementById('weeklyChart'), {
    type: 'line',
    data: {
        labels: ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'],
        datasets: [{
            data: [420,520,450,680,500,600],
            borderColor: '#fbbf24',
            tension: 0.4
        }]
    }
});

const m = new Chart(document.getElementById('monthlyChart'), {
    type: 'line',
    data: {
        labels: ['Jan','Feb','Mar','Apr','Mei','Jun'],
        datasets: [{
            data: [5.5,6.8,5.8,7.5,6.2,7.8],
            borderColor: '#22d3ee',
            fill: true,
            backgroundColor: 'rgba(34,211,238,0.2)',
            tension: 0.4
        }]
    }
});
</script>
@endpush
