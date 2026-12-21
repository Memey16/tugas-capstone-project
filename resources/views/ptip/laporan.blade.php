@extends('layouts.ptip')

@section('title', 'Laporan & Pemeliharaan Sistem - PTIP')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">
    
    <!-- 1. HEADER HALAMAN -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <span class="inline-flex px-3 py-1 bg-indigo-50 text-indigo-700 text-xs font-bold rounded-lg uppercase tracking-wider mb-2">
                Pusat Kendali Admin PTIP
            </span>
            <h1 class="text-2xl font-extrabold text-slate-900">Laporan & Pemeliharaan Sistem</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola rekapitulasi data layanan, pantau log aktivitas, dan lakukan pemeliharaan basis data.</p>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- BAGIAN A: REKAPITULASI & LAPORAN LAYANAN   -->
    <!-- (Sesuai Syarat E: Melihat rekapitulasi & Ekspor) -->
    <!-- ========================================== -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] space-y-6">
        <div class="flex justify-between items-center border-b border-slate-100 pb-4">
            <h3 class="font-extrabold text-slate-900 text-lg">A. Rekapitulasi Pengajuan Layanan</h3>
            
            <!-- Tombol Ekspor (Syarat: Mengekspor laporan ke format yang dibutuhkan) -->
            <div class="flex items-center gap-2">
                <a href="{{ route('ptip.laporan', array_merge(request()->all(), ['export' => 'excel'])) }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-bold transition-all shadow-sm">
                    Ekspor Excel
                </a>
                <a href="{{ route('ptip.laporan', array_merge(request()->all(), ['export' => 'word'])) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-bold transition-all shadow-sm">
                    Ekspor Word
                </a>
            </div>
        </div>
        
        <!-- Form Filter (Syarat: Memfilter laporan berdasarkan periode, layanan, dan status) -->
        <form method="GET" action="{{ route('ptip.laporan') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="w-full rounded-xl border-slate-200 text-xs p-3 focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Sampai Tanggal</label>
                <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}" class="w-full rounded-xl border-slate-200 text-xs p-3 focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Status Pengajuan</label>
                <select name="status" class="w-full rounded-xl border-slate-200 text-xs p-3 focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Semua Status</option>
                    <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="perbaikan" {{ request('status') == 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm">
                    Terapkan Filter
                </button>
            </div>
        </form>

        <!-- Tabel Data Laporan -->
        <div class="overflow-x-auto mt-4 border rounded-xl">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">Nama Pemohon</th>
                        <th class="py-3 px-4">Layanan</th>
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($pengajuans as $item)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="py-3 px-4 font-bold text-indigo-600">#{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="py-3 px-4 text-slate-700">{{ $item->nama ?? $item->user->name ?? 'Anonim' }}</td>
                        <td class="py-3 px-4 text-slate-700 capitalize">{{ str_replace('-', ' ', $item->jenis_layanan) }}</td>
                        <td class="py-3 px-4 text-slate-500">{{ $item->created_at->format('d M Y') }}</td>
                        <td class="py-3 px-4">
                            <span class="inline-flex px-2 py-1 rounded-md text-[11px] font-bold border 
                                {{ $item->status == 'selesai' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($item->status == 'ditolak' ? 'bg-red-50 text-red-600 border-red-100' : 'bg-amber-50 text-amber-600 border-amber-100') }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-slate-400">Tidak ada data sesuai filter.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- BAGIAN B: PEMELIHARAAN & SISTEM            -->
    <!-- (Sesuai Syarat E: Konfigurasi, Log Aktivitas, Backup) -->
    <!-- ========================================== -->
    <div class="bg-slate-900 rounded-3xl p-8 shadow-lg text-white space-y-6">
        <div class="border-b border-slate-700 pb-4">
            <h3 class="font-extrabold text-lg text-white">B. Pemeliharaan Sistem (System Maintenance)</h3>
            <p class="text-sm text-slate-400 mt-1">Akses khusus Admin PTIP untuk menjaga stabilitas dan keamanan aplikasi.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- 1. Pantau Aktivitas (Syarat: Memantau aktivitas pengguna) -->
            <div class="bg-slate-800 rounded-2xl p-6 border border-slate-700 hover:border-indigo-500 transition-colors">
                <div class="w-12 h-12 rounded-xl bg-indigo-500/20 flex items-center justify-center mb-4 text-indigo-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                </div>
                <h4 class="font-bold text-white mb-2">Log Aktivitas Pengguna</h4>
                <p class="text-xs text-slate-400 mb-4">Pantau riwayat login, aksi tambah/hapus data oleh user & UMKU.</p>
                <a href="{{ route('ptip.log') }}" class="block text-center w-full py-2 bg-slate-700 hover:bg-indigo-600 text-white text-xs font-bold rounded-lg transition-colors">
                    Lihat Log Sistem
                </a>
            </div>

            <!-- 2. Pencadangan (Syarat: Mengelola pencadangan data) -->
            <div class="bg-slate-800 rounded-2xl p-6 border border-slate-700 hover:border-emerald-500 transition-colors">
                <div class="w-12 h-12 rounded-xl bg-emerald-500/20 flex items-center justify-center mb-4 text-emerald-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path></svg>
                </div>
                <h4 class="font-bold text-white mb-2">Pencadangan Database</h4>
                <p class="text-xs text-slate-400 mb-4">Lakukan backup data SQL sistem ELADILMIL secara berkala.</p>
                <a href="{{ route('ptip.backup') }}" class="block text-center w-full py-2 bg-slate-700 hover:bg-emerald-600 text-white text-xs font-bold rounded-lg transition-colors">
                    Unduh Backup Data
                </a>
            </div>

            <!-- 3. Konfigurasi (Syarat: Mengelola konfigurasi teknis) -->
            <div class="bg-slate-800 rounded-2xl p-6 border border-slate-700 hover:border-amber-500 transition-colors">
                <div class="w-12 h-12 rounded-xl bg-amber-500/20 flex items-center justify-center mb-4 text-amber-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <h4 class="font-bold text-white mb-2">Konfigurasi Teknis</h4>
                <p class="text-xs text-slate-400 mb-4">Pengaturan variabel sistem, notifikasi email, dan maintenance mode.</p>
                <a href="{{ route('ptip.konfigurasi') }}" class="block text-center w-full py-2 bg-slate-700 hover:bg-amber-600 text-white text-xs font-bold rounded-lg transition-colors">
                    Buka Konfigurasi
                </a>
            </div>

        </div>
    </div>

</div>
@endsection