@extends('layouts.panitera')

@section('title', 'Arsip SKTPD Terbit - Kepaniteraan')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
        <h1 class="text-xl font-extrabold text-slate-900">Arsip SKTPD Telah Terbit</h1>
        <p class="text-sm text-slate-500 mt-1">Daftar Surat Keterangan Tidak Pernah Dipidana (SKTPD) yang telah diterbitkan oleh Bagian Kepaniteraan.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-5 px-6">No. Registrasi</th>
                        <th class="py-5 px-6">Pangkat / Nama</th>
                        <th class="py-5 px-6">NRP & Kesatuan</th>
                        <th class="py-5 px-6">Tanggal Terbit</th>
                        <th class="py-5 px-6 text-right">Dokumen SKTPD</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-sm font-medium">
                    @forelse($pengajuans as $item)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-5 px-6 font-bold text-slate-800">{{ $item->kode_pengajuan ?? '#' . str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="py-5 px-6 font-bold text-slate-800">{{ $item->pangkat_korps }} {{ $item->nama }}</td>
                        <td class="py-5 px-6">
                            <span class="block text-slate-700 font-semibold">NRP. {{ $item->nrp ?? '-' }}</span>
                            <span class="block text-xs text-slate-400">{{ $item->kesatuan ?? '-' }}</span>
                        </td>
                        <td class="py-5 px-6 text-slate-500">{{ $item->updated_at->format('d M Y') }}</td>
                        <td class="py-5 px-6 text-right">
                            <div class="inline-flex gap-2">
                                @if($item->surat_balasan)
                                    <a href="{{ asset('storage/' . $item->surat_balasan) }}" target="_blank" class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition-all">
                                        Lihat SKTPD
                                    </a>
                                @endif
                                <a href="{{ route('panitera.detail', $item->id) }}" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition-all">
                                    Detail
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-slate-400 text-sm">
                            Belum ada SKTPD yang diterbitkan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection