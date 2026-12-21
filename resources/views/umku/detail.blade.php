@extends('layouts.umku')

@section('title', 'Pemeriksaan Dokumen - UMKU')

@section('content')
<div class="max-w-5xl mx-auto space-y-8">
    
    <!-- Tombol Kembali -->
    <div>
        <a href="{{ route('umku.dashboard') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-slate-800 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Antrean Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-sm font-bold">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-2xl text-xs space-y-1">
            <p class="font-bold">Periksa kembali isian berikut:</p>
            @foreach($errors->all() as $error)
                <p>• {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Informasi Pemohon & Layanan -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] space-y-6">
        <div class="flex justify-between items-start border-b border-slate-100 pb-6">
            <div>
                <span class="inline-flex px-3 py-1 bg-emerald-50 text-[#0b4d3c] text-xs font-bold rounded-lg uppercase tracking-wider mb-2">
                    Detail Permohonan {{ $pengajuan->kode_pengajuan ? ' - ' . $pengajuan->kode_pengajuan : '#' . str_pad($pengajuan->id, 4, '0', STR_PAD_LEFT) }}
                </span>
                <h2 class="text-2xl font-extrabold text-slate-900 capitalize">{{ str_replace('-', ' ', $pengajuan->jenis_layanan ?? 'Layanan Hukum') }}</h2>
                <p class="text-sm text-slate-500 mt-1">Diajukan pada {{ $pengajuan->created_at->format('d M Y, H:i') }} WIB</p>
            </div>
            <div>
                <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold uppercase
                    {{ $pengajuan->status == 'selesai' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($pengajuan->status == 'diproses' ? 'bg-blue-50 text-blue-600 border border-blue-100' : ($pengajuan->status == 'ditolak' || $pengajuan->status == 'perbaikan' ? 'bg-red-50 text-red-600 border border-red-100' : 'bg-amber-50 text-amber-600 border border-amber-100')) }}">
                    {{ ucfirst($pengajuan->status ?? 'menunggu') }}
                </span>
            </div>
        </div>

        <!-- Grid Data Pemohon Lengkap -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="space-y-1 bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wide">Nama Lengkap Pemohon</p>
                <p class="text-sm font-extrabold text-slate-800">{{ $pengajuan->nama ?? $pengajuan->user->name }}</p>
            </div>
            <div class="space-y-1 bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wide">No. Telepon / WhatsApp</p>
                <p class="text-sm font-extrabold text-slate-800">{{ $pengajuan->nomor_telepon ?? '-' }}</p>
            </div>
            <div class="space-y-1 bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wide">Asal Instansi / Sekolah / Kampus</p>
                <p class="text-sm font-extrabold text-slate-800">{{ $pengajuan->asal_instansi ?? '-' }}</p>
            </div>
            <div class="space-y-1 bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wide">Program Studi / Jurusan / Bidang</p>
                <p class="text-sm font-extrabold text-slate-800">{{ $pengajuan->program_studi ?? '-' }}</p>
            </div>
            <div class="space-y-1 bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wide">
                    {{ $pengajuan->jenis_layanan === 'penelitian' ? 'Jenjang Penelitian' : 'Jumlah Peserta Magang' }}
                </p>
                <p class="text-sm font-extrabold text-slate-800">
                    @if($pengajuan->jenis_layanan === 'penelitian')
                        {{ ucfirst($pengajuan->jenjang_penelitian ?? '-') }}
                    @else
                        {{ $pengajuan->jumlah_peserta ?? 1 }} Orang
                    @endif
                </p>
            </div>
            <div class="space-y-1 bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wide">Waktu Pelaksanaan Saat Ini</p>
                <p class="text-sm font-extrabold text-slate-800">
                    {{ \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->translatedFormat('d M Y') }} 
                    @if($pengajuan->tanggal_selesai)
                        - {{ \Carbon\Carbon::parse($pengajuan->tanggal_selesai)->translatedFormat('d M Y') }}
                    @endif
                </p>
            </div>
        </div>

        <!-- Berkas Persyaratan -->
        <div class="space-y-4 pt-2">
            <h3 class="font-extrabold text-slate-900 text-sm">Dokumen Persyaratan Pemohon:</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                
                <!-- File Surat -->
                <div class="p-4 bg-slate-50 border border-slate-200/60 rounded-2xl flex flex-col justify-between">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-red-50 text-red-600 flex items-center justify-center font-bold text-xs">PDF</div>
                        <div>
                            <p class="text-sm font-bold text-slate-800">Surat Pengantar</p>
                        </div>
                    </div>
                    @if($pengajuan->file_surat)
                        <div class="flex gap-2">
                            <a href="{{ asset('storage/' . $pengajuan->file_surat) }}" target="_blank" class="flex-1 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 text-center rounded-xl text-xs font-bold transition-all">Lihat</a>
                            <a href="{{ asset('storage/' . $pengajuan->file_surat) }}" download class="flex-1 py-2 bg-[#0b4d3c] hover:bg-[#07362a] text-white text-center rounded-xl text-xs font-bold transition-all">Unduh</a>
                        </div>
                    @else
                        <p class="text-xs text-slate-400 italic">Tidak ada file</p>
                    @endif
                </div>

                <!-- File KTP -->
                <div class="p-4 bg-slate-50 border border-slate-200/60 rounded-2xl flex flex-col justify-between">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">DOC</div>
                        <div>
                            <p class="text-sm font-bold text-slate-800">Identitas KTP</p>
                        </div>
                    </div>
                    @if($pengajuan->file_ktp)
                        <div class="flex gap-2">
                            <a href="{{ asset('storage/' . $pengajuan->file_ktp) }}" target="_blank" class="flex-1 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 text-center rounded-xl text-xs font-bold transition-all">Lihat</a>
                            <a href="{{ asset('storage/' . $pengajuan->file_ktp) }}" download class="flex-1 py-2 bg-[#0b4d3c] hover:bg-[#07362a] text-white text-center rounded-xl text-xs font-bold transition-all">Unduh</a>
                        </div>
                    @else
                        <p class="text-xs text-slate-400 italic">Tidak ada file</p>
                    @endif
                </div>

                <!-- File Foto -->
                <div class="p-4 bg-slate-50 border border-slate-200/60 rounded-2xl flex flex-col justify-between">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-xs">IMG</div>
                        <div>
                            <p class="text-sm font-bold text-slate-800">Pas Foto</p>
                        </div>
                    </div>
                    @if($pengajuan->file_foto)
                        <div class="flex gap-2">
                            <a href="{{ asset('storage/' . $pengajuan->file_foto) }}" target="_blank" class="flex-1 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 text-center rounded-xl text-xs font-bold transition-all">Lihat</a>
                            <a href="{{ asset('storage/' . $pengajuan->file_foto) }}" download class="flex-1 py-2 bg-[#0b4d3c] hover:bg-[#07362a] text-white text-center rounded-xl text-xs font-bold transition-all">Unduh</a>
                        </div>
                    @else
                        <p class="text-xs text-slate-400 italic">Tidak ada file</p>
                    @endif
                </div>

            </div>
        </div>
    </div>

    <!-- PANEL PENYESUAIAN JADWAL UMKU -->
    @if(in_array($pengajuan->status, ['menunggu', 'diproses', 'perbaikan']))
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] space-y-6">
        <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
            <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <h2 class="text-base font-extrabold text-slate-900">Penyesuaian Jadwal Pelaksanaan</h2>
        </div>

        <form action="{{ route('umku.ubah-jadwal', $pengajuan->id) }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tanggal Mulai Baru</label>
                    <input type="date" name="tanggal_mulai" value="{{ $pengajuan->tanggal_mulai }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c] text-sm text-slate-700 transition-colors" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tanggal Selesai Baru</label>
                    <input type="date" name="tanggal_selesai" value="{{ $pengajuan->tanggal_selesai }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c] text-sm text-slate-700 transition-colors">
                    <p class="text-[11px] text-slate-400 mt-1.5">*Kosongkan jika kegiatan hanya berlangsung 1 hari</p>
                </div>
            </div>

            <!-- Form Catatan Tambahan -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Alasan Penyesuaian (Opsional)</label>
                <textarea name="catatan" rows="2" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c] text-sm text-slate-700 transition-colors" placeholder="Misal: Menyesuaikan jadwal kegiatan instansi..."></textarea>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 bg-[#0b4d3c] text-white text-xs font-bold rounded-xl hover:bg-[#083a2d] transition-all shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    <span>Simpan Perubahan Jadwal</span>
                </button>
            </div>
        </form>
    </div>
    @endif

    <!-- PANEL AKSI UMKU (Berubah Dinamis Sesuai Status) -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] space-y-6">
        <h3 class="font-extrabold text-slate-900 text-base">Tindak Lanjut & Verifikasi Berkas</h3>
        
        @if($pengajuan->status === 'menunggu')
            <!-- TAHAP 1: BERKAS BARU MASUK -->
            <div class="p-4 bg-amber-50 border border-amber-100 rounded-2xl mb-4">
                <p class="text-xs text-amber-800 font-medium">Status saat ini: <b>Menunggu Pemeriksaan</b>. Periksa dokumen di atas. Pilih untuk melanjutkan proses, meminta perbaikan berkas, atau menolak secara permanen.</p>
            </div>
            
            <!-- Tombol Lanjut Proses Internal -->
            <div class="mb-4">
                <form action="{{ route('umku.proses', $pengajuan->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm">
                        Berkas Valid (Lanjut Proses Internal)
                    </button>
                </form>
            </div>

            <!-- Grid Pilihan Perbaikan vs Tolak Permanen -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4 border-t border-slate-100">
                <!-- 1. Form Minta Perbaikan Berkas -->
                <form action="{{ route('umku.minta-perbaikan', $pengajuan->id) }}" method="POST" class="space-y-3 bg-amber-50/50 p-4 rounded-2xl border border-amber-100">
                    @csrf
                    <h4 class="text-xs font-extrabold text-amber-800 uppercase">Minta Perbaikan Berkas</h4>
                    <textarea name="catatan" rows="2" class="w-full rounded-xl border-slate-200 text-xs p-2.5 focus:border-amber-500 focus:ring-amber-500" placeholder="Contoh: Scan KTP kurang jelas, mohon unggah ulang..." required></textarea>
                    <button type="submit" class="w-full py-2.5 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm">
                        Kirim Peringatan Perbaikan
                    </button>
                </form>

                <!-- 2. Form Tolak Permanen -->
                <form action="{{ route('umku.tolak', $pengajuan->id) }}" method="POST" class="space-y-3 bg-red-50/50 p-4 rounded-2xl border border-red-100">
                    @csrf
                    <h4 class="text-xs font-extrabold text-red-700 uppercase">Tolak Pengajuan Permanen</h4>
                    <textarea name="catatan" rows="2" class="w-full rounded-xl border-slate-200 text-xs p-2.5 focus:border-red-500 focus:ring-red-500" placeholder="Alasan penolakan (misal: kuota magang penuh)..." required></textarea>
                    <button type="submit" class="w-full py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm">
                        Tolak Permanen
                    </button>
                </form>
            </div>

        @elseif($pengajuan->status === 'diproses')
            <!-- TAHAP 2: PROSES INTERNAL BERJALAN -->
            @php
                $pengaturanAktif = $pengaturanSurat ?? \App\Models\PengaturanSurat::aktif();

                $instansiUpper = strtoupper((string) $pengajuan->asal_instansi);
                $isSekolah = str_contains($instansiUpper, 'SMK') || str_contains($instansiUpper, 'SMA') || str_contains($instansiUpper, 'MADRASAH');
                $isKursus  = str_contains($instansiUpper, 'PALCOMTECH') || str_contains($instansiUpper, 'KURSUS') || str_contains($instansiUpper, 'LPK') || str_contains($instansiUpper, 'PELATIHAN');

                $defaultSebutan = $pengajuan->jenis_layanan === 'penelitian'
                    ? 'Peneliti / Mahasiswa/i'
                    : ($isSekolah ? 'Siswa/i' : ($isKursus ? 'Peserta Magang / Pelatihan' : 'Mahasiswa/i'));

                $defaultJenisId = $isSekolah ? 'NIS' : ($isKursus ? 'tanpa' : 'NIM');

                $prodiClean = trim((string) $pengajuan->program_studi);
                $defaultInstansiSurat = ($prodiClean !== '' && $prodiClean !== '-')
                    ? $prodiClean . ' ' . $pengajuan->asal_instansi
                    : $pengajuan->asal_instansi;
            @endphp

            <div class="p-4 bg-blue-50 border border-blue-100 rounded-2xl mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <p class="text-xs text-blue-800 font-medium">Status saat ini: <b>Sedang Diproses Internal</b>. Buat surat balasan resmi otomatis di bawah atau unggah file PDF manual.</p>
                <a href="{{ route('umku.pengaturan-surat') }}" class="text-xs font-extrabold text-[#0b4d3c] hover:underline shrink-0">
                    Ubah Kop / Nama Pengadilan / TTD / Cap &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Kolom 1 & 2: Generator Surat Balasan Resmi Otomatis -->
                <div class="lg:col-span-2 space-y-4 bg-emerald-50/50 p-5 rounded-2xl border border-emerald-200/80">
                    <div class="flex items-center justify-between gap-2">
                        <h4 class="text-xs font-extrabold text-[#0b4d3c] uppercase">Opsi 1: Buat Surat Balasan Resmi Otomatis</h4>
                        <span class="px-2.5 py-0.5 bg-[#0b4d3c] text-white text-[10px] font-bold rounded shrink-0">{{ $pengaturanAktif->nama_satker_surat }}</span>
                    </div>

                    <form id="formGenerateSuratUmku" action="{{ route('umku.generate-surat', $pengajuan->id) }}" method="POST" class="space-y-4">
                        @csrf

                        <!-- Kepala Surat -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wide mb-1">Nomor Surat Keluar *</label>
                                <input type="text" name="nomor_surat" required
                                    value="{{ old('nomor_surat', '   /' . $pengaturanAktif->kode_surat_satker . '/HM2.1.4/' . strtoupper(\Carbon\Carbon::now()->format('M')) . '/' . date('Y')) }}"
                                    class="w-full rounded-xl border-slate-200 text-xs p-2.5 font-semibold focus:border-[#0b4d3c] focus:ring-[#0b4d3c]">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wide mb-1">Tanggal Surat *</label>
                                <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat', date('Y-m-d')) }}" required
                                    class="w-full rounded-xl border-slate-200 text-xs p-2.5 focus:border-[#0b4d3c] focus:ring-[#0b4d3c]">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wide mb-1">Sifat & Lampiran</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="text" name="sifat_surat" value="{{ old('sifat_surat', 'Biasa.') }}" class="w-full rounded-xl border-slate-200 text-xs p-2.5">
                                    <input type="text" name="lampiran_surat" value="{{ old('lampiran_surat', '-') }}" class="w-full rounded-xl border-slate-200 text-xs p-2.5">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wide mb-1">Hal *</label>
                                <input type="text" name="hal_surat" required
                                    value="{{ old('hal_surat', $pengajuan->jenis_layanan === 'penelitian' ? 'Persetujuan Izin Penelitian.' : 'Persetujuan Izin Kerja Praktik.') }}"
                                    class="w-full rounded-xl border-slate-200 text-xs p-2.5 font-semibold focus:border-[#0b4d3c] focus:ring-[#0b4d3c]">
                            </div>
                        </div>

                        <!-- Tujuan & Nama Instansi di Isi Surat -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-2 border-t border-emerald-200/60">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wide mb-1">Tujuan Surat (Yth.) *</label>
                                <input type="text" name="tujuan_yth" required
                                    value="{{ old('tujuan_yth', 'Yth. Pimpinan ' . $pengajuan->asal_instansi) }}"
                                    placeholder="Contoh: Yth. Pimpinan PalComTech Palembang / Yth. Kepala SMK..."
                                    class="w-full rounded-xl border-slate-200 text-xs p-2.5 font-semibold focus:border-[#0b4d3c] focus:ring-[#0b4d3c]">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wide mb-1">Nama Instansi / Sekolah / Kampus di Isi Surat *</label>
                                <input type="text" name="instansi_surat" required
                                    value="{{ old('instansi_surat', $defaultInstansiSurat) }}"
                                    placeholder="Contoh: PalComTech Palembang / SMK Negeri 1 Palembang / UIN Raden Fatah"
                                    class="w-full rounded-xl border-slate-200 text-xs p-2.5 font-semibold focus:border-[#0b4d3c] focus:ring-[#0b4d3c]">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wide mb-1">Sebutan Peserta di Isi Surat *</label>
                                <select name="sebutan_peserta" class="w-full rounded-xl border-slate-200 text-xs p-2.5 font-semibold focus:border-[#0b4d3c] focus:ring-[#0b4d3c]">
                                    @php $selSebutan = old('sebutan_peserta', $defaultSebutan); @endphp
                                    <option value="Mahasiswa/i" {{ $selSebutan === 'Mahasiswa/i' ? 'selected' : '' }}>Mahasiswa/i (Kampus/Universitas)</option>
                                    <option value="Siswa/i" {{ $selSebutan === 'Siswa/i' ? 'selected' : '' }}>Siswa/i (SMK / SMA)</option>
                                    <option value="Peserta Magang / Pelatihan" {{ $selSebutan === 'Peserta Magang / Pelatihan' ? 'selected' : '' }}>Peserta Magang / Pelatihan (Kursus/LPK)</option>
                                    <option value="Peneliti / Mahasiswa/i" {{ $selSebutan === 'Peneliti / Mahasiswa/i' ? 'selected' : '' }}>Peneliti / Mahasiswa/i</option>
                                    <option value="Peneliti" {{ $selSebutan === 'Peneliti' ? 'selected' : '' }}>Peneliti</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wide mb-1">Nama Kegiatan di Isi Surat *</label>
                                <input type="text" name="jenis_kegiatan_surat" required
                                    value="{{ old('jenis_kegiatan_surat', $pengajuan->jenis_layanan === 'penelitian' ? 'Penelitian / Pengambilan Data' : 'Praktek Kerja Lapangan') }}"
                                    placeholder="Contoh: Praktek Kerja Lapangan / Magang / Penelitian"
                                    class="w-full rounded-xl border-slate-200 text-xs p-2.5 font-semibold focus:border-[#0b4d3c] focus:ring-[#0b4d3c]">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wide mb-1">Alamat Tujuan (di -) *</label>
                                <textarea name="alamat_tujuan" rows="2" required
                                    class="w-full rounded-xl border-slate-200 text-xs p-2.5 focus:border-[#0b4d3c] focus:ring-[#0b4d3c]">{{ old('alamat_tujuan', $pengaturanAktif->kota_surat) }}</textarea>
                            </div>
                        </div>

                        <!-- Poin 1: Dasar Surat Permohonan Masuk -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 pt-2 border-t border-emerald-200/60">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wide mb-1">No. Surat Permohonan Pemohon *</label>
                                <input type="text" name="nomor_surat_pemohon" value="{{ old('nomor_surat_pemohon') }}" required placeholder="Contoh: B-643/Un.09/..."
                                    class="w-full rounded-xl border-slate-200 text-xs p-2.5 focus:border-[#0b4d3c] focus:ring-[#0b4d3c]">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wide mb-1">Tgl Surat Permohonan *</label>
                                <input type="date" name="tanggal_surat_pemohon" value="{{ old('tanggal_surat_pemohon', $pengajuan->created_at->format('Y-m-d')) }}" required
                                    class="w-full rounded-xl border-slate-200 text-xs p-2.5 focus:border-[#0b4d3c] focus:ring-[#0b4d3c]">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wide mb-1">Tentang (Perihal Masuk) *</label>
                                <input type="text" name="perihal_surat_pemohon" required
                                    value="{{ old('perihal_surat_pemohon', $pengajuan->jenis_layanan === 'penelitian' ? 'Permohonan Izin Penelitian' : 'Permohonan Ijin Kerja Praktik') }}"
                                    class="w-full rounded-xl border-slate-200 text-xs p-2.5 focus:border-[#0b4d3c] focus:ring-[#0b4d3c]">
                            </div>
                        </div>

                        <!-- Poin 2: Edit Nama, Jenis Identitas (NIM/NIS/Tanpa Nomor) & Jumlah Peserta -->
                        <div class="space-y-2 pt-2 border-t border-emerald-200/60">
                            <div class="flex items-center justify-between gap-2">
                                <label class="block text-[10px] font-bold text-slate-600 uppercase tracking-wide">
                                    Daftar Peserta (Pilih NIM / NIS / Tanpa Nomor Induk) *
                                </label>
                                <button type="button" onclick="tambahBarisPeserta()" class="px-2.5 py-1 bg-[#0b4d3c] text-white text-[10px] font-bold rounded-lg hover:bg-[#07362a] transition shrink-0">
                                    + Tambah Peserta
                                </button>
                            </div>

                            <div id="wadah_peserta_surat" class="space-y-2">
                                @php
                                    $oldNamas    = old('peserta_nama');
                                    $oldJenisIds = old('peserta_jenis_id');
                                    $oldNomors   = old('peserta_nomor');
                                    $totalPeserta = is_array($oldNamas) ? max(1, count($oldNamas)) : max(1, (int) ($pengajuan->jumlah_peserta ?? 1));
                                @endphp
                                @for($i = 0; $i < $totalPeserta; $i++)
                                    @php
                                        $hurufAwal = $i < 26 ? chr(97 + $i) : chr(96 + intdiv($i, 26)) . chr(97 + ($i % 26));
                                        $nilaiNama    = is_array($oldNamas) ? ($oldNamas[$i] ?? '') : ($i === 0 ? $pengajuan->nama : '');
                                        $nilaiJenisId = is_array($oldJenisIds) ? ($oldJenisIds[$i] ?? $defaultJenisId) : $defaultJenisId;
                                        $nilaiNomor   = is_array($oldNomors) ? ($oldNomors[$i] ?? '') : '';
                                        $isTanpa      = $nilaiJenisId === 'tanpa';
                                    @endphp
                                    <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 bg-white p-2 rounded-xl border border-slate-200 baris-peserta">
                                        <span class="w-6 text-center text-xs font-extrabold text-[#0b4d3c] label-huruf shrink-0">{{ $hurufAwal }}.</span>
                                        <input type="text" name="peserta_nama[]" value="{{ $nilaiNama }}" required
                                            placeholder="Nama Lengkap Peserta {{ $i + 1 }}"
                                            class="flex-1 min-w-[140px] rounded-lg border-slate-200 text-xs p-2">
                                        <select name="peserta_jenis_id[]" onchange="ubahJenisIdentitasPeserta(this)"
                                            class="w-32 rounded-lg border-slate-200 text-xs p-2 font-semibold text-slate-700">
                                            <option value="NIM" {{ $nilaiJenisId === 'NIM' ? 'selected' : '' }}>NIM</option>
                                            <option value="NIS" {{ $nilaiJenisId === 'NIS' ? 'selected' : '' }}>NIS</option>
                                            <option value="NISN" {{ $nilaiJenisId === 'NISN' ? 'selected' : '' }}>NISN</option>
                                            <option value="No. Peserta" {{ $nilaiJenisId === 'No. Peserta' ? 'selected' : '' }}>No. Peserta</option>
                                            <option value="tanpa" {{ $isTanpa ? 'selected' : '' }}>Tanpa Nomor</option>
                                        </select>
                                        <input type="text" name="peserta_nomor[]" value="{{ $nilaiNomor }}"
                                            placeholder="{{ $isTanpa ? 'Hanya Nama' : 'Nomor Induk' }}"
                                            {{ $isTanpa ? 'readonly' : '' }}
                                            class="w-36 rounded-lg border-slate-200 text-xs p-2 input-nomor-peserta {{ $isTanpa ? 'bg-slate-100 text-slate-400' : '' }}">
                                        <button type="button" onclick="hapusBarisPeserta(this)" class="p-1.5 text-red-500 hover:bg-red-50 rounded-lg font-bold shrink-0" title="Hapus peserta">
                                            &times;
                                        </button>
                                    </div>
                                @endfor
                            </div>
                        </div>

                        <!-- Tanggal Pelaksanaan di Surat -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-2 border-t border-emerald-200/60">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wide mb-1">Tanggal Mulai Kegiatan *</label>
                                <input type="date" name="tanggal_mulai_surat" value="{{ old('tanggal_mulai_surat', $pengajuan->tanggal_mulai) }}" required
                                    class="w-full rounded-xl border-slate-200 text-xs p-2.5 focus:border-[#0b4d3c] focus:ring-[#0b4d3c]">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wide mb-1">Tanggal Selesai Kegiatan (Opsional)</label>
                                <input type="date" name="tanggal_selesai_surat" value="{{ old('tanggal_selesai_surat', $pengajuan->tanggal_selesai) }}"
                                    class="w-full rounded-xl border-slate-200 text-xs p-2.5 focus:border-[#0b4d3c] focus:ring-[#0b4d3c]">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wide mb-1">Catatan Dashboard Pemohon (Opsional)</label>
                            <input type="text" name="catatan" value="{{ old('catatan') }}"
                                class="w-full rounded-xl border-slate-200 text-xs p-2.5 focus:border-[#0b4d3c] focus:ring-[#0b4d3c]"
                                placeholder="Contoh: Silakan unduh surat balasan resmi dan bawa saat melapor...">
                        </div>

                        <div class="flex flex-col sm:flex-row gap-2.5 pt-1">
                            <button type="button" onclick="pratinjauSuratResmi()"
                                class="flex-1 py-2.5 bg-white border border-[#0b4d3c] text-[#0b4d3c] hover:bg-emerald-50 rounded-xl text-xs font-bold transition-all">
                                Lihat Pratinjau PDF Dulu
                            </button>
                            <button type="submit"
                                class="flex-1 py-2.5 bg-[#0b4d3c] hover:bg-[#07362a] text-white rounded-xl text-xs font-bold transition-all shadow-sm">
                                Terbitkan & Kirim Surat Resmi
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Kolom 3: Upload Manual PDF + Tolak -->
                <div class="space-y-4">
                    <!-- Setujui & Unggah Surat Manual -->
                    <div class="space-y-3 bg-slate-50 p-4 rounded-2xl border border-slate-200">
                        <h4 class="text-xs font-extrabold text-slate-800 uppercase">Opsi 2: Upload Manual (PDF)</h4>
                        <form action="{{ route('umku.upload-surat', $pengajuan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-2.5">
                            @csrf
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wide mb-1">File Surat Balasan (PDF)</label>
                                <input type="file" id="input_surat_umku" name="surat_balasan" accept=".pdf"
                                    onchange="previewSuratUmku(this)"
                                    class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-700 file:text-white hover:file:bg-slate-800 cursor-pointer" required>
                            </div>

                            <!-- Box Pratinjau File Surat Balasan Sebelum Dikirim -->
                            <div id="preview_box_surat_umku" class="hidden pt-2 border-t border-slate-200 space-y-2">
                                <div onclick="bukaModalPreviewUmku()" class="cursor-pointer rounded-xl border border-emerald-200 bg-emerald-50/80 hover:bg-emerald-100/80 p-2.5 flex items-center gap-2.5 transition">
                                    <div class="w-8 h-8 rounded-lg bg-red-100 text-red-600 flex items-center justify-center font-extrabold text-[10px] shrink-0">PDF</div>
                                    <div class="text-[11px] text-slate-700 leading-snug">
                                        <span class="font-bold text-[#0b4d3c] block">Siap diperiksa</span>
                                        Klik untuk melihat PDF
                                    </div>
                                </div>

                                <div class="flex items-center justify-between gap-2 bg-white p-2 rounded-xl border border-slate-200">
                                    <div class="min-w-0">
                                        <p id="preview_name_surat_umku" class="text-[11px] font-bold text-slate-800 truncate"></p>
                                        <p id="preview_size_surat_umku" class="text-[10px] text-slate-500"></p>
                                    </div>
                                    <div class="flex items-center gap-1 shrink-0">
                                        <button type="button" onclick="bukaModalPreviewUmku()" class="px-2 py-1 bg-emerald-50 hover:bg-[#0b4d3c] text-[#0b4d3c] hover:text-white text-[10px] font-bold rounded-lg transition">
                                            Lihat
                                        </button>
                                        <button type="button" onclick="hapusSuratUmku()" title="Hapus file" class="p-1 text-slate-400 hover:text-red-600 rounded-lg hover:bg-red-50 transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </button>
                                    </div>
                                </div>
                                <p id="preview_warn_surat_umku" class="hidden text-[10px] font-bold text-red-600">Ukuran file melebihi batas maksimal 2 MB!</p>
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wide mb-1">Catatan (Opsional)</label>
                                <textarea name="catatan" rows="2" class="w-full rounded-xl border-slate-200 text-xs p-2 focus:border-[#0b4d3c] focus:ring-[#0b4d3c] text-slate-700" placeholder="Catatan khusus pemohon..."></textarea>
                            </div>

                            <button type="submit" class="w-full py-2.5 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-bold transition-all shadow-sm">
                                Kirim File Manual
                            </button>
                        </form>
                    </div>

                    <!-- Kolom Tolak dari Internal -->
                    <div class="space-y-2.5 bg-red-50/50 p-4 rounded-2xl border border-red-100">
                        <h4 class="text-xs font-extrabold text-red-700 uppercase">Tolak Pengajuan (Kendala/Penuh)</h4>
                        <form action="{{ route('umku.tolak', $pengajuan->id) }}" method="POST" class="space-y-2.5">
                            @csrf
                            <textarea name="catatan" rows="2" class="w-full rounded-lg border-slate-200 text-xs p-2 focus:border-red-500 focus:ring-red-500" placeholder="Alasan penolakan dari pimpinan..." required></textarea>
                            <button type="submit" class="w-full py-2 bg-red-600 hover:bg-red-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm">
                                Tolak Permanen
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        @else
            <!-- TAHAP 3: SELESAI ATAU DITOLAK -->
            <div class="p-5 rounded-2xl border {{ $pengajuan->status === 'selesai' ? 'bg-emerald-50 border-emerald-200' : 'bg-red-50 border-red-200' }}">
                <h4 class="text-sm font-extrabold {{ $pengajuan->status === 'selesai' ? 'text-emerald-800' : 'text-red-800' }} mb-2">
                    Pengajuan Berstatus: {{ ucfirst($pengajuan->status) }}
                </h4>
                
                @if($pengajuan->catatan)
                    <p class="text-xs font-bold text-slate-700 mb-1">Catatan Petugas:</p>
                    <div class="p-3 bg-white rounded-xl border border-slate-200 text-sm text-slate-600 mb-4">
                        {{ $pengajuan->catatan }}
                    </div>
                @endif

                @if($pengajuan->surat_balasan)
                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <!-- Tombol Lihat / Pratinjau PDF di Tab Baru -->
                        <a href="{{ asset('storage/' . $pengajuan->surat_balasan) }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 text-slate-700 rounded-xl text-xs font-bold hover:bg-slate-50 transition-all shadow-sm">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            Lihat Surat
                        </a>

                        <!-- Tombol Unduh -->
                        <a href="{{ asset('storage/' . $pengajuan->surat_balasan) }}" download class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Unduh Surat
                        </a>

                        <!-- Tombol Hapus Surat (Jika salah upload / salah buat) -->
                        <form action="{{ route('umku.hapus-surat', $pengajuan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus surat balasan ini? Status akan dikembalikan ke proses internal.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-red-50 hover:bg-red-600 hover:text-white text-red-600 border border-red-200 rounded-xl text-xs font-bold transition-all shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                Hapus / Ganti Surat
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        @endif
    </div>

</div>

<!-- MODAL PRATINJAU SURAT BALASAN UMKU SEBELUM DIKIRIM -->
<div id="modalPreviewUmku" class="fixed inset-0 z-50 hidden bg-slate-900/75 backdrop-blur-xs flex items-center justify-center p-4" onclick="if(event.target === this) tutupModalPreviewUmku()">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden border border-slate-200">
        <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between gap-4">
            <div class="min-w-0">
                <span class="text-[10px] font-bold uppercase tracking-wider text-[#0b4d3c] block">Pratinjau Surat Balasan Resmi</span>
                <h4 id="modalPreviewUmkuTitle" class="text-sm font-extrabold text-slate-900 truncate">Nama Berkas</h4>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a id="modalPreviewUmkuNewTab" href="#" target="_blank" class="px-3 py-1.5 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-bold rounded-xl transition">
                    Buka Tab Baru
                </a>
                <button type="button" onclick="tutupModalPreviewUmku()" class="px-3.5 py-1.5 bg-[#0b4d3c] hover:bg-[#083a2d] text-white text-xs font-bold rounded-xl transition">
                    Tutup
                </button>
            </div>
        </div>
        <div id="modalPreviewUmkuContent" class="flex-1 bg-slate-100 overflow-auto flex items-center justify-center p-4 min-h-[65vh]">
        </div>
    </div>
</div>

<script>
    // --- BAGIAN A: GENERATOR SURAT BALASAN OTOMATIS ---
    function indeksKeHuruf(idx) {
        if (idx < 26) return String.fromCharCode(97 + idx);
        return String.fromCharCode(96 + Math.floor(idx / 26)) + String.fromCharCode(97 + (idx % 26));
    }

    function perbaruiHurufPeserta() {
        document.querySelectorAll('#wadah_peserta_surat .baris-peserta').forEach((row, idx) => {
            row.querySelector('.label-huruf').textContent = indeksKeHuruf(idx) + '.';
        });
    }

    function ubahJenisIdentitasPeserta(selectEl) {
        const row = selectEl.closest('.baris-peserta');
        if (!row) return;
        const inputNomor = row.querySelector('.input-nomor-peserta');
        if (!inputNomor) return;

        if (selectEl.value === 'tanpa') {
            inputNomor.value = '';
            inputNomor.readOnly = true;
            inputNomor.placeholder = 'Hanya Nama';
            inputNomor.classList.add('bg-slate-100', 'text-slate-400');
        } else {
            inputNomor.readOnly = false;
            inputNomor.placeholder = 'Nomor ' + selectEl.value;
            inputNomor.classList.remove('bg-slate-100', 'text-slate-400');
        }
    }

    function tambahBarisPeserta() {
        const wadah = document.getElementById('wadah_peserta_surat');
        if (!wadah) return;
        const idx = wadah.querySelectorAll('.baris-peserta').length;
        const firstSelect = wadah.querySelector('select[name="peserta_jenis_id[]"]');
        const defaultJenis = firstSelect ? firstSelect.value : 'NIM';
        const isTanpa = defaultJenis === 'tanpa';

        const div = document.createElement('div');
        div.className = 'flex flex-wrap sm:flex-nowrap items-center gap-2 bg-white p-2 rounded-xl border border-slate-200 baris-peserta';
        div.innerHTML = `
            <span class="w-6 text-center text-xs font-extrabold text-[#0b4d3c] label-huruf shrink-0">${indeksKeHuruf(idx)}.</span>
            <input type="text" name="peserta_nama[]" required placeholder="Nama Lengkap Peserta ${idx + 1}" class="flex-1 min-w-[140px] rounded-lg border-slate-200 text-xs p-2">
            <select name="peserta_jenis_id[]" onchange="ubahJenisIdentitasPeserta(this)" class="w-32 rounded-lg border-slate-200 text-xs p-2 font-semibold text-slate-700">
                <option value="NIM" ${defaultJenis === 'NIM' ? 'selected' : ''}>NIM</option>
                <option value="NIS" ${defaultJenis === 'NIS' ? 'selected' : ''}>NIS</option>
                <option value="NISN" ${defaultJenis === 'NISN' ? 'selected' : ''}>NISN</option>
                <option value="No. Peserta" ${defaultJenis === 'No. Peserta' ? 'selected' : ''}>No. Peserta</option>
                <option value="tanpa" ${isTanpa ? 'selected' : ''}>Tanpa Nomor</option>
            </select>
            <input type="text" name="peserta_nomor[]" placeholder="${isTanpa ? 'Hanya Nama' : 'Nomor ' + defaultJenis}" ${isTanpa ? 'readonly' : ''} class="w-36 rounded-lg border-slate-200 text-xs p-2 input-nomor-peserta ${isTanpa ? 'bg-slate-100 text-slate-400' : ''}">
            <button type="button" onclick="hapusBarisPeserta(this)" class="p-1.5 text-red-500 hover:bg-red-50 rounded-lg font-bold shrink-0" title="Hapus peserta">&times;</button>
        `;
        wadah.appendChild(div);
    }

    function hapusBarisPeserta(btn) {
        const wadah = document.getElementById('wadah_peserta_surat');
        if (!wadah || wadah.querySelectorAll('.baris-peserta').length <= 1) return;
        btn.closest('.baris-peserta').remove();
        perbaruiHurufPeserta();
    }

    function pratinjauSuratResmi() {
        const form = document.getElementById('formGenerateSuratUmku');
        if (!form) return;
        const actionAsli = form.action;
        const targetAsli = form.target;

        form.action = "{{ route('umku.pratinjau-surat', $pengajuan->id) }}";
        form.target = "_blank";
        form.submit();

        form.action = actionAsli;
        form.target = targetAsli;
    }

    // --- BAGIAN B: PRATINJAU UPLOAD MANUAL PDF ---
    let umkuSuratPreviewData = null;

    function formatUkuranUmku(bytes) {
        if (bytes < 1024 * 1024) {
            return (bytes / 1024).toFixed(1) + ' KB';
        }
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function previewSuratUmku(input) {
        const box = document.getElementById('preview_box_surat_umku');
        const nameEl = document.getElementById('preview_name_surat_umku');
        const sizeEl = document.getElementById('preview_size_surat_umku');
        const warnEl = document.getElementById('preview_warn_surat_umku');

        if (umkuSuratPreviewData && umkuSuratPreviewData.url) {
            URL.revokeObjectURL(umkuSuratPreviewData.url);
        }

        if (!input.files || !input.files[0]) {
            box.classList.add('hidden');
            umkuSuratPreviewData = null;
            return;
        }

        const file = input.files[0];
        const objectUrl = URL.createObjectURL(file);

        umkuSuratPreviewData = {
            url: objectUrl,
            name: file.name
        };

        nameEl.textContent = file.name;
        sizeEl.textContent = 'Dokumen PDF • ' + formatUkuranUmku(file.size);

        if (file.size > 2 * 1024 * 1024) {
            warnEl.classList.remove('hidden');
        } else {
            warnEl.classList.add('hidden');
        }

        box.classList.remove('hidden');
    }

    function bukaModalPreviewUmku() {
        if (!umkuSuratPreviewData) return;

        const modal = document.getElementById('modalPreviewUmku');
        document.getElementById('modalPreviewUmkuTitle').textContent = umkuSuratPreviewData.name;
        document.getElementById('modalPreviewUmkuNewTab').href = umkuSuratPreviewData.url;
        document.getElementById('modalPreviewUmkuContent').innerHTML =
            `<iframe src="${umkuSuratPreviewData.url}" class="w-full h-[72vh] rounded-xl border border-slate-200 bg-white"></iframe>`;

        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function tutupModalPreviewUmku() {
        const modal = document.getElementById('modalPreviewUmku');
        modal.classList.add('hidden');
        document.getElementById('modalPreviewUmkuContent').innerHTML = '';
        document.body.classList.remove('overflow-hidden');
    }

    function hapusSuratUmku() {
        const input = document.getElementById('input_surat_umku');
        const box = document.getElementById('preview_box_surat_umku');
        if (umkuSuratPreviewData && umkuSuratPreviewData.url) {
            URL.revokeObjectURL(umkuSuratPreviewData.url);
        }
        umkuSuratPreviewData = null;
        input.value = '';
        box.classList.add('hidden');
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') tutupModalPreviewUmku();
    });
</script>
@endsection