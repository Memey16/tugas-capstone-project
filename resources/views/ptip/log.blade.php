@extends('layouts.ptip')

@section('title', 'Log Aktivitas Sistem - PTIP')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    
    <!-- Header -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-sm flex justify-between items-center">
        <div>
            <a href="{{ route('ptip.laporan') }}" class="text-indigo-600 text-sm font-bold hover:underline mb-2 inline-block">&larr; Kembali ke Laporan</a>
            <h1 class="text-2xl font-extrabold text-slate-900">Log Aktivitas Pengguna</h1>
            <p class="text-sm text-slate-500 mt-1">Pantau riwayat aksi pengguna, pengajuan masuk, dan perubahan status dalam sistem.</p>
        </div>
        <div class="hidden md:block">
            <div class="w-12 h-12 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
            </div>
        </div>
    </div>

    <!-- Tabel Log -->
    <div class="bg-white rounded-3xl border border-slate-200/70 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 bg-slate-50/50">
            <h3 class="font-bold text-slate-800 text-sm">Riwayat Sistem Terbaru (50 Aktivitas Terakhir)</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white border-b border-slate-100 text-xs font-bold text-slate-400 uppercase">
                        <th class="py-4 px-6">Waktu</th>
                        <th class="py-4 px-6">Pengguna</th>
                        <th class="py-4 px-6">Aktivitas & Modul</th>
                        <th class="py-4 px-6">Detail Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-sm">
                    @forelse($logs as $log)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="py-4 px-6 text-slate-500 font-medium whitespace-nowrap">
                            {{ $log->updated_at->format('d M Y, H:i') }}
                        </td>
                        <td class="py-4 px-6 font-bold text-slate-700">
                            {{ $log->user->name ?? 'User Dihapus' }}
                            <span class="block text-xs text-slate-400 font-normal">Role: Pemohon</span>
                        </td>
                        <td class="py-4 px-6 text-slate-600">
                            @if($log->created_at == $log->updated_at)
                                <span class="text-indigo-600 font-bold">Membuat pengajuan baru</span>
                            @else
                                <span class="text-amber-600 font-bold">Pembaruan status pengajuan</span>
                            @endif
                            <span class="block text-xs text-slate-400 mt-0.5">Modul: Layanan {{ ucfirst(str_replace('-', ' ', $log->jenis_layanan ?? '-')) }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="inline-flex px-2 py-1 rounded-md text-[11px] font-bold border 
                                {{ $log->status == 'selesai' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($log->status == 'ditolak' ? 'bg-red-50 text-red-600 border-red-100' : 'bg-slate-50 text-slate-600 border-slate-200') }}">
                                {{ strtoupper($log->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-10 text-center text-slate-400">Belum ada log aktivitas yang terekam.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection