@extends('layouts.ptip')

@section('title', 'Dashboard Admin PTIP - ELADILMIL')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    
    <!-- Banner Sambutan -->
    <div class="bg-white rounded-3xl p-8 md:p-10 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex flex-col md:flex-row justify-between items-start md:items-center gap-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-slate-50 rounded-bl-full pointer-events-none -z-0"></div>
        
        <div class="relative z-10 space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-emerald-50 border border-emerald-100 text-[#0b4d3c] text-xs font-bold rounded-lg uppercase tracking-wider">
                <span class="w-1.5 h-1.5 rounded-full bg-[#0b4d3c]"></span>
                Panel Administrator Sistem
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                Selamat Datang, {{ Auth::user()->name ?? 'Administrator' }}
            </h1>
            <p class="text-sm text-slate-500 font-medium max-w-xl leading-relaxed">
                Kelola infrastruktur sistem, monitoring aktivitas layanan, dan manajemen hak akses pengguna Pengadilan Militer I-05 Palembang.
            </p>
        </div>

        <div class="relative z-10 shrink-0">
            <a href="{{ route('ptip.pengguna') }}" class="inline-flex items-center gap-2 px-6 py-3.5 bg-[#0b4d3c] text-white text-xs font-bold rounded-xl hover:bg-[#07362a] transition-all shadow-sm">
                <span>Kelola Pengguna Sistem</span>
            </a>
        </div>
    </div>

    <!-- Statistik Utama (4 Kolom) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1 -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-slate-50 border border-slate-100 text-slate-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <span class="px-2.5 py-1 bg-slate-100 text-slate-600 text-[10px] font-bold rounded-lg uppercase">Terdaftar</span>
            </div>
            <h3 class="text-3xl font-black text-slate-900">{{ $totalUsers ?? 0 }}</h3>
            <p class="text-xs font-bold text-slate-400 mt-1">TOTAL PENGGUNA</p>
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
                <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-bold rounded-lg uppercase">Riwayat</span>
            </div>
            <h3 class="text-3xl font-black text-slate-900">{{ $selesai ?? 0 }}</h3>
            <p class="text-xs font-bold text-slate-400 mt-1">PENGAJUAN SELESAI</p>
        </div>
    </div>

    <!-- Tabel Pengajuan Terbaru -->
    <div class="bg-white rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] overflow-hidden">
        <div class="p-6 md:p-8 border-b border-slate-100 flex justify-between items-center">
            <div>
                <h3 class="font-extrabold text-slate-900 text-base">Monitoring Pengajuan Terbaru</h3>
                <p class="text-xs font-bold text-slate-400 mt-1">Daftar aktivitas pengajuan terakhir yang masuk ke dalam sistem.</p>
            </div>
            <a href="{{ url('/ptip/pemantauan') }}" class="text-xs font-bold text-[#0b4d3c] hover:underline">Lihat Semua &rarr;</a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-4 px-8">No. Pengajuan</th>
                        <th class="py-4 px-8">Nama Pemohon</th>
                        <th class="py-4 px-8">Tanggal Masuk</th>
                        <th class="py-4 px-8 text-right">Status Saat Ini</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-sm font-medium">
                    @forelse($pengajuanTerbaru ?? [] as $ajuan)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="py-4 px-8 font-bold text-slate-900">#{{ $ajuan->id }}</td>
                        <td class="py-4 px-8 text-slate-600">{{ $ajuan->user->name ?? 'User Dihapus' }}</td>
                        <td class="py-4 px-8 text-slate-500">{{ $ajuan->created_at->format('d M Y, H:i') }}</td>
                        <td class="py-4 px-8 text-right">
                            <span class="inline-flex px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider
                                {{ $ajuan->status == 'menunggu' ? 'bg-amber-100 text-amber-700' : 
                                  ($ajuan->status == 'diproses' ? 'bg-blue-100 text-blue-700' : 
                                  ($ajuan->status == 'selesai' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700')) }}">
                                {{ $ajuan->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-slate-400 text-sm italic">Belum ada data pengajuan dalam sistem.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection