@extends('layouts.umku')

@section('title', 'Pemeriksaan Dokumen - UMKU')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
        <h1 class="text-xl font-extrabold text-slate-900">Antrean Pemeriksaan Dokumen Baru</h1>
        <p class="text-sm text-slate-500 mt-1">Daftar permohonan yang baru masuk dan memerlukan verifikasi kelengkapan berkas.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-5 px-8">No. Pengajuan</th>
                        <th class="py-5 px-8">Nama Pemohon</th>
                        <th class="py-5 px-8">Layanan & Tanggal</th>
                        <th class="py-5 px-8">Status</th>
                        <th class="py-5 px-8 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-sm font-medium">
                    @forelse($pengajuans as $item)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-5 px-8 text-slate-800 font-bold">#{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="py-5 px-8 text-slate-600">{{ $item->user->name ?? 'Anonim' }}</td>
                        <td class="py-5 px-8">
                            <span class="block text-slate-700 font-bold capitalize">{{ str_replace('-', ' ', $item->jenis_layanan) }}</span>
                            <span class="block text-slate-400 text-xs mt-0.5">{{ $item->created_at->format('d M Y') }}</span>
                        </td>
                        <td class="py-5 px-8">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold border bg-amber-50 text-amber-600 border-amber-100">
                                Menunggu
                            </span>
                        </td>
                        <td class="py-5 px-8 text-right">
                            <a href="{{ route('umku.detail', $item->id) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-[#0b4d3c] text-white text-xs font-bold rounded-xl hover:bg-[#07362a] transition-all shadow-sm">
                                Periksa Berkas
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-slate-400 text-sm">
                            Tidak ada antrean dokumen yang perlu diperiksa saat ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection