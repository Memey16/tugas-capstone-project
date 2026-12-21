@extends('layouts.umku')

@section('title', 'Dashboard UMKU - ELADILMIL')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    
    <!-- Banner Sambutan Utama -->
    <div class="bg-white rounded-3xl p-8 md:p-10 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex flex-col md:flex-row justify-between items-start md:items-center gap-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-slate-50 rounded-bl-full pointer-events-none -z-0"></div>
        
        <div class="relative z-10 space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-emerald-50 border border-emerald-100 text-[#0b4d3c] text-xs font-bold rounded-lg uppercase tracking-wider">
                <span class="w-1.5 h-1.5 rounded-full bg-[#0b4d3c]"></span>
                Panel Umum & Keuangan
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                Selamat Datang, {{ Auth::user()->name ?? 'Petugas UMKU' }}
            </h1>
            <p class="text-sm text-slate-500 font-medium max-w-xl leading-relaxed">
                Periksa kelengkapan dokumen, kelola status permohonan layanan, dan proses tindak lanjut surat balasan secara terintegrasi.
            </p>
        </div>

        <div class="relative z-10 shrink-0">
            <a href="#antrean" class="inline-flex items-center gap-2 px-6 py-3.5 bg-[#0b4d3c] text-white text-xs font-bold rounded-xl hover:bg-[#07362a] transition-all shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                <span>Cek Antrean Masuk</span>
            </a>
        </div>
    </div>

    <!-- Statistik Status Pengajuan (4 Kolom Kembar Identik) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1: Keseluruhan -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-slate-50 border border-slate-100 text-slate-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                </div>
                <span class="px-2.5 py-1 bg-slate-100 text-slate-600 text-[10px] font-bold rounded-lg uppercase">Keseluruhan</span>
            </div>
            <h3 class="text-3xl font-black text-slate-900">{{ $pengajuans->count() ?? 0 }}</h3>
            <p class="text-xs font-bold text-slate-400 mt-1">TOTAL PENGAJUAN</p>
        </div>

        <!-- Card 2: Menunggu -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-amber-50 border border-amber-100 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <span class="px-2.5 py-1 bg-amber-100 text-amber-700 text-[10px] font-bold rounded-lg uppercase">Antrean</span>
            </div>
            <h3 class="text-3xl font-black text-slate-900">{{ $pengajuans->where('status', 'menunggu')->count() ?? 0 }}</h3>
            <p class="text-xs font-bold text-slate-400 mt-1">MENUNGGU VERIFIKASI</p>
        </div>

        <!-- Card 3: Diproses -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                </div>
                <span class="px-2.5 py-1 bg-blue-100 text-blue-700 text-[10px] font-bold rounded-lg uppercase">Aktif</span>
            </div>
            <h3 class="text-3xl font-black text-slate-900">{{ $pengajuans->where('status', 'diproses')->count() ?? 0 }}</h3>
            <p class="text-xs font-bold text-slate-400 mt-1">SEDANG DIPROSES</p>
        </div>

        <!-- Card 4: Selesai -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-100 text-[#0b4d3c] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-bold rounded-lg uppercase">Selesai</span>
            </div>
            <h3 class="text-3xl font-black text-slate-900">{{ $pengajuans->where('status', 'selesai')->count() ?? 0 }}</h3>
            <p class="text-xs font-bold text-slate-400 mt-1">PENGAJUAN DISETUJUI</p>
        </div>
    </div>

    <!-- Tabel Antrean Pengajuan (Gaya Header Identik PTIP/Pemohon) -->
    <div id="antrean" class="bg-white rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] overflow-hidden">
        
        <div class="p-6 md:p-8 border-b border-slate-100 flex justify-between items-center">
            <div>
                <h3 class="font-extrabold text-slate-900 text-base">Daftar Antrean Pengajuan Masuk</h3>
                <p class="text-xs font-bold text-slate-400 mt-1">Pantau dan verifikasi dokumen yang diajukan oleh pemohon.</p>
            </div>
            <a href="{{ url('/umku/pengajuan') }}" class="text-xs font-bold text-[#0b4d3c] hover:underline">Kelola Semua &rarr;</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-4 px-8">No. Pengajuan</th>
                        <th class="py-4 px-8">Nama Pemohon</th>
                        <th class="py-4 px-8">Layanan & Tanggal</th>
                        <th class="py-4 px-8">Status Terkini</th>
                        <th class="py-4 px-8 text-right">Aksi Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-sm font-medium">
                    @forelse($pengajuans->take(5) as $item)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="py-4 px-8 text-slate-900 font-bold">#{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="py-4 px-8 text-slate-600">{{ $item->user->name ?? 'Anonim' }}</td>
                        <td class="py-4 px-8">
                            <span class="block text-slate-900 font-bold">{{ $item->jenis_layanan ?? 'Pengajuan' }}</span>
                            <span class="block text-slate-400 text-[11px] mt-0.5">{{ $item->created_at->format('d M Y, H:i') }}</span>
                        </td>
                        <td class="py-4 px-8">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border 
                                {{ $item->status == 'selesai' ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : 
                                  ($item->status == 'diproses' ? 'bg-blue-50 text-blue-700 border-blue-100' : 
                                  ($item->status == 'ditolak' ? 'bg-red-50 text-red-700 border-red-100' : 'bg-amber-50 text-amber-700 border-amber-100')) }}">
                                {{ $item->status ?? 'menunggu' }}
                            </span>
                        </td>
                        <td class="py-4 px-8 text-right">
                            <a href="{{ route('umku.detail', $item->id) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-[#0b4d3c] text-white text-xs font-bold rounded-xl hover:bg-[#07362a] transition-all shadow-sm">
                                Periksa Berkas
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-slate-400 text-sm italic">Belum ada dokumen pengajuan yang masuk ke sistem.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection