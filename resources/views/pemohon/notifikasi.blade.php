@extends('layouts.pemohon')

@section('title', 'Notifikasi - ELADILMIL')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] space-y-2">
        <div class="inline-flex items-center gap-2 px-3 py-1 bg-emerald-50 border border-emerald-100 text-[#0b4d3c] text-xs font-bold rounded-lg uppercase tracking-wider">
            <span class="w-1.5 h-1.5 rounded-full bg-[#0b4d3c]"></span>
            Pusat Pesan & Aktivitas
        </div>
        <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
            Notifikasi Saya
        </h1>
        <p class="text-sm text-slate-500 font-medium">
            Riwayat pesan, perubahan status, catatan perbaikan berkas, dan informasi ketersediaan surat balasan dari petugas.
        </p>
    </div>

    <div class="space-y-4">
        @forelse($notifikasis as $notif)
            <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex flex-col md:flex-row justify-between items-start md:items-center gap-6 hover:border-[#0b4d3c]/30 transition-all">
                <div class="space-y-2">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold uppercase
                            {{ $notif->status_tipe == 'selesai' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 
                              ($notif->status_tipe == 'diproses' ? 'bg-blue-50 text-blue-600 border border-blue-100' : 
                              ($notif->status_tipe == 'ditolak' || $notif->status_tipe == 'perbaikan' ? 'bg-red-50 text-red-600 border border-red-100' : 'bg-amber-50 text-amber-600 border border-amber-100')) }}">
                            {{ ucfirst($notif->status_tipe) }}
                        </span>
                        <span class="text-xs text-slate-400 font-semibold">{{ $notif->created_at->format('d M Y, H:i') }} WIB</span>
                    </div>

                    <h3 class="text-base font-extrabold text-slate-900">
                        {{ $notif->judul }}
                    </h3>

                    <p class="text-xs text-slate-600 leading-relaxed font-medium bg-slate-50 p-3 rounded-2xl border border-slate-100">
                        {{ $notif->pesan }}
                    </p>
                </div>

                @if($notif->pengajuan_id)
                <div class="shrink-0">
                    <a href="{{ route('pemohon.detail', $notif->pengajuan_id) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#0b4d3c] text-white text-xs font-bold rounded-xl hover:bg-[#083a2d] transition-all shadow-sm">
                        <span>Lihat Pengajuan</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-3xl p-12 text-center border border-slate-200/70 space-y-2">
                <p class="text-sm font-bold text-slate-600">Belum ada notifikasi masuk.</p>
                <p class="text-xs text-slate-400">Pemberitahuan terkait proses permohonan hukum Anda akan tampil di sini secara real-time.</p>
            </div>
        @endforelse
    </div>

</div>
@endsection