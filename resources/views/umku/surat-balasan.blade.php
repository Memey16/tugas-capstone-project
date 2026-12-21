@extends('layouts.umku')

@section('title', 'Arsip Surat Balasan - UMKU')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
        <h1 class="text-xl font-extrabold text-slate-900">Arsip Surat Balasan Resmi</h1>
        <p class="text-sm text-slate-500 mt-1">Daftar dokumen surat balasan yang telah diterbitkan dan disetujui untuk pemohon.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-5 px-8">No. Pengajuan</th>
                        <th class="py-5 px-8">Nama Pemohon & Instansi</th>
                        <th class="py-5 px-8">Jenis Layanan</th>
                        <th class="py-5 px-8 text-right">Unduh Dokumen</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-sm font-medium">
                    @forelse($pengajuans as $item)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-5 px-8 text-slate-800 font-bold">#{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="py-5 px-8">
                            <span class="block text-slate-800 font-bold">{{ $item->nama ?? $item->user->name }}</span>
                            <span class="block text-slate-400 text-xs">{{ $item->asal_instansi }}</span>
                        </td>
                        <td class="py-5 px-8 text-slate-700 capitalize">{{ str_replace('-', ' ', $item->jenis_layanan) }}</td>
                        <td class="py-5 px-8 text-right">
                            @if($item->surat_balasan)
                                <a href="{{ asset('storage/' . $item->surat_balasan) }}" download class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 rounded-xl text-xs font-bold transition-all border border-emerald-200">
                                    Unduh Surat PDF
                                </a>
                            @else
                                <span class="text-xs text-slate-400 italic">File belum tersedia</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-12 text-center text-slate-400 text-sm">
                            Belum ada surat balasan resmi yang diunggah.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection