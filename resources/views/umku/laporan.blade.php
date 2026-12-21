@extends('layouts.umku')

@section('title', 'Laporan Rekapitulasi - UMKU')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">
    
    <!-- Header Halaman Laporan -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <span class="inline-flex px-3 py-1 bg-emerald-50 text-[#0b4d3c] text-xs font-bold rounded-lg uppercase tracking-wider mb-2">
                Pusat Rekapitulasi Data
            </span>
            <h1 class="text-2xl font-extrabold text-slate-900">Laporan & Rekapitulasi Layanan</h1>
            <p class="text-sm text-slate-500 mt-1">Filter data permohonan layanan hukum dan unduh rekapitulasi resmi.</p>
        </div>

        <!-- Tombol Ekspor Berkas -->
        <div class="flex items-center gap-3">
            <a href="{{ route('umku.laporan', array_merge(request()->all(), ['export' => 'excel'])) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Unduh Excel
            </a>
            <a href="{{ route('umku.laporan', array_merge(request()->all(), ['export' => 'word'])) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Unduh Word
            </a>
        </div>
    </div>

    <!-- Form Filter Laporan -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] space-y-6">
        <h3 class="font-extrabold text-slate-900 text-base">Filter Data Laporan</h3>
        
        <form method="GET" action="{{ route('umku.laporan') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="w-full rounded-xl border-slate-200 text-xs p-3 focus:border-emerald-500 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Sampai Tanggal</label>
                <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}" class="w-full rounded-xl border-slate-200 text-xs p-3 focus:border-emerald-500 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Status Pengajuan</label>
                <select name="status" class="w-full rounded-xl border-slate-200 text-xs p-3 focus:border-emerald-500 focus:ring-emerald-500">
                    <option value="">Semua Status</option>
                    <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="perbaikan" {{ request('status') == 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-3 bg-[#0b4d3c] hover:bg-[#07362a] text-white rounded-xl text-xs font-bold transition-all shadow-sm">
                    Terapkan
                </button>
                <a href="{{ route('umku.laporan') }}" class="py-3 px-4 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-bold transition-all text-center">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Statistik Ringkas Berdasarkan Filter -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex items-center justify-between">
            <div class="space-y-1">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Sesuai Filter</p>
                <h3 class="text-3xl font-black text-slate-900">{{ $total ?? 0 }}</h3>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-slate-50 border border-slate-100 text-slate-600 flex items-center justify-center font-bold">
                ALL
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex items-center justify-between">
            <div class="space-y-1">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Selesai / Dibalas</p>
                <h3 class="text-3xl font-black text-emerald-600">{{ $selesai ?? 0 }}</h3>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center font-bold">
                OK
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex items-center justify-between">
            <div class="space-y-1">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Ditolak</p>
                <h3 class="text-3xl font-black text-red-600">{{ $ditolak ?? 0 }}</h3>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-red-50 border border-red-100 text-red-600 flex items-center justify-center font-bold">
                ERR
            </div>
        </div>
    </div>

    <!-- Tabel Pratinjau Data Laporan -->
    <div class="bg-white rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] overflow-hidden">
        <div class="p-6 md:px-8 md:py-6 border-b border-slate-100 bg-slate-50/30">
            <h3 class="font-extrabold text-slate-900 text-sm">Pratinjau Data Laporan Aktif</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-5 px-8">No. Pengajuan</th>
                        <th class="py-5 px-8">Nama Pemohon</th>
                        <th class="py-5 px-8">Asal Instansi</th>
                        <th class="py-5 px-8">Layanan & Tanggal</th>
                        <th class="py-5 px-8">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-sm font-medium">
                    @forelse($pengajuans as $item)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-5 px-8 text-slate-800 font-bold">#{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="py-5 px-8 text-slate-600">{{ $item->nama ?? $item->user->name ?? 'Anonim' }}</td>
                        <td class="py-5 px-8 text-slate-600">{{ $item->asal_instansi ?? '-' }}</td>
                        <td class="py-5 px-8">
                            <span class="block text-slate-700 font-bold capitalize">{{ str_replace('-', ' ', $item->jenis_layanan) }}</span>
                            <span class="block text-slate-400 text-xs mt-0.5">{{ $item->created_at->format('d M Y') }}</span>
                        </td>
                        <td class="py-5 px-8">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold border 
                                {{ $item->status == 'selesai' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($item->status == 'diproses' ? 'bg-blue-50 text-blue-600 border-blue-100' : ($item->status == 'ditolak' || $item->status == 'perbaikan' ? 'bg-red-50 text-red-600 border-red-100' : 'bg-amber-50 text-amber-600 border-amber-100')) }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-slate-400 text-sm">
                            Tidak ada data laporan yang sesuai dengan filter yang dipilih.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection