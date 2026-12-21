@extends('layouts.panitera')

@section('title', 'Daftar Permohonan SKTPD - Kepaniteraan')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
        <h1 class="text-xl font-extrabold text-slate-900">Daftar Seluruh Permohonan SKTPD</h1>
        <p class="text-sm text-slate-500 mt-1">Rekapitulasi permohonan Surat Keterangan Tidak Pernah Dipidana oleh Prajurit TNI.</p>
    </div>

    <!-- Form Filter & Pencarian -->
    <form method="GET" action="{{ url()->current() }}" class="bg-white rounded-3xl p-6 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex flex-col md:flex-row gap-4 items-end">
        <div class="flex-1 w-full space-y-2">
            <label class="block text-xs font-bold text-slate-700 uppercase">Cari Nama / NRP / Kesatuan / No. Reg</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik nama prajurit, NRP, kesatuan, atau kode..." class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c]">
        </div>

        <div class="w-full md:w-52 space-y-2">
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

        <div class="flex gap-2 w-full md:w-auto">
            <button type="submit" class="px-6 py-3 bg-[#0b4d3c] text-white text-sm font-bold rounded-xl hover:bg-[#07362a] transition-all shadow-sm flex-1 md:flex-none">
                Filter
            </button>
            @if(request()->hasAny(['search', 'status']))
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
                        <th class="py-5 px-6">No. Registrasi</th>
                        <th class="py-5 px-6">Pangkat / Nama</th>
                        <th class="py-5 px-6">NRP & Kesatuan</th>
                        <th class="py-5 px-6">Keperluan</th>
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
                        <td class="py-5 px-6 text-slate-600 max-w-xs">{{ \Illuminate\Support\Str::limit($item->keperluan, 45) }}</td>
                        <td class="py-5 px-6">
                            <span class="inline-flex px-3 py-1 rounded-full text-[11px] font-bold uppercase border
                                {{ $item->status == 'selesai' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($item->status == 'diproses' ? 'bg-blue-50 text-blue-600 border-blue-100' : ($item->status == 'ditolak' || $item->status == 'perbaikan' ? 'bg-red-50 text-red-600 border-red-100' : 'bg-amber-50 text-amber-600 border-amber-100')) }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td class="py-5 px-6 text-right">
                            <a href="{{ route('panitera.detail', $item->id) }}" class="px-4 py-2 bg-[#0b4d3c] hover:bg-[#07362a] text-white text-xs font-bold rounded-xl transition-all shadow-sm">
                                Detail / Periksa
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-400 text-sm">
                            Tidak ada permohonan SKTPD yang ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection