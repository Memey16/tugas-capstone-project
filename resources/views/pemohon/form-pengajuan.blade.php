@extends('layouts.pemohon')

@section('title', 'Formulir Pengajuan Layanan - ELADILMIL')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    
    <!-- Header Konsisten -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] relative overflow-hidden">
        <div class="absolute top-0 right-0 w-48 h-48 bg-slate-50 rounded-bl-full pointer-events-none"></div>
        <div class="relative z-10 space-y-1">
            <div class="inline-flex items-center gap-2 px-3 py-0.5 bg-emerald-50 border border-emerald-100 text-[#0b4d3c] text-[11px] font-bold rounded-lg uppercase tracking-wider">
                <span class="w-1.5 h-1.5 rounded-full bg-[#0b4d3c]"></span>
                Formulir Permohonan Resmi
            </div>
            <h1 class="text-xl md:text-2xl font-extrabold text-slate-900 tracking-tight capitalize">
                Pengajuan Layanan: {{ str_replace('-', ' ', $jenis) }}
            </h1>
            <p class="text-xs text-slate-500 font-medium max-w-xl leading-relaxed">
                Silakan lengkapi formulir di bawah ini dengan data yang valid sesuai jenis layanan yang Anda pilih.
            </p>
        </div>
    </div>

    <!-- Form Utama -->
    <form action="{{ route('pemohon.simpan-form', $jenis) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] p-8 md:p-10 space-y-8">
        @csrf

        <!-- Bagian 1: Informasi Pemohon -->
        <div class="space-y-4">
            <h3 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider pb-3 border-b border-slate-100 flex items-center gap-2">
                <svg class="w-4 h-4 text-[#0b4d3c]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                1. Informasi Pemohon & Instansi
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ Auth::user()->name }}" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 font-semibold focus:outline-none focus:border-[#0b4d3c]" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor Telepon / WhatsApp</label>
                    <input type="text" name="nomor_telepon" placeholder="Contoh: 081234567890" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 focus:outline-none focus:border-[#0b4d3c]" required>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Asal Instansi / Universitas / Sekolah</label>
                    <input type="text" name="asal_instansi" placeholder="Contoh: Universitas Sriwijaya" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 focus:outline-none focus:border-[#0b4d3c]" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Program Studi / Jurusan</label>
                    <input type="text" name="program_studi" placeholder="Contoh: Ilmu Hukum" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 focus:outline-none focus:border-[#0b4d3c]" required>
                </div>
            </div>

            <!-- Khusus Magang: Input Jumlah Peserta -->
            @if($jenis !== 'penelitian')
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Jumlah Peserta Magang (Orang)</label>
                <input type="number" name="jumlah_peserta" min="1" value="1" placeholder="Contoh: 3" class="w-full md:w-1/2 bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 focus:outline-none focus:border-[#0b4d3c]" required>
                <p class="text-[11px] text-slate-400 mt-1">Masukkan total peserta magang yang mengajukan (termasuk Anda). Minimal 1 orang.</p>
            </div>
            @endif

            <!-- Khusus Penelitian: Pilih Jenjang Akademik -->
            @if($jenis === 'penelitian')
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Jenjang Penelitian / Riset Akademik</label>
                <select name="jenjang_penelitian" class="w-full md:w-1/2 bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 focus:outline-none focus:border-[#0b4d3c]" required>
                    <option value="">-- Pilih Jenjang --</option>
                    <option value="skripsi">Skripsi (Strata 1 / S1)</option>
                    <option value="tesis">Tesis (Strata 2 / S2)</option>
                    <option value="disertasi">Disertasi (Strata 3 / S3)</option>
                </select>
                <p class="text-[11px] text-slate-400 mt-1">Pengajuan izin penelitian bersifat mandiri / perseorangan untuk keperluan tugas akhir.</p>
            </div>
            @endif
        </div>

        <!-- Bagian 2: Waktu Pelaksanaan / Kegiatan -->
        <div class="space-y-4">
            <h3 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider pb-3 border-b border-slate-100 flex items-center gap-2">
                <svg class="w-4 h-4 text-[#0b4d3c]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                2. Waktu Pelaksanaan Kegiatan
            </h3>

            @if($jenis === 'penelitian')
                <!-- Penelitian: Hanya tanggal mulai tanpa batas akhir yang kaku -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Perkiraan Tanggal Mulai Pengambilan Data</label>
                        <input type="date" name="tanggal_mulai" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 focus:outline-none focus:border-[#0b4d3c]" required>
                        <p class="text-[11px] text-slate-400 mt-1">Menyesuaikan kondisi di lapangan tanpa batas akhir yang mengikat.</p>
                    </div>
                </div>
            @else
                <!-- Magang: Punya rentang tanggal mulai dan selesai -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Mulai Kegiatan</label>
                        <input type="date" name="tanggal_mulai" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 focus:outline-none focus:border-[#0b4d3c]" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Selesai Kegiatan</label>
                        <input type="date" name="tanggal_selesai" class="w-full bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-800 focus:outline-none focus:border-[#0b4d3c]" required>
                    </div>
                </div>
            @endif
        </div>

        <!-- Bagian 3: Unggah Dokumen Persyaratan + Pratinjau -->
        <div class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-100">
                <h3 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#0b4d3c]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                    3. Unggah Berkas & Dokumen Persyaratan
                </h3>
                <span class="text-[11px] text-slate-500 font-medium">Klik <strong class="text-[#0b4d3c]">Lihat Berkas</strong> untuk mengecek isi dokumen sebelum dikirim.</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Berkas 1: KTP / Identitas -->
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5 flex flex-col justify-between space-y-3">
                    <div class="space-y-2.5">
                        <span class="text-xs font-bold text-[#0b4d3c] block">Dokumen 1</span>
                        <h4 class="text-xs font-extrabold text-slate-800">Scan KTP / Kartu Identitas</h4>
                        <input type="file" id="input_ktp" name="file_ktp" accept=".pdf,.jpg,.jpeg,.png"
                            onchange="previewBerkas(this, 'ktp', 'Scan KTP / Kartu Identitas')"
                            class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-[#0b4d3c] hover:file:bg-emerald-100 cursor-pointer" required>
                        <p class="text-[10px] text-slate-400">Format PDF/JPG (Maks 2MB)</p>
                    </div>

                    <!-- Box Pratinjau Dokumen 1 -->
                    <div id="preview_box_ktp" class="hidden pt-2 border-t border-slate-200/80 space-y-2">
                        <div id="preview_thumb_ktp"></div>
                        <div class="flex items-center justify-between gap-2 bg-white p-2.5 rounded-xl border border-slate-200">
                            <div class="min-w-0">
                                <p id="preview_name_ktp" class="text-[11px] font-bold text-slate-800 truncate"></p>
                                <p id="preview_size_ktp" class="text-[10px] text-slate-500"></p>
                            </div>
                            <div class="flex items-center gap-1 shrink-0">
                                <button type="button" onclick="bukaModalPreview('ktp')" class="px-2.5 py-1.5 bg-emerald-50 hover:bg-[#0b4d3c] text-[#0b4d3c] hover:text-white text-[11px] font-bold rounded-lg transition">
                                    Lihat Berkas
                                </button>
                                <button type="button" onclick="hapusBerkas('input_ktp', 'ktp')" title="Hapus berkas" class="p-1.5 text-slate-400 hover:text-red-600 rounded-lg hover:bg-red-50 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                        </div>
                        <p id="preview_warn_ktp" class="hidden text-[10px] font-bold text-red-600">Ukuran file melebihi batas maksimal 2 MB!</p>
                    </div>
                </div>

                <!-- Berkas 2: Foto Diri / Kelompok -->
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5 flex flex-col justify-between space-y-3">
                    <div class="space-y-2.5">
                        <span class="text-xs font-bold text-[#0b4d3c] block">Dokumen 2</span>
                        <h4 class="text-xs font-extrabold text-slate-800">Foto Diri / Foto Kelompok</h4>
                        <input type="file" id="input_foto" name="file_foto" accept=".jpg,.jpeg,.png"
                            onchange="previewBerkas(this, 'foto', 'Foto Diri / Foto Kelompok')"
                            class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-[#0b4d3c] hover:file:bg-emerald-100 cursor-pointer" required>
                        <p class="text-[10px] text-slate-400">Format JPG/PNG (Maks 2MB)</p>
                    </div>

                    <!-- Box Pratinjau Dokumen 2 -->
                    <div id="preview_box_foto" class="hidden pt-2 border-t border-slate-200/80 space-y-2">
                        <div id="preview_thumb_foto"></div>
                        <div class="flex items-center justify-between gap-2 bg-white p-2.5 rounded-xl border border-slate-200">
                            <div class="min-w-0">
                                <p id="preview_name_foto" class="text-[11px] font-bold text-slate-800 truncate"></p>
                                <p id="preview_size_foto" class="text-[10px] text-slate-500"></p>
                            </div>
                            <div class="flex items-center gap-1 shrink-0">
                                <button type="button" onclick="bukaModalPreview('foto')" class="px-2.5 py-1.5 bg-emerald-50 hover:bg-[#0b4d3c] text-[#0b4d3c] hover:text-white text-[11px] font-bold rounded-lg transition">
                                    Lihat Berkas
                                </button>
                                <button type="button" onclick="hapusBerkas('input_foto', 'foto')" title="Hapus berkas" class="p-1.5 text-slate-400 hover:text-red-600 rounded-lg hover:bg-red-50 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                        </div>
                        <p id="preview_warn_foto" class="hidden text-[10px] font-bold text-red-600">Ukuran file melebihi batas maksimal 2 MB!</p>
                    </div>
                </div>

                <!-- Berkas 3: Surat Pengantar / Permohonan Instansi -->
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5 flex flex-col justify-between space-y-3">
                    <div class="space-y-2.5">
                        <span class="text-xs font-bold text-[#0b4d3c] block">Dokumen 3</span>
                        <h4 class="text-xs font-extrabold text-slate-800">Surat Permohonan / Pengantar Resmi</h4>
                        <input type="file" id="input_surat" name="file_surat" accept=".pdf"
                            onchange="previewBerkas(this, 'surat', 'Surat Permohonan / Pengantar Resmi')"
                            class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-[#0b4d3c] hover:file:bg-emerald-100 cursor-pointer" required>
                        <p class="text-[10px] text-slate-400">Format PDF berkas cap basah (Maks 2MB)</p>
                    </div>

                    <!-- Box Pratinjau Dokumen 3 -->
                    <div id="preview_box_surat" class="hidden pt-2 border-t border-slate-200/80 space-y-2">
                        <div id="preview_thumb_surat"></div>
                        <div class="flex items-center justify-between gap-2 bg-white p-2.5 rounded-xl border border-slate-200">
                            <div class="min-w-0">
                                <p id="preview_name_surat" class="text-[11px] font-bold text-slate-800 truncate"></p>
                                <p id="preview_size_surat" class="text-[10px] text-slate-500"></p>
                            </div>
                            <div class="flex items-center gap-1 shrink-0">
                                <button type="button" onclick="bukaModalPreview('surat')" class="px-2.5 py-1.5 bg-emerald-50 hover:bg-[#0b4d3c] text-[#0b4d3c] hover:text-white text-[11px] font-bold rounded-lg transition">
                                    Lihat Berkas
                                </button>
                                <button type="button" onclick="hapusBerkas('input_surat', 'surat')" title="Hapus berkas" class="p-1.5 text-slate-400 hover:text-red-600 rounded-lg hover:bg-red-50 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                        </div>
                        <p id="preview_warn_surat" class="hidden text-[10px] font-bold text-red-600">Ukuran file melebihi batas maksimal 2 MB!</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Aksi Bawah -->
        <div class="flex items-center justify-end gap-4 pt-4 border-t border-slate-100">
            <a href="{{ route('pemohon.pilih-layanan') }}" class="px-6 py-3 bg-slate-100 text-slate-600 text-xs font-bold rounded-xl hover:bg-slate-200 transition">
                Batal
            </a>
            <button type="submit" class="px-7 py-3 bg-[#0b4d3c] text-white text-xs font-bold rounded-xl hover:bg-[#083a2d] transition shadow-md">
                Kirim Permohonan &rarr;
            </button>
        </div>

    </form>
</div>

<!-- MODAL PRATINJAU BERKAS -->
<div id="modalPreviewBerkas" class="fixed inset-0 z-50 hidden bg-slate-900/75 backdrop-blur-xs flex items-center justify-center p-4" onclick="if(event.target === this) tutupModalPreview()">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden border border-slate-200">
        <!-- Header Modal -->
        <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between gap-4">
            <div class="min-w-0">
                <span id="modalPreviewLabel" class="text-[10px] font-bold uppercase tracking-wider text-[#0b4d3c] block">Pratinjau Dokumen</span>
                <h4 id="modalPreviewTitle" class="text-sm font-extrabold text-slate-900 truncate">Nama Berkas</h4>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a id="modalPreviewNewTab" href="#" target="_blank" class="px-3 py-1.5 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-bold rounded-xl transition">
                    Buka Tab Baru
                </a>
                <button type="button" onclick="tutupModalPreview()" class="px-3.5 py-1.5 bg-[#0b4d3c] hover:bg-[#083a2d] text-white text-xs font-bold rounded-xl transition">
                    Tutup
                </button>
            </div>
        </div>

        <!-- Isi Pratinjau (PDF / Gambar) -->
        <div id="modalPreviewContent" class="flex-1 bg-slate-100 overflow-auto flex items-center justify-center p-4 min-h-[65vh]">
        </div>
    </div>
</div>

<script>
    const berkasStore = {};

    function formatUkuranFile(bytes) {
        if (bytes < 1024 * 1024) {
            return (bytes / 1024).toFixed(1) + ' KB';
        }
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function previewBerkas(input, key, labelDokumen) {
        const box = document.getElementById('preview_box_' + key);
        const thumb = document.getElementById('preview_thumb_' + key);
        const nameEl = document.getElementById('preview_name_' + key);
        const sizeEl = document.getElementById('preview_size_' + key);
        const warnEl = document.getElementById('preview_warn_' + key);

        if (berkasStore[key] && berkasStore[key].url) {
            URL.revokeObjectURL(berkasStore[key].url);
        }

        if (!input.files || !input.files[0]) {
            box.classList.add('hidden');
            delete berkasStore[key];
            return;
        }

        const file = input.files[0];
        const objectUrl = URL.createObjectURL(file);
        const isImage = file.type.startsWith('image/');
        const isPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');

        berkasStore[key] = {
            url: objectUrl,
            name: file.name,
            label: labelDokumen,
            isImage: isImage,
            isPdf: isPdf
        };

        nameEl.textContent = file.name;
        sizeEl.textContent = (isPdf ? 'Dokumen PDF • ' : 'Gambar • ') + formatUkuranFile(file.size);

        if (file.size > 2 * 1024 * 1024) {
            warnEl.classList.remove('hidden');
        } else {
            warnEl.classList.add('hidden');
        }

        if (isImage) {
            thumb.innerHTML = `
                <div onclick="bukaModalPreview('${key}')" class="cursor-pointer group relative rounded-xl overflow-hidden border border-slate-200 bg-white h-28 flex items-center justify-center">
                    <img src="${objectUrl}" alt="Pratinjau ${file.name}" class="w-full h-full object-cover group-hover:scale-105 transition duration-200">
                    <span class="absolute bottom-1.5 right-1.5 px-2 py-0.5 bg-slate-900/75 text-white text-[10px] font-semibold rounded-md">Klik perbesar</span>
                </div>
            `;
        } else {
            thumb.innerHTML = `
                <div onclick="bukaModalPreview('${key}')" class="cursor-pointer rounded-xl border border-emerald-200 bg-emerald-50/70 hover:bg-emerald-100/70 p-3 flex items-center gap-3 transition">
                    <div class="w-9 h-9 rounded-lg bg-red-100 text-red-600 flex items-center justify-center font-extrabold text-[11px] shrink-0">PDF</div>
                    <div class="text-[11px] text-slate-700 leading-snug">
                        <span class="font-bold text-[#0b4d3c] block">Siap diperiksa</span>
                        Klik untuk melihat isi halaman PDF
                    </div>
                </div>
            `;
        }

        box.classList.remove('hidden');
    }

    function bukaModalPreview(key) {
        const data = berkasStore[key];
        if (!data) return;

        const modal = document.getElementById('modalPreviewBerkas');
        const labelEl = document.getElementById('modalPreviewLabel');
        const titleEl = document.getElementById('modalPreviewTitle');
        const newTabEl = document.getElementById('modalPreviewNewTab');
        const contentEl = document.getElementById('modalPreviewContent');

        labelEl.textContent = 'Pratinjau — ' + data.label;
        titleEl.textContent = data.name;
        newTabEl.href = data.url;

        if (data.isImage) {
            contentEl.innerHTML = `<img src="${data.url}" alt="${data.name}" class="max-h-[75vh] max-w-full rounded-xl shadow-md object-contain bg-white">`;
        } else {
            contentEl.innerHTML = `<iframe src="${data.url}" class="w-full h-[72vh] rounded-xl border border-slate-200 bg-white"></iframe>`;
        }

        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function tutupModalPreview() {
        const modal = document.getElementById('modalPreviewBerkas');
        const contentEl = document.getElementById('modalPreviewContent');
        modal.classList.add('hidden');
        contentEl.innerHTML = '';
        document.body.classList.remove('overflow-hidden');
    }

    function hapusBerkas(inputId, key) {
        const input = document.getElementById(inputId);
        const box = document.getElementById('preview_box_' + key);
        if (berkasStore[key] && berkasStore[key].url) {
            URL.revokeObjectURL(berkasStore[key].url);
        }
        delete berkasStore[key];
        input.value = '';
        box.classList.add('hidden');
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') tutupModalPreview();
    });
</script>
@endsection