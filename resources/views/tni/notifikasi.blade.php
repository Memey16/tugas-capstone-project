@extends('layouts.tni')

@section('title', 'Notifikasi - ELADILMIL')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
        <h1 class="text-xl font-extrabold text-slate-900">Notifikasi Layanan SKTPD</h1>
        <p class="text-sm text-slate-500 mt-1">Pemberitahuan pembaruan status verifikasi dan penerbitan SKTPD Anda.</p>
    </div>

    <div class="space-y-3">
        @forelse($notifications as $notif)
            <div class="bg-white rounded-2xl p-5 border border-slate-200/70 shadow-[0_2px_10px_rgba(0,0,0,0.02)] flex justify-between items-start gap-4">
                <div>
                    <h4 class="text-sm font-extrabold text-slate-900">{{ $notif->judul }}</h4>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">{{ $notif->pesan }}</p>
                    <span class="text-[11px] text-slate-400 mt-2 block">{{ $notif->created_at->diffForHumans() }}</span>
                </div>
                @if($notif->pengajuan_id)
                    <a href="{{ route('tni.detail', $notif->pengajuan_id) }}" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl shrink-0">
                        Lihat
                    </a>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-3xl p-12 border border-slate-200/70 text-center text-slate-400 text-sm">
                Belum ada notifikasi.
            </div>
        @endforelse
    </div>
</div>
@endsection