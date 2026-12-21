<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Prajurit TNI - ELADILMIL')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f8fafc] text-slate-800 antialiased flex h-screen overflow-hidden">

    <!-- SIDEBAR KIRI KHUSUS PRAJURIT TNI -->
    <aside class="w-72 bg-gradient-to-b from-[#0b4d3c] to-[#07362a] text-white hidden md:flex flex-col z-20 shadow-2xl"> 
        <!-- Logo Area -->
        <div class="h-20 flex items-center px-8 gap-3 border-b border-white/10">
            <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center backdrop-blur-md shadow-inner border border-white/20">
                <svg class="w-6 h-6 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            </div>
            <div>
                <a href="{{ route('tni.dashboard') }}" class="font-extrabold text-lg tracking-wider block">ELADILMIL</a>
                <span class="text-[10px] text-amber-300 font-bold uppercase tracking-widest">Layanan Khusus TNI</span>
            </div>
        </div>
        
        <!-- Navigation Links -->
        <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
    
            <!-- Menu Dashboard -->
            <a href="{{ route('tni.dashboard') }}" class="flex items-center gap-3.5 px-4 py-3.5 rounded-2xl {{ request()->routeIs('tni.dashboard') ? 'bg-white text-[#0b4d3c] font-bold shadow-lg shadow-black/15' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }} transition-all text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard
            </a>

            <!-- Menu Ajukan SKTPD -->
            <a href="{{ route('tni.form') }}" class="flex items-center gap-3.5 px-4 py-3.5 rounded-2xl {{ request()->routeIs('tni.form') ? 'bg-white text-[#0b4d3c] font-bold shadow-lg shadow-black/15' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }} transition-all text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Ajukan SKTPD
            </a>

            <!-- Menu Riwayat SKTPD -->
            <a href="{{ route('tni.riwayat') }}" class="flex items-center gap-3.5 px-4 py-3.5 rounded-2xl {{ request()->routeIs('tni.riwayat') || request()->routeIs('tni.detail') ? 'bg-white text-[#0b4d3c] font-bold shadow-lg shadow-black/15' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }} transition-all text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                Riwayat & Unduh SKTPD
            </a>
            
            <!-- Menu Profil Prajurit -->
            <a href="{{ route('tni.profil') }}" class="flex items-center gap-3.5 px-4 py-3.5 rounded-2xl {{ request()->routeIs('tni.profil') ? 'bg-white text-[#0b4d3c] font-bold shadow-lg shadow-black/15' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }} transition-all text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                Profil Prajurit
            </a>

            @php
                $unreadCount = \App\Models\Notification::where('user_id', Auth::id())->whereNull('read_at')->count();
            @endphp

            <!-- Menu Notifikasi -->
            <a href="{{ route('tni.notifikasi') }}" class="flex items-center justify-between px-4 py-3.5 rounded-2xl {{ request()->routeIs('tni.notifikasi') ? 'bg-white text-[#0b4d3c] font-bold shadow-lg' : 'text-emerald-100 hover:bg-white/10 hover:text-white' }} transition-all text-sm">
                <div class="flex items-center gap-3.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    <span>Notifikasi</span>
                </div>
                @if($unreadCount > 0)
                    <span class="w-2.5 h-2.5 rounded-full bg-red-500 animate-pulse"></span>
                @endif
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
        
        <!-- Header Atas -->
        <header class="h-20 bg-white/80 backdrop-blur-md border-b border-slate-200/60 flex items-center justify-between px-8 z-10">
            <div>
                <h1 class="text-xl font-extrabold text-slate-800 tracking-tight">Portal Pemohon Prajurit TNI</h1>
                <p class="text-xs text-slate-400 font-medium">Layanan Penerbitan SKTPD — Pengadilan Militer I-05 Palembang</p>
            </div>
            
            <!-- Profil Singkat Kanan Atas -->
            <div class="flex items-center gap-4 bg-slate-50 border border-slate-200/60 py-2 px-4 rounded-2xl shadow-sm">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-[#0b4d3c] to-emerald-600 text-white flex items-center justify-center font-bold shadow-md shadow-emerald-900/20">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="text-left">
                    <p class="text-sm font-bold text-slate-800 leading-none">
                        {{ Auth::user()->pangkat_korps ? Auth::user()->pangkat_korps . ' ' : '' }}{{ Auth::user()->name }}
                    </p>
                    <span class="inline-block mt-1 px-2 py-0.5 bg-amber-100 text-amber-800 text-[10px] font-extrabold rounded-md uppercase tracking-wide">
                        NRP. {{ Auth::user()->nrp ?? 'PRAJURIT TNI' }}
                    </span>
                </div>
            </div>
        </header>

        <!-- Isi Halaman Dinamis -->
        <main class="flex-1 overflow-y-auto p-10">
            @yield('content')
        </main>
    </div>

</body>
</html>