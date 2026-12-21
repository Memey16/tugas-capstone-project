@extends('layouts.panitera')

@section('title', 'Dashboard Kepaniteraan - ELADILMIL')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">

    <!-- Banner Header -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <span class="inline-flex px-3 py-1 bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold rounded-lg uppercase tracking-wider mb-2">
                Kepaniteraan Pidana Militer
            </span>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Dashboard Layanan SKTPD TNI</h1>
            <p class="text-sm text-slate-500 mt-1">Ringkasan permohonan Surat Keterangan Tidak Pernah Dipidana (SKTPD) dari Prajurit TNI.</p>
        </div>
        <a href="{{ route('panitera.pemeriksaan') }}" class="px-5 py-3 bg-[#0b4d3c] hover:bg-[#07362a] text-white text-xs font-bold rounded-xl transition-all shadow-sm">
            Periksa Berkas Baru ({{ $pengajuans->where('status', 'menunggu')->count() }})
        </a>
    </div>

    <!-- Kartu Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white p-6 rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Permohonan</p>
            <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $pengajuans->count() }}</p>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
            <p class="text-xs font-bold text-amber-600 uppercase tracking-wider">Menunggu Pemeriksaan</p>
            <p class="text-3xl font-extrabold text-amber-600 mt-2">{{ $pengajuans->where('status', 'menunggu')->count() }}</p>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
            <p class="text-xs font-bold text-blue-600 uppercase tracking-wider">Diproses / Perbaikan</p>
            <p class="text-3xl font-extrabold text-blue-600 mt-2">{{ $pengajuans->whereIn('status', ['diproses', 'perbaikan'])->count() }}</p>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
            <p class="text-xs font-bold text-emerald-600 uppercase tracking-wider">SKTPD Terbit</p>
            <p class="text-3xl font-extrabold text-emerald-600 mt-2">{{ $pengajuans->where('status', 'selesai')->count() }}</p>
        </div>
    </div>

    <!-- Tabel Antrean Permohonan Terbaru -->
    <div class="bg-white rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <h3 class="font-extrabold text-slate-900 text-base">Permohonan SKTPD Terbaru</h3>
            <a href="{{ route('panitera.pengajuan') }}" class="text-xs font-bold text-[#0b4d3c] hover:underline">Lihat Semua &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-4 px-6">No. Registrasi</th>
                        <th class="py-4 px-6">Pemohon (Pangkat / Nama)</th>
                        <th class="py-4 px-6">NRP & Kesatuan</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-sm font-medium">
                    @forelse($pengajuans->take(10) as $item)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-4 px-6 font-bold text-slate-800">
                            {{ $item->kode_pengajuan ?? '#' . str_pad($item->id, 4, '0', STR_PAD_LEFT) }}
                            <span class="block text-xs font-normal text-slate-400 mt-0.5">{{ $item->created_at->format('d M Y') }}</span>
                        </td>
                        <td class="py-4 px-6 font-bold text-slate-800">{{ $item->pangkat_korps }} {{ $item->nama }}</td>
                        <td class="py-4 px-6">
                            <span class="block text-slate-700 font-semibold">NRP. {{ $item->nrp ?? '-' }}</span>
                            <span class="block text-xs text-slate-400">{{ $item->kesatuan ?? '-' }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="inline-flex px-3 py-1 rounded-full text-[11px] font-bold uppercase border
                                {{ $item->status == 'selesai' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($item->status == 'diproses' ? 'bg-blue-50 text-blue-600 border-blue-100' : ($item->status == 'ditolak' || $item->status == 'perbaikan' ? 'bg-red-50 text-red-600 border-red-100' : 'bg-amber-50 text-amber-600 border-amber-100')) }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <a href="{{ route('panitera.detail', $item->id) }}" class="px-4 py-2 bg-[#0b4d3c] hover:bg-[#07362a] text-white text-xs font-bold rounded-xl transition-all shadow-sm">
                                Periksa Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-slate-400 text-sm">
                            Belum ada permohonan SKTPD yang masuk.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection