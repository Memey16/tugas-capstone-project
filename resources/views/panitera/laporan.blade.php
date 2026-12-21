@extends('layouts.panitera')

@section('title', 'Laporan SKTPD - Kepaniteraan')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900">Laporan & Rekapitulasi SKTPD TNI</h1>
            <p class="text-sm text-slate-500 mt-1">Filter periode penerbitan SKTPD dan ekspor rekapitulasi ke Excel atau Word.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ request()->fullUrlWithQuery(['export' => 'excel']) }}" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition-all shadow-sm">
                Ekspor Excel (.xls)
            </a>
            <a href="{{ request()->fullUrlWithQuery(['export' => 'word']) }}" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition-all shadow-sm">
                Ekspor Word (.doc)
            </a>
        </div>
    </div>

    <!-- Filter Tanggal & Status -->
    <form method="GET" action="{{ route('panitera.laporan') }}" class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Dari Tanggal</label>
            <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Sampai Tanggal</label>
            <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase mb-2">Status</label>
            <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                <option value="">Semua Status</option>
                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 py-2.5 bg-[#0b4d3c] text-white text-xs font-bold rounded-xl hover:bg-[#07362a]">
                Tampilkan
            </button>
            <a href="{{ route('panitera.laporan') }}" class="px-4 py-2.5 bg-slate-100 text-slate-600 text-xs font-bold rounded-xl hover:bg-slate-200">
                Reset
            </a>
        </div>
    </form>

    <!-- Ringkasan Angka -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-white p-6 rounded-3xl border border-slate-200/70">
            <p class="text-xs font-bold text-slate-400 uppercase">Total Permohonan</p>
            <p class="text-3xl font-extrabold text-slate-900 mt-1">{{ $total }}</p>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200/70">
            <p class="text-xs font-bold text-emerald-600 uppercase">SKTPD Terbit</p>
            <p class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $selesai }}</p>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200/70">
            <p class="text-xs font-bold text-red-600 uppercase">Ditolak</p>
            <p class="text-3xl font-extrabold text-red-600 mt-1">{{ $ditolak }}</p>
        </div>
    </div>

    <!-- Tabel Rekap -->
    <div class="bg-white rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-4 px-6">No. Registrasi</th>
                        <th class="py-4 px-6">Pangkat / Nama</th>
                        <th class="py-4 px-6">NRP</th>
                        <th class="py-4 px-6">Kesatuan</th>
                        <th class="py-4 px-6">Tanggal</th>
                        <th class="py-4 px-6">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-sm font-medium">
                    @forelse($pengajuans as $p)
                    <tr>
                        <td class="py-4 px-6 font-bold text-slate-800">{{ $p->kode_pengajuan ?? '#' . str_pad($p->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="py-4 px-6 font-bold text-slate-800">{{ $p->pangkat_korps }} {{ $p->nama }}</td>
                        <td class="py-4 px-6 text-slate-600">{{ $p->nrp ?? '-' }}</td>
                        <td class="py-4 px-6 text-slate-600">{{ $p->kesatuan ?? '-' }}</td>
                        <td class="py-4 px-6 text-slate-500">{{ $p->created_at->format('d M Y') }}</td>
                        <td class="py-4 px-6 font-bold uppercase text-xs">{{ $p->status }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-slate-400 text-sm">Tidak ada data pada rentang filter ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection