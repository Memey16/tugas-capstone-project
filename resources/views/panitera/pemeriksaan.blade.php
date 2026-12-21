@extends('layouts.panitera')

@section('title', 'Pemeriksaan Berkas SKTPD - Kepaniteraan')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
        <h1 class="text-xl font-extrabold text-slate-900">Antrean Pemeriksaan Berkas SKTPD</h1>
        <p class="text-sm text-slate-500 mt-1">Permohonan SKTPD baru yang menunggu verifikasi kelengkapan dokumen (Surat Permohonan / Surat Pengantar Resmi, KTA untuk TNI Aktif atau KTP untuk TNI Purnawirawan, dan Pas Foto).</p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-5 px-6">No. Registrasi</th>
                        <th class="py-5 px-6">Pangkat / Nama</th>
                        <th class="py-5 px-6">NRP &amp; Kesatuan</th>
                        <th class="py-5 px-6">Tanggal Masuk</th>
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
                            @if($item->file_kta && $item->file_ktp)
                                <span class="inline-flex mt-1 px-2 py-0.5 bg-blue-50 text-blue-700 border border-blue-200 rounded-md text-[10px] font-bold">KTA &amp; KTP</span>
                            @elseif($item->file_kta)
                                <span class="inline-flex mt-1 px-2 py-0.5 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-md text-[10px] font-bold">TNI Aktif (KTA)</span>
                            @elseif($item->file_ktp)
                                <span class="inline-flex mt-1 px-2 py-0.5 bg-amber-50 text-amber-800 border border-amber-200 rounded-md text-[10px] font-bold">Purnawirawan (KTP)</span>
                            @endif
                        </td>
                        <td class="py-5 px-6 text-slate-500">{{ $item->created_at->format('d M Y, H:i') }}</td>
                        <td class="py-5 px-6 text-right">
                            <a href="{{ route('panitera.detail', $item->id) }}" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-xl transition-all shadow-sm">
                                Verifikasi Berkas
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-slate-400 text-sm">
                            Tidak ada berkas SKTPD baru yang menunggu pemeriksaan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection