@extends('layouts.tni')

@section('title', 'Dashboard Prajurit TNI - ELADILMIL')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">

    <!-- Banner Sambutan -->
    <div class="bg-gradient-to-r from-[#0b4d3c] to-[#116b54] rounded-3xl p-8 text-white shadow-lg flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="space-y-2">
            <span class="inline-flex px-3 py-1 bg-white/15 text-amber-300 text-xs font-bold rounded-lg uppercase tracking-wider">
                Layanan Kepaniteraan Militer
            </span>
            <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight">
                Selamat Datang, {{ Auth::user()->pangkat_korps ? Auth::user()->pangkat_korps . ' ' : '' }}{{ Auth::user()->name }}
            </h2>
            <p class="text-sm text-emerald-100 max-w-2xl">
                Ajukan permohonan penerbitan <b>Surat Keterangan Tidak Pernah Dipidana (SKTPD)</b> secara daring dan pantau proses verifikasi oleh Bagian Kepaniteraan Pengadilan Militer I-05 Palembang.
            </p>
        </div>
        <a href="{{ route('tni.form') }}" class="px-6 py-3.5 bg-amber-400 hover:bg-amber-300 text-slate-900 font-extrabold text-sm rounded-2xl shadow-md transition-all shrink-0">
            + Ajukan SKTPD Baru
        </a>
    </div>

    <!-- Statistik Ringkas -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white p-6 rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Permohonan</p>
            <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $totalPengajuan }}</p>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
            <p class="text-xs font-bold text-amber-600 uppercase tracking-wider">Menunggu Verifikasi</p>
            <p class="text-3xl font-extrabold text-amber-600 mt-2">{{ $menunggu }}</p>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
            <p class="text-xs font-bold text-blue-600 uppercase tracking-wider">Diproses / Perbaikan</p>
            <p class="text-3xl font-extrabold text-blue-600 mt-2">{{ $diproses }}</p>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
            <p class="text-xs font-bold text-emerald-600 uppercase tracking-wider">SKTPD Terbit</p>
            <p class="text-3xl font-extrabold text-emerald-600 mt-2">{{ $selesai }}</p>
        </div>
    </div>

    <!-- Tabel Pengajuan Terbaru -->
    <div class="bg-white rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <h3 class="font-extrabold text-slate-900 text-base">Permohonan SKTPD Terakhir</h3>
            <a href="{{ route('tni.riwayat') }}" class="text-xs font-bold text-[#0b4d3c] hover:underline">Lihat Semua &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/60 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-4 px-6">Kode Registrasi</th>
                        <th class="py-4 px-6">Keperluan</th>
                        <th class="py-4 px-6">Tanggal Pengajuan</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-sm font-medium">
                    @forelse($pengajuanTerbaru as $item)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-4 px-6 font-bold text-slate-800">{{ $item->kode_pengajuan ?? '#' . str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="py-4 px-6 text-slate-600">{{ \Illuminate\Support\Str::limit($item->keperluan, 55) }}</td>
                        <td class="py-4 px-6 text-slate-500">{{ $item->created_at->format('d M Y') }}</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex px-3 py-1 rounded-full text-[11px] font-bold uppercase border
                                {{ $item->status == 'selesai' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($item->status == 'diproses' ? 'bg-blue-50 text-blue-600 border-blue-100' : ($item->status == 'ditolak' || $item->status == 'perbaikan' ? 'bg-red-50 text-red-600 border-red-100' : 'bg-amber-50 text-amber-600 border-amber-100')) }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <a href="{{ route('tni.detail', $item->id) }}" class="px-4 py-2 bg-[#0b4d3c] text-white text-xs font-bold rounded-xl hover:bg-[#07362a] transition-all">
                                Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-10 text-center text-slate-400 text-sm">
                            Belum ada permohonan SKTPD yang diajukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection