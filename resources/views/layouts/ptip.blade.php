<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin PTIP - ELADILMIL')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f8fafc] text-slate-800 antialiased flex h-screen overflow-hidden">

    <!-- SIDEBAR KIRI (Admin PTIP) -->
    <aside class="w-72 bg-gradient-to-b from-[#0b4d3c] to-[#07362a] text-white hidden md:flex flex-col z-20 shadow-2xl"> 
        <!-- Logo Area -->
        <div class="h-20 flex items-center px-8 gap-3 border-b border-white/10">
            <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center backdrop-blur-md shadow-inner border border-white/20">
                <svg class="w-6 h-6 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </div>
            <div>
                <a href="{{ route('ptip.dashboard') }}" class="font-extrabold text-lg tracking-wider block">ELADILMIL</a>
                <span class="text-[10px] text-emerald-300 font-medium uppercase tracking-widest">Admin PTIP</span>
            </div>
        </div>
        
       <!-- Navigation Links PTIP -->
        <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
            <!-- Dashboard -->
            <a href="{{ route('ptip.dashboard') }}" class="flex items-center gap-3.5 px-4 py-3.5 rounded-2xl {{ request()->routeIs('ptip.dashboard') ? 'bg-white text-[#0b4d3c] font-bold shadow-lg shadow-black/15' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }} transition-all text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard Admin
            </a>

            <!-- Kelola Pengguna -->
            <a href="{{ route('ptip.pengguna') }}" class="flex items-center gap-3.5 px-4 py-3.5 rounded-2xl {{ request()->routeIs('ptip.pengguna') ? 'bg-white text-[#0b4d3c] font-bold shadow-lg shadow-black/15' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }} transition-all text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Kelola Pengguna
            </a>

            <!-- Kelola Layanan -->
            <a href="{{ route('ptip.layanan') }}" class="flex items-center gap-3.5 px-4 py-3.5 rounded-2xl {{ request()->routeIs('ptip.layanan') ? 'bg-white text-[#0b4d3c] font-bold shadow-lg shadow-black/15' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }} transition-all text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                Kelola Layanan
            </a>

            <!-- Pemantauan Pengajuan -->
            <a href="{{ route('ptip.pemantauan') }}" class="flex items-center gap-3.5 px-4 py-3.5 rounded-2xl text-emerald-100 hover:bg-white/10 hover:text-white transition-all text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                Pemantauan Sistem
            </a>

            <!-- Laporan dan Pemeliharaan -->
            <a href="{{ route('ptip.laporan') }}" class="flex items-center gap-3.5 px-4 py-3.5 rounded-2xl text-emerald-100 hover:bg-white/10 hover:text-white transition-all text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Laporan & Sistem
            </a>
        </nav>

        <!-- Logout Area -->
        <div class="p-4 m-4 rounded-2xl bg-black/10 border border-white/5">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-3 px-3 py-2.5 w-full rounded-xl text-red-200 hover:bg-red-500/20 hover:text-white transition-all text-sm font-semibold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Keluar Sistem
                </button>
            </form>
        </div>
    </aside>

    <!-- AREA KONTEN KANAN -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden">
        <header class="h-20 bg-white/80 backdrop-blur-md border-b border-slate-200/60 flex items-center justify-between px-8 z-10">
            <div>
                <h1 class="text-xl font-extrabold text-slate-800 tracking-tight">Admin PTIP</h1>
                <p class="text-xs text-slate-400 font-medium">Pusat Teknologi Informasi dan Pengolahan Data</p>
            </div>
            
            <div class="flex items-center gap-4 bg-slate-50 border border-slate-200/60 py-2 px-4 rounded-2xl shadow-sm">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-[#0b4d3c] to-emerald-600 text-white flex items-center justify-center font-bold shadow-md shadow-emerald-900/20">
                    {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                </div>
                <div class="text-left">
                    <p class="text-sm font-bold text-slate-800 leading-none">{{ Auth::user()->name ?? 'Administrator' }}</p>
                    <span class="inline-block mt-1 px-2 py-0.5 bg-emerald-100 text-[#0b4d3c] text-[10px] font-extrabold rounded-md uppercase tracking-wide">
                        ADMIN PTIP
                    </span>
                </div>
            </div>
        </header>

        <main class="flex-1 overflow-y-auto p-10">
            @yield('content')
        </main>
    </div>
</body>
</html>