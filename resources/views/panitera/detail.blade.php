@extends('layouts.panitera')

@section('title', 'Pemeriksaan SKTPD - Kepaniteraan')

@section('content')
<div class="max-w-5xl mx-auto space-y-8">

    <div>
        <a href="{{ route('panitera.dashboard') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-slate-800 transition-colors">
            &larr; Kembali ke Dashboard Kepaniteraan
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-sm font-bold">
            {{ session('success') }}
        </div>
    @endif

    <!-- Informasi Pemohon Prajurit TNI -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] space-y-6">
        <div class="flex justify-between items-start border-b border-slate-100 pb-6">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <span class="inline-flex px-3 py-1 bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold rounded-lg uppercase tracking-wider">
                        Permohonan SKTPD • {{ $pengajuan->kode_pengajuan ?? '#' . str_pad($pengajuan->id, 4, '0', STR_PAD_LEFT) }}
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
                <h2 class="text-2xl font-extrabold text-slate-900">{{ $pengajuan->pangkat_korps }} {{ $pengajuan->nama }}</h2>
                <p class="text-sm text-slate-500 mt-1">Diajukan pada {{ $pengajuan->created_at->format('d M Y, H:i') }} WIB</p>
            </div>
            <span class="inline-flex px-3.5 py-1.5 rounded-full text-xs font-bold uppercase
                {{ $pengajuan->status == 'selesai' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($pengajuan->status == 'diproses' ? 'bg-blue-50 text-blue-600 border border-blue-100' : ($pengajuan->status == 'ditolak' || $pengajuan->status == 'perbaikan' ? 'bg-red-50 text-red-600 border border-red-100' : 'bg-amber-50 text-amber-600 border border-amber-100')) }}">
                {{ ucfirst($pengajuan->status) }}
            </span>
        </div>

        <!-- Grid Data Militer -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wide">Nama Lengkap</p>
                <p class="text-sm font-extrabold text-slate-800 mt-0.5">{{ $pengajuan->nama }}</p>
            </div>
            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wide">NRP</p>
                <p class="text-sm font-extrabold text-slate-800 mt-0.5">{{ $pengajuan->nrp ?? '-' }}</p>
            </div>
            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wide">Pangkat / Korps</p>
                <p class="text-sm font-extrabold text-slate-800 mt-0.5">{{ $pengajuan->pangkat_korps ?? '-' }}</p>
            </div>
            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wide">Jabatan</p>
                <p class="text-sm font-extrabold text-slate-800 mt-0.5">{{ $pengajuan->jabatan ?? '-' }}</p>
            </div>
            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wide">Kesatuan / Satuan Kerja</p>
                <p class="text-sm font-extrabold text-slate-800 mt-0.5">{{ $pengajuan->kesatuan ?? '-' }}</p>
            </div>
            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wide">No. Telepon / WhatsApp</p>
                <p class="text-sm font-extrabold text-slate-800 mt-0.5">{{ $pengajuan->nomor_telepon ?? '-' }}</p>
            </div>
            <div class="md:col-span-2 bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wide">Keperluan Penerbitan SKTPD</p>
                <p class="text-sm font-extrabold text-slate-800 mt-0.5">{{ $pengajuan->keperluan ?? '-' }}</p>
            </div>
        </div>

        <!-- Berkas Persyaratan SKTPD -->
        <div class="space-y-4 pt-2">
            <h3 class="font-extrabold text-slate-900 text-sm">Dokumen Persyaratan Pemohon TNI / Purnawirawan:</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @php
                    $berkasList = [
                        [
                            'badge' => 'PDF',
                            'color' => 'bg-red-50 text-red-600',
                            'label' => 'Surat Permohonan / Surat Pengantar Resmi',
                            'file'  => $pengajuan->file_surat,
                            'empty' => 'Tidak dilampirkan',
                        ],
                        [
                            'badge' => 'KTA',
                            'color' => 'bg-emerald-50 text-emerald-700',
                            'label' => 'KTA (TNI Aktif)',
                            'file'  => $pengajuan->file_kta,
                            'empty' => $pengajuan->file_ktp ? 'Tidak wajib (melampirkan KTP)' : 'Tidak dilampirkan',
                        ],
                        [
                            'badge' => 'KTP',
                            'color' => 'bg-blue-50 text-blue-700',
                            'label' => 'KTP (TNI Purnawirawan)',
                            'file'  => $pengajuan->file_ktp,
                            'empty' => $pengajuan->file_kta ? 'Tidak wajib (melampirkan KTA)' : 'Tidak dilampirkan',
                        ],
                        [
                            'badge' => 'IMG',
                            'color' => 'bg-amber-50 text-amber-600',
                            'label' => 'Pas Foto',
                            'file'  => $pengajuan->file_foto,
                            'empty' => 'Tidak dilampirkan',
                        ],
                    ];
                @endphp

                @foreach($berkasList as $berkas)
                    <div class="p-4 bg-slate-50 border border-slate-200/60 rounded-2xl flex flex-col justify-between">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-xl {{ $berkas['color'] }} flex items-center justify-center font-bold text-xs shrink-0">
                                {{ $berkas['badge'] }}
                            </div>
                            <p class="text-xs font-bold text-slate-800">{{ $berkas['label'] }}</p>
                        </div>
                        @if($berkas['file'])
                            <div class="flex gap-2">
                                <a href="{{ asset('storage/' . $berkas['file']) }}" target="_blank" class="flex-1 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 text-center rounded-xl text-xs font-bold transition-all">Lihat</a>
                                <a href="{{ asset('storage/' . $berkas['file']) }}" download class="flex-1 py-2 bg-[#0b4d3c] hover:bg-[#07362a] text-white text-center rounded-xl text-xs font-bold transition-all">Unduh</a>
                            </div>
                        @else
                            <p class="text-xs text-slate-400 italic">{{ $berkas['empty'] }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- PANEL VERIFIKASI & PENERBITAN SKTPD KEPANITERAAN -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] space-y-6">
        <h3 class="font-extrabold text-slate-900 text-base">Tindak Lanjut &amp; Verifikasi Kepaniteraan</h3>

        @if($pengajuan->status === 'menunggu')
            <div class="p-4 bg-amber-50 border border-amber-100 rounded-2xl mb-4">
                <p class="text-xs text-amber-800 font-medium">Status saat ini: <b>Menunggu Pemeriksaan</b>. Periksa kelengkapan berkas (Surat Pengantar, KTA untuk TNI Aktif atau KTP untuk TNI Purnawirawan, dan Pas Foto) di atas sebelum memproses penerbitan SKTPD.</p>
            </div>

            <div class="mb-4">
                <form action="{{ route('panitera.proses', $pengajuan->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm">
                        Berkas Valid &amp; Lengkap (Lanjut Proses Penerbitan SKTPD)
                    </button>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4 border-t border-slate-100">
                <form action="{{ route('panitera.minta-perbaikan', $pengajuan->id) }}" method="POST" class="space-y-3 bg-amber-50/50 p-4 rounded-2xl border border-amber-100">
                    @csrf
                    <h4 class="text-xs font-extrabold text-amber-800 uppercase">Minta Perbaikan Berkas</h4>
                    <textarea name="catatan" rows="2" class="w-full rounded-xl border-slate-200 text-xs p-2.5 focus:border-amber-500 focus:ring-amber-500" placeholder="Contoh: Scan KTA/KTP buram atau Surat Permohonan / Surat Pengantar Resmi belum bertanda tangan..." required></textarea>
                    <button type="submit" class="w-full py-2.5 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm">
                        Kirim Permintaan Perbaikan
                    </button>
                </form>

                <form action="{{ route('panitera.tolak', $pengajuan->id) }}" method="POST" class="space-y-3 bg-red-50/50 p-4 rounded-2xl border border-red-100">
                    @csrf
                    <h4 class="text-xs font-extrabold text-red-700 uppercase">Tolak Permohonan</h4>
                    <textarea name="catatan" rows="2" class="w-full rounded-xl border-slate-200 text-xs p-2.5 focus:border-red-500 focus:ring-red-500" placeholder="Alasan penolakan permohonan SKTPD..." required></textarea>
                    <button type="submit" class="w-full py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm">
                        Tolak Permohonan
                    </button>
                </form>
            </div>

        @elseif($pengajuan->status === 'diproses')
            <div class="p-4 bg-blue-50 border border-blue-100 rounded-2xl mb-4">
                <p class="text-xs text-blue-800 font-medium">Status saat ini: <b>Sedang Diproses Kepaniteraan</b>. Setelah pemeriksaan register perkara selesai dan SKTPD ditandatangani, unggah dokumen SKTPD (PDF) di bawah ini.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-3 bg-slate-50 p-5 rounded-2xl border border-slate-200">
                    <h4 class="text-xs font-extrabold text-[#0b4d3c] uppercase">Terbitkan &amp; Unggah SKTPD Resmi (PDF)</h4>
                    <form action="{{ route('panitera.upload-surat', $pengajuan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wide mb-1">File SKTPD Resmi (PDF, Maks. 4 MB)</label>
                            <input type="file" id="input_sktpd_panitera" name="surat_balasan" accept=".pdf"
                                onchange="previewSktpdPanitera(this)"
                                class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#0b4d3c] file:text-white hover:file:bg-[#07362a] cursor-pointer" required>
                        </div>

                        <!-- Box Pratinjau File SKTPD Sebelum Dikirim -->
                        <div id="preview_box_sktpd" class="hidden pt-2 border-t border-slate-200 space-y-2">
                            <div onclick="bukaModalPreviewSktpd()" class="cursor-pointer rounded-xl border border-emerald-200 bg-emerald-50/80 hover:bg-emerald-100/80 p-3 flex items-center gap-3 transition">
                                <div class="w-9 h-9 rounded-lg bg-red-100 text-red-600 flex items-center justify-center font-extrabold text-[11px] shrink-0">PDF</div>
                                <div class="text-[11px] text-slate-700 leading-snug">
                                    <span class="font-bold text-[#0b4d3c] block">Siap diperiksa sebelum diterbitkan</span>
                                    Klik untuk melihat isi halaman SKTPD
                                </div>
                            </div>

                            <div class="flex items-center justify-between gap-2 bg-white p-2.5 rounded-xl border border-slate-200">
                                <div class="min-w-0">
                                    <p id="preview_name_sktpd" class="text-[11px] font-bold text-slate-800 truncate"></p>
                                    <p id="preview_size_sktpd" class="text-[10px] text-slate-500"></p>
                                </div>
                                <div class="flex items-center gap-1 shrink-0">
                                    <button type="button" onclick="bukaModalPreviewSktpd()" class="px-2.5 py-1.5 bg-emerald-50 hover:bg-[#0b4d3c] text-[#0b4d3c] hover:text-white text-[11px] font-bold rounded-lg transition">
                                        Lihat Berkas
                                    </button>
                                    <button type="button" onclick="hapusSktpdPanitera()" title="Hapus file" class="p-1.5 text-slate-400 hover:text-red-600 rounded-lg hover:bg-red-50 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                </div>
                            </div>
                            <p id="preview_warn_sktpd" class="hidden text-[10px] font-bold text-red-600">Ukuran file melebihi batas maksimal 4 MB!</p>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wide mb-1">Nomor Surat / Catatan (Opsional)</label>
                            <textarea name="catatan" rows="2" class="w-full rounded-xl border-slate-200 text-xs p-2.5 focus:border-[#0b4d3c] focus:ring-[#0b4d3c] text-slate-700" placeholder="Contoh: SKTPD Nomor W1-Mil05/... telah diterbitkan..."></textarea>
                        </div>

                        <button type="submit" class="w-full py-2.5 bg-[#0b4d3c] hover:bg-[#07362a] text-white rounded-xl text-xs font-bold transition-all shadow-sm">
                            Terbitkan SKTPD ke Pemohon
                        </button>
                    </form>
                </div>

                <div class="space-y-3 bg-red-50/50 p-5 rounded-2xl border border-red-100">
                    <h4 class="text-xs font-extrabold text-red-700 uppercase">Tolak Permohonan (Hasil Register)</h4>
                    <form action="{{ route('panitera.tolak', $pengajuan->id) }}" method="POST" class="space-y-3">
                        @csrf
                        <textarea name="catatan" rows="2" class="w-full rounded-lg border-slate-200 text-xs p-2.5 focus:border-red-500 focus:ring-red-500" placeholder="Keterangan hasil pemeriksaan register perkara..." required></textarea>
                        <button type="submit" class="w-full py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm">
                            Tolak Permanen
                        </button>
                    </form>
                </div>
            </div>

        @else
            <div class="p-5 rounded-2xl border {{ $pengajuan->status === 'selesai' ? 'bg-emerald-50 border-emerald-200' : 'bg-red-50 border-red-200' }}">
                <h4 class="text-sm font-extrabold {{ $pengajuan->status === 'selesai' ? 'text-emerald-800' : 'text-red-800' }} mb-2">
                    Permohonan Berstatus: {{ ucfirst($pengajuan->status) }}
                </h4>

                @if($pengajuan->catatan)
                    <p class="text-xs font-bold text-slate-700 mb-1">Catatan Kepaniteraan:</p>
                    <div class="p-3 bg-white rounded-xl border border-slate-200 text-sm text-slate-600 mb-4">
                        {{ $pengajuan->catatan }}
                    </div>
                @endif

                @if($pengajuan->surat_balasan)
                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <a href="{{ asset('storage/' . $pengajuan->surat_balasan) }}" target="_blank" class="px-4 py-2 bg-white border border-slate-200 text-slate-700 rounded-xl text-xs font-bold hover:bg-slate-50 transition-all shadow-sm">
                            Lihat SKTPD
                        </a>
                        <a href="{{ asset('storage/' . $pengajuan->surat_balasan) }}" download class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm">
                            Unduh SKTPD
                        </a>
                        <form action="{{ route('panitera.hapus-surat', $pengajuan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus dokumen SKTPD ini untuk diganti?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-50 hover:bg-red-600 hover:text-white text-red-600 border border-red-200 rounded-xl text-xs font-bold transition-all shadow-sm">
                                Hapus / Ganti SKTPD
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        @endif
    </div>

</div>

<!-- MODAL PRATINJAU SKTPD SEBELUM TERBIT -->
<div id="modalPreviewSktpd" class="fixed inset-0 z-50 hidden bg-slate-900/75 backdrop-blur-xs flex items-center justify-center p-4" onclick="if(event.target === this) tutupModalPreviewSktpd()">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden border border-slate-200">
        <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between gap-4">
            <div class="min-w-0">
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#0b4d3c] block">Pratinjau Dokumen SKTPD Resmi</span>
                <h4 id="modalPreviewSktpdTitle" class="text-sm font-extrabold text-slate-900 truncate">Nama Berkas</h4>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a id="modalPreviewSktpdNewTab" href="#" target="_blank" class="px-3 py-1.5 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-bold rounded-xl transition">
                    Buka Tab Baru
                </a>
                <button type="button" onclick="tutupModalPreviewSktpd()" class="px-3.5 py-1.5 bg-[#0b4d3c] hover:bg-[#083a2d] text-white text-xs font-bold rounded-xl transition">
                    Tutup
                </button>
            </div>
        </div>
        <div id="modalPreviewSktpdContent" class="flex-1 bg-slate-100 overflow-auto flex items-center justify-center p-4 min-h-[65vh]">
        </div>
    </div>
</div>

<script>
    let sktpdPreviewData = null;

    function formatUkuranSktpd(bytes) {
        if (bytes < 1024 * 1024) {
            return (bytes / 1024).toFixed(1) + ' KB';
        }
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function previewSktpdPanitera(input) {
        const box = document.getElementById('preview_box_sktpd');
        const nameEl = document.getElementById('preview_name_sktpd');
        const sizeEl = document.getElementById('preview_size_sktpd');
        const warnEl = document.getElementById('preview_warn_sktpd');

        if (sktpdPreviewData && sktpdPreviewData.url) {
            URL.revokeObjectURL(sktpdPreviewData.url);
        }

        if (!input.files || !input.files[0]) {
            box.classList.add('hidden');
            sktpdPreviewData = null;
            return;
        }

        const file = input.files[0];
        const objectUrl = URL.createObjectURL(file);

        sktpdPreviewData = {
            url: objectUrl,
            name: file.name
        };

        nameEl.textContent = file.name;
        sizeEl.textContent = 'Dokumen PDF • ' + formatUkuranSktpd(file.size);

        if (file.size > 4 * 1024 * 1024) {
            warnEl.classList.remove('hidden');
        } else {
            warnEl.classList.add('hidden');
        }

        box.classList.remove('hidden');
    }

    function bukaModalPreviewSktpd() {
        if (!sktpdPreviewData) return;

        const modal = document.getElementById('modalPreviewSktpd');
        document.getElementById('modalPreviewSktpdTitle').textContent = sktpdPreviewData.name;
        document.getElementById('modalPreviewSktpdNewTab').href = sktpdPreviewData.url;
        document.getElementById('modalPreviewSktpdContent').innerHTML =
            `<iframe src="${sktpdPreviewData.url}" class="w-full h-[72vh] rounded-xl border border-slate-200 bg-white"></iframe>`;

        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function tutupModalPreviewSktpd() {
        const modal = document.getElementById('modalPreviewSktpd');
        modal.classList.add('hidden');
        document.getElementById('modalPreviewSktpdContent').innerHTML = '';
        document.body.classList.remove('overflow-hidden');
    }

    function hapusSktpdPanitera() {
        const input = document.getElementById('input_sktpd_panitera');
        const box = document.getElementById('preview_box_sktpd');
        if (sktpdPreviewData && sktpdPreviewData.url) {
            URL.revokeObjectURL(sktpdPreviewData.url);
        }
        sktpdPreviewData = null;
        input.value = '';
        box.classList.add('hidden');
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') tutupModalPreviewSktpd();
    });
</script>
@endsection