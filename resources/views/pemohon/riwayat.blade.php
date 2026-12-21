@extends('layouts.pemohon')

@section('title', 'Riwayat Pengajuan - ELADILMIL')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">
    
    <!-- Header Konsisten -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] relative overflow-hidden">
        <div class="absolute top-0 right-0 w-48 h-48 bg-slate-50 rounded-bl-full pointer-events-none"></div>
        <div class="relative z-10 space-y-1">
            <span class="inline-flex px-3 py-1 bg-emerald-50 text-[#0b4d3c] text-xs font-bold rounded-lg uppercase tracking-wider mb-2">
                Tracking Permohonan
            </span>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                Riwayat Pengajuan Layanan
            </h1>
            <p class="text-sm text-slate-500 font-medium max-w-xl leading-relaxed">
                Pantau status progres seluruh permohonan layanan hukum yang telah Anda ajukan di Pengadilan Militer I-05 Palembang.
            </p>
        </div>
    </div>

    <!-- Tabel / Daftar Riwayat -->
    <div class="bg-white rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] overflow-hidden">
        <div class="p-6 md:px-8 md:py-6 border-b border-slate-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-slate-50/30">
            <div>
                <h3 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider">Daftar Pengajuan Masuk</h3>
                <p class="text-xs text-slate-500 mt-0.5">Kelola dan periksa status revisi atau surat balasan di sini.</p>
            </div>
            <a href="{{ route('pemohon.pilih-layanan') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#0b4d3c] hover:bg-[#07362a] text-white text-xs font-bold rounded-xl transition-all shadow-sm">
                Buat Pengajuan Baru
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-5 px-8">Jenis Layanan</th>
                        <th class="py-5 px-8">Instansi / Tujuan</th>
                        <th class="py-5 px-8">Tanggal Kegiatan</th>
                        <th class="py-5 px-8">Status</th>
                        <th class="py-5 px-8 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-sm font-medium">
                    @forelse($pengajuans ?? [] as $item)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-5 px-8 text-slate-800 font-bold capitalize">
                            {{ str_replace('-', ' ', $item->jenis_layanan) }}
                        </td>
                        <td class="py-5 px-8">
                            <span class="block text-slate-800 font-bold">{{ $item->asal_instansi }}</span>
                            <span class="block text-slate-400 text-xs mt-0.5">{{ $item->program_studi ?? '-' }}</span>
                        </td>
                        <td class="py-5 px-8 text-slate-600">
                            {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y') }}
                        </td>
                        <td class="py-5 px-8">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold border 
                                {{ $item->status == 'selesai' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($item->status == 'diproses' ? 'bg-blue-50 text-blue-600 border-blue-100' : ($item->status == 'ditolak' || $item->status == 'perbaikan' ? 'bg-red-50 text-red-600 border-red-100' : 'bg-amber-50 text-amber-600 border-amber-100')) }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td class="py-5 px-8 text-right">
                            <a href="{{ route('pemohon.detail', $item->id) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-[#0b4d3c] hover:bg-[#07362a] text-white text-xs font-bold rounded-xl transition-all shadow-sm">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center text-slate-400 text-sm">
                            Belum ada riwayat pengajuan layanan yang dikirim.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection