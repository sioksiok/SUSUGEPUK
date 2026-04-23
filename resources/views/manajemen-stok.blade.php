@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">

<h2 class="text-4xl font-bold text-sky-600 text-center mb-10">
Manajemen Stock
</h2>

{{-- ================= RINGKASAN ================= --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
    <div class="bg-white p-5 rounded shadow text-center">
        <p class="text-gray-500">Total Stok</p>
        <h1 class="text-2xl font-bold">{{ $totalStok }}</h1>
    </div>

    <div class="bg-white p-5 rounded shadow text-center">
        <p class="text-gray-500">Stok Masuk</p>
        <h1 class="text-2xl font-bold text-green-500">{{ $totalStokMasuk }}</h1>
    </div>

    <div class="bg-white p-5 rounded shadow text-center">
        <p class="text-gray-500">Stok Keluar</p>
        <h1 class="text-2xl font-bold text-red-500">{{ $totalStokKeluar }}</h1>
    </div>
</div>

{{-- ================= FORM ================= --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">

{{-- ===== STOK MASUK ===== --}}
<div class="bg-white p-6 rounded shadow">
<h3 class="font-bold mb-4 text-green-600">Tambah Stok Masuk</h3>

<form action="{{ route('manajemen.stok.masuk') }}" method="POST">
@csrf

<select name="produk_id" class="w-full border p-2 mb-3 rounded" required>
    <option value="">-- Pilih Produk --</option>
    @foreach($produks as $p)
        <option value="{{ $p->id }}">
            {{ $p->nama }} (Stok: {{ $p->stok }})
        </option>
    @endforeach
</select>

<input type="number" name="jumlah" placeholder="Jumlah"
class="w-full border p-2 mb-3 rounded" required>

<input type="date" name="tanggal"
value="{{ date('Y-m-d') }}"
class="w-full border p-2 mb-3 rounded" required>

<textarea name="keterangan" placeholder="Keterangan"
class="w-full border p-2 mb-3 rounded"></textarea>

<button class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded w-full">
Simpan Stok Masuk
</button>

</form>
</div>

{{-- ===== STOK KELUAR ===== --}}
<div class="bg-white p-6 rounded shadow">
<h3 class="font-bold mb-4 text-red-600">Tambah Stok Keluar</h3>

<form action="{{ route('manajemen.stok.keluar') }}" method="POST">
@csrf

<select name="produk_id" class="w-full border p-2 mb-3 rounded" required>
    <option value="">-- Pilih Produk --</option>
    @foreach($produks as $p)
        <option value="{{ $p->id }}">
            {{ $p->nama }} (Stok: {{ $p->stok }})
        </option>
    @endforeach
</select>

<input type="number" name="jumlah" placeholder="Jumlah"
class="w-full border p-2 mb-3 rounded" required>

<input type="date" name="tanggal"
value="{{ date('Y-m-d') }}"
class="w-full border p-2 mb-3 rounded" required>

<textarea name="keterangan" placeholder="Keterangan"
class="w-full border p-2 mb-3 rounded"></textarea>

<button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded w-full">
Simpan Stok Keluar
</button>

</form>
</div>

</div>

{{-- ================= TABLE ================= --}}
<div class="bg-white p-6 rounded shadow overflow-x-auto">

<table class="w-full text-left">
<thead>
<tr class="border-b text-gray-600">
<th class="py-3">Produk</th>
<th>Stok</th>
<th>Masuk</th>
<th>Keluar</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>
@forelse($produks as $p)
<tr class="border-b hover:bg-gray-50">

<td class="py-3 font-medium">{{ $p->nama }}</td>
<td>{{ $p->stok }}</td>

<td class="text-green-600">
{{ $p->stokMasuks->sum('jumlah') }}
</td>

<td class="text-red-600">
{{ $p->stokKeluars->sum('jumlah') }}
</td>

<td class="flex gap-4 items-center">

<a href="{{ route('manajemen.stok.edit', $p->id) }}"
class="text-blue-500 hover:underline text-sm font-semibold">
Edit
</a>

<form action="{{ route('manajemen.stok.delete', $p->id) }}"
method="POST"
onsubmit="return confirm('Yakin mau hapus produk ini?')">

@csrf
@method('DELETE')

<button class="text-red-500 hover:underline text-sm font-semibold">
Hapus
</button>

</form>

</td>

</tr>
@empty
<tr>
<td colspan="5" class="text-center py-5 text-gray-400">
Belum ada data produk
</td>
</tr>
@endforelse
</tbody>

</table>

</div>

</div>
@endsection
