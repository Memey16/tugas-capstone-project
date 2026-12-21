@extends('layouts.umku')

@section('title', 'Daftar Seluruh Pengajuan - UMKU')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    
    <!-- Header -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
        <h1 class="text-xl font-extrabold text-slate-900">Daftar Seluruh Pengajuan Layanan</h1>
        <p class="text-sm text-slate-500 mt-1">Rekapitulasi seluruh permohonan yang masuk ke Pengadilan Militer I-05 Palembang.</p>
    </div>

    <!-- Form Filter & Pencarian -->
    <form method="GET" action="{{ url()->current() }}" class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex flex-col md:flex-row gap-4 items-end">
        
        <!-- Kolom Pencarian -->
        <div class="flex-1 w-full space-y-2">
            <label class="block text-xs font-bold text-slate-700 uppercase">Cari Pemohon / No. Reg</label>
            <div class="relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik nama atau ID pengajuan..." class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c]">
                <svg class="w-5 h-5 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </div>

        <!-- Filter Status -->
        <div class="w-full md:w-48 space-y-2">
            <label class="block text-xs font-bold text-slate-700 uppercase">Status</label>
            <select name="status" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c]">
                <option value="">Semua Status</option>
                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="perbaikan" {{ request('status') == 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>

        <!-- Filter Jenis Layanan -->
        <div class="w-full md:w-48 space-y-2">
            <label class="block text-xs font-bold text-slate-700 uppercase">Jenis Layanan</label>
            <select name="jenis_layanan" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c]">
                <option value="">Semua Layanan</option>
                <option value="magang" {{ request('jenis_layanan') == 'magang' ? 'selected' : '' }}>Magang / PKL</option>
                <option value="penelitian" {{ request('jenis_layanan') == 'penelitian' ? 'selected' : '' }}>Penelitian</option>
            </select>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex gap-2 w-full md:w-auto">
            <button type="submit" class="px-6 py-3 bg-[#0b4d3c] text-white text-sm font-bold rounded-xl hover:bg-[#07362a] transition-all shadow-sm flex-1 md:flex-none">
                Filter
            </button>
            @if(request()->hasAny(['search', 'status', 'jenis_layanan']))
                <a href="{{ url()->current() }}" class="px-6 py-3 bg-slate-100 text-slate-600 text-sm font-bold rounded-xl hover:bg-slate-200 transition-all text-center flex-1 md:flex-none">
                    Reset
                </a>
            @endif
        </div>
    </form>

    <!-- Tabel Data -->
    <div class="bg-white rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-5 px-8">No. Pengajuan</th>
                        <th class="py-5 px-8">Nama Pemohon</th>
                        <th class="py-5 px-8">Layanan & Instansi</th>
                        <th class="py-5 px-8">Status</th>
                        <th class="py-5 px-8 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-sm font-medium">
                    @forelse($pengajuans as $item)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-5 px-8 text-slate-800 font-bold">#{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="py-5 px-8 text-slate-600">{{ $item->nama ?? $item->user->name ?? 'Anonim' }}</td>
                        <td class="py-5 px-8">
                            <span class="block text-slate-700 font-bold capitalize">{{ str_replace('-', ' ', $item->jenis_layanan) }}</span>
                            <span class="block text-slate-400 text-xs mt-0.5">{{ $item->asal_instansi ?? '-' }}</span>
                        </td>
                        <td class="py-5 px-8">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold border 
                                {{ $item->status == 'selesai' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($item->status == 'diproses' ? 'bg-blue-50 text-blue-600 border-blue-100' : ($item->status == 'ditolak' || $item->status == 'perbaikan' ? 'bg-red-50 text-red-600 border-red-100' : 'bg-amber-50 text-amber-600 border-amber-100')) }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td class="py-5 px-8 text-right">
                            <a href="{{ route('umku.detail', $item->id) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-[#0b4d3c] text-white text-xs font-bold rounded-xl hover:bg-[#07362a] transition-all shadow-sm">
                                Detail / Periksa
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-slate-400 text-sm">
                            Tidak ada data pengajuan yang sesuai dengan filter.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection