@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">

<h2 class="text-2xl font-bold mb-6 text-blue-600 text-center">
Edit Produk
</h2>

@if ($errors->any())
<div class="bg-red-100 text-red-600 p-3 mb-4 rounded">
<ul>
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

<form action="{{ route('manajemen.stok.update',$produk->id) }}" method="POST">
@csrf

<label>Nama</label>
<input type="text" name="nama"
value="{{ $produk->nama }}"
class="w-full border p-2 mb-3">

<label>Harga</label>
<input type="number" name="harga"
value="{{ $produk->harga }}"
class="w-full border p-2 mb-3">

<label>Stok</label>
<input type="number" name="stok"
value="{{ $produk->stok }}"
class="w-full border p-2 mb-3">

<button class="bg-blue-500 text-white px-4 py-2 rounded w-full">
Update
</button>

</form>

</div>
@endsection
