<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        .bg-pattern {
            background-image: url('/images/landingsugep.jpg');
            background-size: 1200px;
            background-repeat: repeat;
            background-color: #f8fafc;
        }

        .login-card {
            border-radius: 3rem;
        }
    </style>
</head>

<body class="bg-pattern min-h-screen flex flex-col">

    {{-- NAV LARAVEL --}}
    @if (Route::has('login'))
        <nav class="absolute top-6 right-6 flex gap-4 text-sm z-50">
            @auth
                <a href="{{ url('/dashboard') }}" class="px-4 py-1.5 border rounded hover:bg-gray-100 bg-white/80">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="px-4 py-1.5 hover:underline bg-white/80 rounded">Log in</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="px-4 py-1.5 border rounded hover:bg-gray-100 bg-white/80">Register</a>
                @endif
            @endauth
        </nav>
    @endif

    {{-- LOGO --}}
    <div class="fixed top-8 left-8 bg-white p-2 rounded-lg shadow-sm border border-gray-100">
        <img src="/images/logosugep.png" alt="Logo" class="w-16">
    </div>

    {{-- MAIN CONTENT --}}
    <main class="flex flex-1 items-center justify-center p-6">

        <div class="container max-w-6xl flex items-center justify-between gap-10">

            {{-- LEFT TITLE --}}
            <div class="hidden lg:block w-1/2">
                <h1 class="text-[#1e4b8a] text-8xl font-black tracking-tight leading-none">
                    Susu<br>Gepuk
                </h1>
            </div>

            {{-- LOGIN CARD --}}
            <div class="w-full lg:w-[450px] bg-white login-card shadow-2xl p-10 md:p-14">

                <header class="mb-10">
                    <p class="text-gray-500 text-lg">
                        Welcome to <span class="text-sky-400 font-bold italic uppercase">SUGEP</span>
                    </p>
                    <h2 class="text-5xl font-bold text-gray-800 mt-2">Sign in</h2>
                </header>

                <form action="{{ route('monitoring') }}" method="GET" class="space-y-8">

                    <div>
                        <label class="block text-gray-700 font-semibold mb-3">
                            Enter your username
                        </label>
                        <input type="text" name="username" required
                            placeholder="Username or email address"
                            class="w-full px-6 py-4 rounded-xl border border-sky-300 focus:outline-none focus:ring-2 focus:ring-sky-200 text-gray-600">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-3">
                            Enter your Password
                        </label>
                        <input type="password" name="password" required
                            placeholder="Password"
                            class="w-full px-6 py-4 rounded-xl border border-gray-200 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-sky-200 text-gray-600">

                        <div class="text-right mt-2">
                            <a href="#" class="text-sky-400 text-sm font-medium hover:underline">
                                Forgot Password
                            </a>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-[#70d1f4] hover:bg-[#5bc0e5] text-white font-bold py-4 rounded-2xl shadow-lg transition-all active:scale-95 text-lg">
                        Sign in
                    </button>

                </form>

            </div>
        </div>

    </main>

</body>
</html>
