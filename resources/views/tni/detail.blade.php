@extends('layouts.tni')

@section('title', 'Detail Permohonan SKTPD - ELADILMIL')

@section('content')
<div class="max-w-5xl mx-auto space-y-8">

    <div>
        <a href="{{ route('tni.riwayat') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-slate-800 transition-colors">
            &larr; Kembali ke Riwayat SKTPD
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
    @if ($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-2xl text-sm space-y-1">
            <p class="font-bold">Periksa kembali berkas yang Anda unggah:</p>
            <ul class="list-disc list-inside text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Kotak Hasil SKTPD Jika Sudah Selesai -->
    @if($pengajuan->status === 'selesai' && $pengajuan->surat_balasan)
        <div class="bg-emerald-50 border border-emerald-200 rounded-3xl p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <span class="px-2.5 py-1 bg-emerald-600 text-white text-[10px] font-bold rounded-md uppercase">SKTPD Diterbitkan</span>
                <h3 class="text-lg font-extrabold text-emerald-950 mt-2">Surat Keterangan Tidak Pernah Dipidana Telah Terbit</h3>
                <p class="text-xs text-emerald-800 mt-1">Dokumen resmi telah ditandatangani dan diunggah oleh Bagian Kepaniteraan.</p>
            </div>
            <div class="flex gap-2 shrink-0">
                <a href="{{ asset('storage/' . $pengajuan->surat_balasan) }}" target="_blank" class="px-4 py-2.5 bg-white border border-emerald-300 text-emerald-800 text-xs font-bold rounded-xl hover:bg-emerald-100 transition-all">
                    Lihat PDF
                </a>
                <a href="{{ asset('storage/' . $pengajuan->surat_balasan) }}" download class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition-all shadow-sm">
                    Unduh SKTPD Resmi
                </a>
            </div>
        </div>
    @endif

    <!-- Catatan dari Kepaniteraan -->
    @if($pengajuan->catatan)
        <div class="p-5 rounded-2xl border {{ $pengajuan->status === 'ditolak' ? 'bg-red-50 border-red-200 text-red-800' : 'bg-amber-50 border-amber-200 text-amber-900' }}">
            <p class="text-xs font-extrabold uppercase tracking-wider mb-1">Catatan Petugas Kepaniteraan:</p>
            <p class="text-sm font-medium">{{ $pengajuan->catatan }}</p>
        </div>
    @endif

    <!-- Detail Identitas Prajurit -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] space-y-6">
        <div class="flex justify-between items-start border-b border-slate-100 pb-6">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <span class="inline-flex px-3 py-1 bg-emerald-50 text-[#0b4d3c] text-xs font-bold rounded-lg uppercase tracking-wider">
                        {{ $pengajuan->kode_pengajuan ?? '#' . str_pad($pengajuan->id, 4, '0', STR_PAD_LEFT) }}
                    </span>
                    @if($pengajuan->file_kta && $pengajuan->file_ktp)
                        <span class="inline-flex px-2.5 py-1 bg-blue-50 text-blue-700 border border-blue-200 text-xs font-bold rounded-lg uppercase tracking-wider">
                            Identitas: KTA &amp; KTP
                        </span>
                    @elseif($pengajuan->file_kta)
                        <span class="inline-flex px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold rounded-lg uppercase tracking-wider">
                            TNI Aktif (KTA)
                        </span>
                    @elseif($pengajuan->file_ktp)
                        <span class="inline-flex px-2.5 py-1 bg-amber-100 text-amber-900 border border-amber-300 text-xs font-bold rounded-lg uppercase tracking-wider">
                            TNI Purnawirawan (KTP)
                        </span>
                    @endif
                </div>
                <h2 class="text-2xl font-extrabold text-slate-900">Permohonan SKTPD (TNI Aktif / Purnawirawan)</h2>
                <p class="text-sm text-slate-500 mt-1">Diajukan pada {{ $pengajuan->created_at->format('d M Y, H:i') }} WIB</p>
            </div>
            <span class="inline-flex px-3.5 py-1.5 rounded-full text-xs font-bold uppercase
                {{ $pengajuan->status == 'selesai' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($pengajuan->status == 'diproses' ? 'bg-blue-50 text-blue-600 border border-blue-100' : ($pengajuan->status == 'ditolak' || $pengajuan->status == 'perbaikan' ? 'bg-red-50 text-red-600 border border-red-100' : 'bg-amber-50 text-amber-600 border border-amber-100')) }}">
                {{ ucfirst($pengajuan->status) }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase">Nama Lengkap</p>
                <p class="text-sm font-extrabold text-slate-800 mt-0.5">{{ $pengajuan->nama }}</p>
            </div>
            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase">NRP</p>
                <p class="text-sm font-extrabold text-slate-800 mt-0.5">{{ $pengajuan->nrp ?? '-' }}</p>
            </div>
            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase">Pangkat / Korps</p>
                <p class="text-sm font-extrabold text-slate-800 mt-0.5">{{ $pengajuan->pangkat_korps ?? '-' }}</p>
            </div>
            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase">Jabatan</p>
                <p class="text-sm font-extrabold text-slate-800 mt-0.5">{{ $pengajuan->jabatan ?? '-' }}</p>
            </div>
            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase">Kesatuan / Satker</p>
                <p class="text-sm font-extrabold text-slate-800 mt-0.5">{{ $pengajuan->kesatuan ?? '-' }}</p>
            </div>
            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase">No. Telepon / WhatsApp</p>
                <p class="text-sm font-extrabold text-slate-800 mt-0.5">{{ $pengajuan->nomor_telepon ?? '-' }}</p>
            </div>
            <div class="md:col-span-2 bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase">Keperluan SKTPD</p>
                <p class="text-sm font-extrabold text-slate-800 mt-0.5">{{ $pengajuan->keperluan ?? '-' }}</p>
            </div>
        </div>

        <!-- Daftar Dokumen yang Diunggah -->
        <div class="space-y-3 pt-2">
            <h3 class="font-extrabold text-slate-900 text-sm">Dokumen Persyaratan Terlampir:</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @php
                    $berkasList = [
                        [
                            'label' => 'Surat Permohonan / Surat Pengantar Resmi',
                            'file'  => $pengajuan->file_surat,
                            'empty' => 'Tidak dilampirkan',
                        ],
                        [
                            'label' => 'KTA (TNI Aktif)',
                            'file'  => $pengajuan->file_kta,
                            'empty' => $pengajuan->file_ktp ? 'Tidak wajib (melampirkan KTP)' : 'Tidak dilampirkan',
                        ],
                        [
                            'label' => 'KTP (TNI Purnawirawan)',
                            'file'  => $pengajuan->file_ktp,
                            'empty' => $pengajuan->file_kta ? 'Tidak wajib (melampirkan KTA)' : 'Tidak dilampirkan',
                        ],
                        [
                            'label' => 'Pas Foto',
                            'file'  => $pengajuan->file_foto,
                            'empty' => 'Tidak dilampirkan',
                        ],
                    ];
                @endphp

                @foreach($berkasList as $berkas)
                    <div class="p-4 bg-slate-50 border border-slate-200/60 rounded-2xl flex flex-col justify-between">
                        <p class="text-xs font-bold text-slate-800 mb-3">{{ $berkas['label'] }}</p>
                        @if($berkas['file'])
                            <a href="{{ asset('storage/' . $berkas['file']) }}" target="_blank" class="py-2 bg-[#0b4d3c] hover:bg-[#07362a] text-white text-center rounded-xl text-xs font-bold transition-all">
                                Lihat Berkas
                            </a>
                        @else
                            <span class="text-xs text-slate-400 italic">{{ $berkas['empty'] }}</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Form Unggah Perbaikan Jika Diminta Panitera -->
        @if($pengajuan->status === 'perbaikan')
            <div class="pt-6 border-t border-slate-100">
                <div class="bg-amber-50/70 border border-amber-200 rounded-2xl p-6 space-y-4">
                    <div>
                        <h3 class="text-sm font-extrabold text-amber-900 uppercase">Unggah Ulang Berkas Perbaikan</h3>
                        <p class="text-xs text-amber-800 mt-1">Pilih hanya dokumen yang diminta untuk diperbaiki sesuai catatan petugas di atas (TNI Aktif cukup KTA, TNI Purnawirawan cukup KTP).</p>
                    </div>

                    <form action="{{ route('tni.perbarui-berkas', $pengajuan->id) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Surat Permohonan / Surat Pengantar Resmi (PDF, maks. 2 MB)</label>
                            <input type="file" name="file_surat" accept=".pdf" class="w-full text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Pas Foto (JPG/PNG, maks. 2 MB)</label>
                            <input type="file" name="file_foto" accept=".jpg,.jpeg,.png" class="w-full text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">KTA (TNI Aktif) (PDF/JPG/PNG, maks. 2 MB)</label>
                            <input type="file" name="file_kta" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">KTP (TNI Purnawirawan) (PDF/JPG/PNG, maks. 2 MB)</label>
                            <input type="file" name="file_ktp" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs">
                        </div>
                        <div class="md:col-span-2 flex justify-end pt-2">
                            <button type="submit" class="px-6 py-2.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-xl transition-all">
                                Kirim Berkas Perbaikan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <!-- Tombol Batalkan Jika Masih Menunggu -->
        @if($pengajuan->status === 'menunggu')
            <div class="pt-4 border-t border-slate-100 flex justify-end">
                <form action="{{ route('tni.destroy', $pengajuan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan permohonan SKTPD ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-5 py-2.5 bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 text-xs font-bold rounded-xl transition-all">
                        Batalkan Permohonan
                    </button>
                </form>
            </div>
        @endif
    </div>

</div>
@endsection