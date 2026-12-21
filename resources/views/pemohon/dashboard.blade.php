@extends('layouts.pemohon')

@section('title', 'Dashboard Pemohon - ELADILMIL')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    
    <!-- Banner Sambutan Utama -->
    <div class="bg-white rounded-3xl p-8 md:p-10 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex flex-col md:flex-row justify-between items-start md:items-center gap-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-slate-50 rounded-bl-full pointer-events-none -z-0"></div>
        
        <div class="relative z-10 space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-emerald-50 border border-emerald-100 text-[#0b4d3c] text-xs font-bold rounded-lg uppercase tracking-wider">
                <span class="w-1.5 h-1.5 rounded-full bg-[#0b4d3c]"></span>
                Portal Layanan Publik
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                Selamat Datang, {{ Auth::user()->name ?? 'Pemohon' }}
            </h1>
            <p class="text-sm text-slate-500 font-medium max-w-xl leading-relaxed">
                Kelola, ajukan, dan pantau seluruh permohonan layanan Anda di Pengadilan Militer I-05 Palembang dengan cepat dan transparan.
            </p>
        </div>

        <div class="relative z-10 shrink-0">
            <a href="{{ route('pemohon.pilih-layanan') }}" class="inline-flex items-center gap-2 px-6 py-3.5 bg-[#0b4d3c] text-white text-xs font-bold rounded-xl hover:bg-[#07362a] transition-all shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                <span>Buat Pengajuan Baru</span>
            </a>
        </div>
    </div>

    <!-- Statistik Status Pengajuan (4 Kolom ala PTIP) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1 -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-slate-50 border border-slate-100 text-slate-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                </div>
                <span class="px-2.5 py-1 bg-slate-100 text-slate-600 text-[10px] font-bold rounded-lg uppercase">Keseluruhan</span>
            </div>
            <h3 class="text-3xl font-black text-slate-900">{{ $totalPengajuan ?? 0 }}</h3>
            <p class="text-xs font-bold text-slate-400 mt-1">TOTAL PENGAJUAN SAYA</p>
        </div>

        <!-- Card 2 -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-amber-50 border border-amber-100 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <span class="px-2.5 py-1 bg-amber-100 text-amber-700 text-[10px] font-bold rounded-lg uppercase">Antrean</span>
            </div>
            <h3 class="text-3xl font-black text-slate-900">{{ $menunggu ?? 0 }}</h3>
            <p class="text-xs font-bold text-slate-400 mt-1">MENUNGGU VERIFIKASI</p>
        </div>

        <!-- Card 3 -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                </div>
                <span class="px-2.5 py-1 bg-blue-100 text-blue-700 text-[10px] font-bold rounded-lg uppercase">Aktif</span>
            </div>
            <h3 class="text-3xl font-black text-slate-900">{{ $diproses ?? 0 }}</h3>
            <p class="text-xs font-bold text-slate-400 mt-1">SEDANG DIPROSES</p>
        </div>

        <!-- Card 4 -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-100 text-[#0b4d3c] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-bold rounded-lg uppercase">Selesai</span>
            </div>
            <h3 class="text-3xl font-black text-slate-900">{{ $selesai ?? 0 }}</h3>
            <p class="text-xs font-bold text-slate-400 mt-1">PENGAJUAN DISETUJUI</p>
        </div>
    </div>

    <!-- Panduan Alur Pengajuan -->
    <div class="bg-white rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] p-8 space-y-6">
        <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
            <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h2 class="text-base font-bold text-slate-900">Panduan Alur Pengajuan Layanan</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-slate-50/50 p-6 rounded-2xl border border-slate-200/60 space-y-3">
                <div class="w-7 h-7 rounded-lg bg-emerald-100 text-[#0b4d3c] flex items-center justify-center text-xs font-extrabold">1</div>
                <h3 class="font-bold text-slate-900 text-sm">Pilih Jenis Layanan</h3>
                <p class="text-xs text-slate-500 leading-relaxed">Masuk ke menu Pengajuan Baru dan pilih kategori layanan sesuai kebutuhan Anda (Magang atau Penelitian).</p>
            </div>
            <div class="bg-slate-50/50 p-6 rounded-2xl border border-slate-200/60 space-y-3">
                <div class="w-7 h-7 rounded-lg bg-emerald-100 text-[#0b4d3c] flex items-center justify-center text-xs font-extrabold">2</div>
                <h3 class="font-bold text-slate-900 text-sm">Isi Formulir & Berkas</h3>
                <p class="text-xs text-slate-500 leading-relaxed">Lengkapi formulir biodata permohonan dan unggah dokumen persyaratan dalam format digital resmi.</p>
            </div>
            <div class="bg-slate-50/50 p-6 rounded-2xl border border-slate-200/60 space-y-3">
                <div class="w-7 h-7 rounded-lg bg-emerald-100 text-[#0b4d3c] flex items-center justify-center text-xs font-extrabold">3</div>
                <h3 class="font-bold text-slate-900 text-sm">Pantau Progres</h3>
                <p class="text-xs text-slate-500 leading-relaxed">Periksa status verifikasi secara berkala melalui menu Riwayat Pengajuan hingga permohonan selesai diproses.</p>
            </div>
        </div>
    </div>

</div>
@endsection