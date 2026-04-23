<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Susu Gepuk Dashboard</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* ✅ BACKGROUND SESUAI YANG KAMU MAU */
        .main-bg {
            background-image: url('/images/bgdahboard.jpg');
            background-size: 100% 100%; 
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            background-color: #f0f9ff;
        }
    </style>
</head>

<body class="main-bg antialiased">

<div class="min-h-screen flex bg-white/5 backdrop-blur-[1px]">

    {{-- SIDEBAR --}}
    <aside class="w-72 bg-white/40 backdrop-blur-xl border-r border-white/30 p-8 flex flex-col min-h-screen sticky top-0">

        <div class="flex items-center gap-3 mb-12">
            <img src="{{ asset('images/logosugep.png') }}" class="w-10">
            <h1 class="text-[#1e3a8a] font-bold text-xl leading-tight uppercase">
                Susu<br>Gepuk
            </h1>
        </div>

        {{-- ✅ ROUTE SUDAH DISINKRONKAN DENGAN web.php --}}
        <nav class="space-y-6">

            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-4 {{ request()->routeIs('dashboard') ? 'text-[#1e3a8a] font-bold' : 'text-[#1e3a8a]/50 hover:text-[#1e3a8a]' }}">
                <i class="fas fa-home w-5"></i> Dashboard Monitoring
            </a>

            <a href="{{ route('penjualan.harian') }}"
               class="flex items-center gap-4 {{ request()->routeIs('penjualan.harian') ? 'text-[#1e3a8a] font-bold' : 'text-[#1e3a8a]/50 hover:text-[#1e3a8a]' }}">
                <i class="fas fa-shopping-basket w-5"></i> Penjualan Harian
            </a>

            <a href="{{ route('manajemen.stok') }}"
               class="flex items-center gap-4 {{ request()->routeIs('manajemen.stok') ? 'text-[#1e3a8a] font-bold' : 'text-[#1e3a8a]/50 hover:text-[#1e3a8a]' }}">
                <i class="fas fa-box w-5"></i> Manajemen Stok
            </a>

            <a href="{{ route('mapping.gerobak') }}"
               class="flex items-center gap-4 {{ request()->routeIs('mapping.gerobak') ? 'text-[#1e3a8a] font-bold' : 'text-[#1e3a8a]/50 hover:text-[#1e3a8a]' }}">
                <i class="fas fa-map-marker-alt w-5"></i> Mapping Gerobak
            </a>

        </nav>

    </aside>

    {{-- CONTENT --}}
    <main class="flex-1 p-10 relative">

        {{-- profile --}}
        <div class="absolute top-8 right-10 z-20">
            <div class="w-10 h-10 bg-blue-400 rounded-full border-2 border-white shadow-lg overflow-hidden">
                <img src="https://ui-avatars.com/api/?name=Admin+Susu">
            </div>
        </div>

        <div class="relative z-10">
            @yield('content')
        </div>

    </main>

</div>

@stack('scripts')

</body>
</html>
