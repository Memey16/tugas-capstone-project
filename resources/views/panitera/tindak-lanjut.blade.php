@extends('layouts.panitera')

@section('title', 'Tindak Lanjut Penerbitan SKTPD - Kepaniteraan')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
        <h1 class="text-xl font-extrabold text-slate-900">Tindak Lanjut & Penerbitan SKTPD</h1>
        <p class="text-sm text-slate-500 mt-1">Daftar permohonan yang berkasnya telah valid (siap unggah SKTPD PDF) maupun yang sedang menunggu perbaikan pemohon.</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-5 px-6">No. Registrasi</th>
                        <th class="py-5 px-6">Pangkat / Nama</th>
                        <th class="py-5 px-6">NRP & Kesatuan</th>
                        <th class="py-5 px-6">Status</th>
                        <th class="py-5 px-6 text-right">Aksi</th>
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
                        <td class="py-5 px-6">
                            <span class="inline-flex px-3 py-1 rounded-full text-[11px] font-bold uppercase border
                                {{ $item->status == 'diproses' ? 'bg-blue-50 text-blue-600 border-blue-100' : 'bg-red-50 text-red-600 border-red-100' }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td class="py-5 px-6 text-right">
                            <a href="{{ route('panitera.detail', $item->id) }}" class="px-4 py-2 bg-[#0b4d3c] hover:bg-[#07362a] text-white text-xs font-bold rounded-xl transition-all shadow-sm">
                                {{ $item->status === 'diproses' ? 'Unggah SKTPD' : 'Lihat Detail' }}
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-slate-400 text-sm">
                            Tidak ada permohonan dalam tahap tindak lanjut.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection