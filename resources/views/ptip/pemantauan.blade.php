@extends('layouts.ptip')

@section('title', 'Pemantauan Pengajuan - Admin PTIP')

@section('content')
<div class="max-w-7xl mx-auto space-y-8">
    
    <!-- Banner Header -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex justify-between items-center">
        <div>
            <span class="inline-flex items-center gap-2 px-3 py-1 bg-emerald-50 border border-emerald-100 text-[#0b4d3c] text-xs font-bold rounded-lg uppercase tracking-wider mb-2">
                Monitoring Sistem Terpusat
            </span>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Pemantauan Berkas & Surat Balasan</h1>
            <p class="text-sm text-slate-500 font-medium mt-1">Mengawasi seluruh dokumen masuk dari pemohon serta memantau progres surat balasan dari Bagian Umum & Keuangan (UMKU).</p>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-sm font-bold">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tabel Monitoring Transparan -->
    <div class="bg-white rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] overflow-hidden">
        
        <!-- Header Tabel dengan Form Pencarian -->
        <div class="p-6 md:p-8 border-b border-slate-100 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
            <h3 class="font-extrabold text-slate-900 text-base">Rekapitulasi Dokumen & Status Layanan</h3>
            
            <form action="{{ url('/ptip/pemantauan') }}" method="GET" class="flex flex-wrap w-full lg:w-auto gap-2">
                <select name="status" class="px-3 py-2 rounded-xl border-slate-200 focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c] text-xs font-bold text-slate-600 bg-slate-50">
                    <option value="semua" {{ request('status') == 'semua' ? 'selected' : '' }}>Semua Status</option>
                    <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
                
                <div class="relative flex-grow">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / layanan..." class="w-full pl-9 pr-4 py-2 rounded-xl border-slate-200 focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c] text-xs font-medium bg-slate-50">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                
                <button type="submit" class="px-4 py-2 bg-[#0b4d3c] text-white rounded-xl text-xs font-bold hover:bg-[#07362a] transition-all">Cari</button>
                
                @if(request()->has('search') || request()->has('status'))
                    <a href="{{ url('/ptip/pemantauan') }}" class="px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-200 transition-all flex items-center">Reset</a>
                @endif
            </form>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-5 px-6">No. / Pemohon</th>
                        <th class="py-5 px-6">Jenis Layanan</th>
                        <th class="py-5 px-6">Berkas Pemohon</th>
                        <th class="py-5 px-6">Status Terkini</th>
                        <th class="py-5 px-6">Surat Balasan (UMKU)</th>
                        <th class="py-5 px-6 text-right">Tindakan Teknis</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-sm font-medium">
                    @forelse($pengajuans as $item)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <!-- ID & Nama Pemohon -->
                        <td class="py-5 px-6">
                            <span class="block text-slate-900 font-bold">#{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</span>
                            <span class="block text-slate-500 text-xs mt-0.5">{{ $item->user->name ?? 'Anonim' }}</span>
                        </td>

                        <!-- Jenis Layanan -->
                        <td class="py-5 px-6 text-slate-700 font-semibold">
                            {{ $item->jenis_layanan ?? 'Pengajuan' }}
                            <span class="block text-slate-400 text-xs font-normal">{{ $item->created_at->format('d M Y') }}</span>
                        </td>

                        <!-- Berkas yang Dimasukkan Pemohon -->
                        <td class="py-5 px-6">
                            <div class="flex flex-col gap-1.5">
                                @if($item->file_surat)
                                    <a href="{{ asset('storage/' . $item->file_surat) }}" target="_blank" class="text-[11px] font-bold text-[#0b4d3c] hover:underline">1. Surat Pengantar</a>
                                @endif
                                @if($item->file_ktp)
                                    <a href="{{ asset('storage/' . $item->file_ktp) }}" target="_blank" class="text-[11px] font-bold text-blue-600 hover:underline">2. Dokumen KTP</a>
                                @endif
                                @if($item->file_foto)
                                    <a href="{{ asset('storage/' . $item->file_foto) }}" target="_blank" class="text-[11px] font-bold text-amber-600 hover:underline">3. Pas Foto</a>
                                @endif
                                @if(!$item->file_surat && !$item->file_ktp && !$item->file_foto)
                                    <span class="text-xs text-slate-400 italic">Tidak ada berkas</span>
                                @endif
                            </div>
                        </td>

                        <!-- Status Pengajuan -->
                        <td class="py-5 px-6">
                            <span class="inline-flex px-3 py-1 rounded-full text-[11px] font-bold border
                                {{ $item->status == 'disetujui' || $item->status == 'selesai' ? 'bg-blue-50 text-blue-600 border-blue-100' : ($item->status == 'ditolak' ? 'bg-red-50 text-red-600 border-red-100' : 'bg-amber-50 text-amber-600 border-amber-100') }}">
                                {{ ucfirst($item->status ?? 'menunggu') }}
                            </span>
                        </td>

                        <!-- Surat Balasan dari UMKU -->
                        <td class="py-5 px-6">
                            @if(!empty($item->surat_balasan))
                                <a href="{{ asset('storage/' . $item->surat_balasan) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-xl text-xs font-bold transition-all border border-emerald-200">
                                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    Unduh Surat
                                </a>
                            @else
                                <span class="text-xs text-slate-400 italic">Belum diunggah UMKU</span>
                            @endif
                        </td>

                        <!-- Tindakan Teknis (Hapus Data) -->
                        <td class="py-5 px-6 text-right">
                            <form action="{{ route('ptip.hapus-pengajuan', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data pengajuan ini dari sistem?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 bg-red-50 hover:bg-red-600 hover:text-white text-red-600 border border-red-100 rounded-xl text-xs font-bold transition-all shadow-sm">
                                    Hapus Data
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-400 font-semibold">Belum ada data pengajuan yang sesuai.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection