@extends('layouts.tni')

@section('title', 'Riwayat Permohonan SKTPD - ELADILMIL')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900">Riwayat & Status Permohonan SKTPD</h1>
            <p class="text-sm text-slate-500 mt-1">Pantau progres verifikasi dan unduh dokumen SKTPD yang telah diterbitkan Bagian Kepaniteraan.</p>
        </div>
        <a href="{{ route('tni.form') }}" class="px-5 py-3 bg-[#0b4d3c] text-white text-xs font-bold rounded-xl hover:bg-[#07362a] transition-all shadow-sm">
            + Ajukan SKTPD Baru
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-sm font-bold">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-2xl text-sm font-bold">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-5 px-6">No. Registrasi</th>
                        <th class="py-5 px-6">Identitas & Kesatuan</th>
                        <th class="py-5 px-6">Keperluan</th>
                        <th class="py-5 px-6">Status</th>
                        <th class="py-5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-sm font-medium">
                    @forelse($pengajuans as $item)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-5 px-6 font-bold text-slate-800">
                            {{ $item->kode_pengajuan ?? '#' . str_pad($item->id, 4, '0', STR_PAD_LEFT) }}
                            <span class="block text-xs font-normal text-slate-400 mt-0.5">{{ $item->created_at->format('d M Y') }}</span>
                        </td>
                        <td class="py-5 px-6">
                            <span class="block font-bold text-slate-800">{{ $item->pangkat_korps }} {{ $item->nama }}</span>
                            <span class="block text-xs text-slate-500">NRP. {{ $item->nrp }} • {{ $item->kesatuan }}</span>
                        </td>
                        <td class="py-5 px-6 text-slate-600 max-w-xs">{{ \Illuminate\Support\Str::limit($item->keperluan, 50) }}</td>
                        <td class="py-5 px-6">
                            <span class="inline-flex px-3 py-1 rounded-full text-[11px] font-bold uppercase border
                                {{ $item->status == 'selesai' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($item->status == 'diproses' ? 'bg-blue-50 text-blue-600 border-blue-100' : ($item->status == 'ditolak' || $item->status == 'perbaikan' ? 'bg-red-50 text-red-600 border-red-100' : 'bg-amber-50 text-amber-600 border-amber-100')) }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td class="py-5 px-6 text-right">
                            <div class="inline-flex items-center gap-2">
                                @if($item->status === 'selesai' && $item->surat_balasan)
                                    <a href="{{ asset('storage/' . $item->surat_balasan) }}" download class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition-all shadow-sm">
                                        Unduh SKTPD
                                    </a>
                                @endif
                                <a href="{{ route('tni.detail', $item->id) }}" class="px-4 py-2 bg-[#0b4d3c] hover:bg-[#07362a] text-white text-xs font-bold rounded-xl transition-all shadow-sm">
                                    Detail
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-slate-400 text-sm">
                            Belum ada riwayat permohonan SKTPD.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection