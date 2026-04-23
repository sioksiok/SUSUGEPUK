<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Stok Keluar</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 p-6">
    <h1 class="text-2xl font-bold mb-4">Riwayat Stok Keluar</h1>

    <div class="bg-white p-4 rounded shadow">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Produk</th>
                    <th class="border p-2">Jumlah</th>
                    <th class="border p-2">Tanggal</th>
                    <th class="border p-2">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($riwayatKeluar as $item)
                    <tr>
                        <td class="border p-2">{{ $item->produk->nama_produk }}</td>
                        <td class="border p-2">{{ $item->jumlah }}</td>
                        <td class="border p-2">{{ $item->tanggal }}</td>
                        <td class="border p-2">{{ $item->keterangan }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>

