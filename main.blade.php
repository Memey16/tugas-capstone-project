<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ELADILMIL - Pengadilan Militer I-05 Palembang')</title>
    
    <!-- Google Fonts Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>

    <!-- Vite Asset -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

    <!-- Navbar Atas Beranda -->
    <nav class="bg-[#0b4d3c] text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center space-x-3">
                    <a href="{{ route('beranda') }}" class="font-bold text-xl tracking-wider flex items-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                        ELADILMIL
                    </a>
                </div>
                
                <div class="flex space-x-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="bg-white text-[#0b4d3c] px-5 py-2.5 rounded-xl font-bold text-sm hover:bg-gray-100 transition shadow-sm">Dashboard</a>
                    @else
                        <a href="{{ route('register') }}" class="text-white px-5 py-2.5 rounded-xl font-bold text-sm border border-white/40 hover:bg-white hover:text-[#0b4d3c] transition hidden sm:block">Daftar</a>
                        <a href="{{ route('login') }}" class="bg-white text-[#0b4d3c] px-5 py-2.5 rounded-xl font-bold text-sm hover:bg-gray-100 transition shadow-sm">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Tempat Konten Utama Dimasukkan -->
    <main>
        @yield('content')
    </main>

</body>
</html>