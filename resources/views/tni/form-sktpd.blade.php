@extends('layouts.tni')

@section('title', 'Formulir Pengajuan SKTPD - ELADILMIL')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
        <span class="inline-flex px-3 py-1 bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold rounded-lg uppercase tracking-wider mb-2">
            Kepaniteraan Pengadilan Militer I-05 Palembang
        </span>
        <h1 class="text-2xl font-extrabold text-slate-900">Formulir Permohonan SKTPD</h1>
        <p class="text-sm text-slate-500 mt-1">Lengkapi data kepangkatan, kesatuan, serta unggah berkas persyaratan penerbitan Surat Keterangan Tidak Pernah Dipidana (terbuka bagi <strong>TNI Aktif</strong> maupun <strong>TNI Purnawirawan</strong>).</p>
    </div>

    @if ($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-2xl text-sm space-y-1">
            <p class="font-bold">Periksa kembali isian formulir Anda:</p>
            <ul class="list-disc list-inside text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Pengajuan -->
    <form id="formSktpd" action="{{ route('tni.simpan') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] space-y-6">
        @csrf

        <h3 class="text-base font-extrabold text-slate-900 border-b border-slate-100 pb-3">1. Identitas Prajurit TNI / Purnawirawan</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Lengkap (Sesuai KTA / KTP) *</label>
                <input type="text" name="nama" value="{{ old('nama', $user->name) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c] text-sm font-medium">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">NRP *</label>
                <input type="text" name="nrp" value="{{ old('nrp', $user->nrp) }}" required placeholder="Contoh: 11180012340595" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c] text-sm font-medium">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Pangkat / Korps *</label>
                <input type="text" name="pangkat_korps" value="{{ old('pangkat_korps', $user->pangkat_korps) }}" required placeholder="Contoh: Lettu Chk / Serka Inf (Purn.)" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c] text-sm font-medium">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Jabatan Saat Ini / Terakhir *</label>
                <input type="text" name="jabatan" value="{{ old('jabatan') }}" required placeholder="Contoh: Kaurtu / Dansubdenpom" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c] text-sm font-medium">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Kesatuan / Satuan Kerja (Terakhir untuk Purn.) *</label>
                <input type="text" name="kesatuan" value="{{ old('kesatuan', $user->kesatuan) }}" required placeholder="Contoh: Kumdam II/Sriwijaya" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c] text-sm font-medium">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">No. Telepon / WhatsApp Aktif *</label>
                <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon', $user->nomor_telepon) }}" required placeholder="081234567890" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c] text-sm font-medium">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Keperluan Pengajuan SKTPD *</label>
            <textarea name="keperluan" rows="2" required placeholder="Contoh: Persyaratan Usul Kenaikan Pangkat (UKP) / Pendidikan Sekolah / Penugasan..." class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c] text-sm font-medium">{{ old('keperluan') }}</textarea>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3 pt-2">
            <h3 class="text-base font-extrabold text-slate-900">2. Unggah Dokumen Persyaratan</h3>
            <span class="text-xs text-slate-500">Klik <strong class="text-[#0b4d3c]">Lihat Berkas</strong> untuk memeriksa dokumen sebelum dikirim.</span>
        </div>

        <!-- Keterangan Aturan KTA vs KTP -->
        <div class="p-4 bg-amber-50 border border-amber-200 rounded-2xl text-xs text-amber-900 space-y-1">
            <p class="font-extrabold">Ketentuan Unggah KTA / KTP (Wajib Pilih Minimal Satu):</p>
            <ul class="list-disc list-inside space-y-0.5">
                <li><strong>TNI Aktif:</strong> cukup unggah <strong>KTA</strong> (kolom KTP boleh dikosongkan).</li>
                <li><strong>TNI Purnawirawan:</strong> cukup unggah <strong>KTP</strong> (kolom KTA boleh dikosongkan).</li>
                <li>Keduanya <strong>tidak boleh dikosongkan</strong> secara bersamaan.</li>
            </ul>
        </div>

        <!-- Peringatan Client-Side jika KTA & KTP sama-sama kosong -->
        <div id="alert_identitas_sktpd" class="hidden p-4 bg-red-50 border border-red-200 text-red-700 rounded-2xl text-xs font-bold">
            Wajib mengunggah minimal salah satu dokumen identitas: <strong>KTA</strong> (untuk TNI Aktif) atau <strong>KTP</strong> (untuk TNI Purnawirawan).
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- Berkas 1: Surat Permohonan -->
            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200/70 flex flex-col justify-between space-y-3">
                <div>
                    <label class="block text-xs font-bold text-slate-800 uppercase mb-1">Surat Permohonan / Surat Pengantar Resmi (PDF) *</label>
                    <p class="text-[11px] text-slate-500 mb-3">Wajib. Format PDF, maksimal 2 MB.</p>
                    <input type="file" id="input_tni_surat" name="file_surat" accept=".pdf" required
                        onchange="previewBerkasTni(this, 'surat', 'Surat Permohonan / Pengantar Resmi')"
                        class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#0b4d3c] file:text-white hover:file:bg-[#07362a] cursor-pointer">
                </div>

                <div id="preview_box_tni_surat" class="hidden pt-2 border-t border-slate-200/80 space-y-2">
                    <div id="preview_thumb_tni_surat"></div>
                    <div class="flex items-center justify-between gap-2 bg-white p-2.5 rounded-xl border border-slate-200">
                        <div class="min-w-0">
                            <p id="preview_name_tni_surat" class="text-[11px] font-bold text-slate-800 truncate"></p>
                            <p id="preview_size_tni_surat" class="text-[10px] text-slate-500"></p>
                        </div>
                        <div class="flex items-center gap-1 shrink-0">
                            <button type="button" onclick="bukaModalPreviewTni('surat')" class="px-2.5 py-1.5 bg-emerald-50 hover:bg-[#0b4d3c] text-[#0b4d3c] hover:text-white text-[11px] font-bold rounded-lg transition">
                                Lihat Berkas
                            </button>
                            <button type="button" onclick="hapusBerkasTni('input_tni_surat', 'surat')" title="Hapus berkas" class="p-1.5 text-slate-400 hover:text-red-600 rounded-lg hover:bg-red-50 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>
                    </div>
                    <p id="preview_warn_tni_surat" class="hidden text-[10px] font-bold text-red-600">Ukuran file melebihi batas maksimal 2 MB!</p>
                </div>
            </div>

            <!-- Berkas 2: Pas Foto -->
            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200/70 flex flex-col justify-between space-y-3">
                <div>
                    <label class="block text-xs font-bold text-slate-800 uppercase mb-1">Pas Foto *</label>
                    <p class="text-[11px] text-slate-500 mb-3">Wajib. Format JPG / PNG, maksimal 2 MB.</p>
                    <input type="file" id="input_tni_foto" name="file_foto" accept=".jpg,.jpeg,.png" required
                        onchange="previewBerkasTni(this, 'foto', 'Pas Foto')"
                        class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#0b4d3c] file:text-white hover:file:bg-[#07362a] cursor-pointer">
                </div>

                <div id="preview_box_tni_foto" class="hidden pt-2 border-t border-slate-200/80 space-y-2">
                    <div id="preview_thumb_tni_foto"></div>
                    <div class="flex items-center justify-between gap-2 bg-white p-2.5 rounded-xl border border-slate-200">
                        <div class="min-w-0">
                            <p id="preview_name_tni_foto" class="text-[11px] font-bold text-slate-800 truncate"></p>
                            <p id="preview_size_tni_foto" class="text-[10px] text-slate-500"></p>
                        </div>
                        <div class="flex items-center gap-1 shrink-0">
                            <button type="button" onclick="bukaModalPreviewTni('foto')" class="px-2.5 py-1.5 bg-emerald-50 hover:bg-[#0b4d3c] text-[#0b4d3c] hover:text-white text-[11px] font-bold rounded-lg transition">
                                Lihat Berkas
                            </button>
                            <button type="button" onclick="hapusBerkasTni('input_tni_foto', 'foto')" title="Hapus berkas" class="p-1.5 text-slate-400 hover:text-red-600 rounded-lg hover:bg-red-50 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>
                    </div>
                    <p id="preview_warn_tni_foto" class="hidden text-[10px] font-bold text-red-600">Ukuran file melebihi batas maksimal 2 MB!</p>
                </div>
            </div>

            <!-- Berkas 3: KTA (TNI Aktif) -->
            <div class="p-4 bg-emerald-50/40 rounded-2xl border border-emerald-200/80 flex flex-col justify-between space-y-3">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <label class="block text-xs font-bold text-slate-800 uppercase">KTA (TNI Aktif)</label>
                        <span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 text-[10px] font-bold rounded-md">Isi salah satu</span>
                    </div>
                    <p class="text-[11px] text-slate-500 mb-3">Khusus TNI Aktif (kosongkan jika sudah upload KTP). Format PDF / JPG / PNG, maks. 2 MB.</p>
                    <input type="file" id="input_tni_kta" name="file_kta" accept=".pdf,.jpg,.jpeg,.png"
                        onchange="previewBerkasTni(this, 'kta', 'KTA (TNI Aktif)')"
                        class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#0b4d3c] file:text-white hover:file:bg-[#07362a] cursor-pointer">
                </div>

                <div id="preview_box_tni_kta" class="hidden pt-2 border-t border-emerald-200/70 space-y-2">
                    <div id="preview_thumb_tni_kta"></div>
                    <div class="flex items-center justify-between gap-2 bg-white p-2.5 rounded-xl border border-slate-200">
                        <div class="min-w-0">
                            <p id="preview_name_tni_kta" class="text-[11px] font-bold text-slate-800 truncate"></p>
                            <p id="preview_size_tni_kta" class="text-[10px] text-slate-500"></p>
                        </div>
                        <div class="flex items-center gap-1 shrink-0">
                            <button type="button" onclick="bukaModalPreviewTni('kta')" class="px-2.5 py-1.5 bg-emerald-50 hover:bg-[#0b4d3c] text-[#0b4d3c] hover:text-white text-[11px] font-bold rounded-lg transition">
                                Lihat Berkas
                            </button>
                            <button type="button" onclick="hapusBerkasTni('input_tni_kta', 'kta')" title="Hapus berkas" class="p-1.5 text-slate-400 hover:text-red-600 rounded-lg hover:bg-red-50 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>
                    </div>
                    <p id="preview_warn_tni_kta" class="hidden text-[10px] font-bold text-red-600">Ukuran file melebihi batas maksimal 2 MB!</p>
                </div>
            </div>

            <!-- Berkas 4: KTP (TNI Purnawirawan) -->
            <div class="p-4 bg-blue-50/40 rounded-2xl border border-blue-200/80 flex flex-col justify-between space-y-3">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <label class="block text-xs font-bold text-slate-800 uppercase">KTP (TNI Purnawirawan)</label>
                        <span class="px-2 py-0.5 bg-blue-100 text-blue-800 text-[10px] font-bold rounded-md">Isi salah satu</span>
                    </div>
                    <p class="text-[11px] text-slate-500 mb-3">Khusus TNI Purnawirawan (kosongkan jika sudah upload KTA). Format PDF / JPG / PNG, maks. 2 MB.</p>
                    <input type="file" id="input_tni_ktp" name="file_ktp" accept=".pdf,.jpg,.jpeg,.png"
                        onchange="previewBerkasTni(this, 'ktp', 'KTP (TNI Purnawirawan)')"
                        class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#0b4d3c] file:text-white hover:file:bg-[#07362a] cursor-pointer">
                </div>

                <div id="preview_box_tni_ktp" class="hidden pt-2 border-t border-blue-200/70 space-y-2">
                    <div id="preview_thumb_tni_ktp"></div>
                    <div class="flex items-center justify-between gap-2 bg-white p-2.5 rounded-xl border border-slate-200">
                        <div class="min-w-0">
                            <p id="preview_name_tni_ktp" class="text-[11px] font-bold text-slate-800 truncate"></p>
                            <p id="preview_size_tni_ktp" class="text-[10px] text-slate-500"></p>
                        </div>
                        <div class="flex items-center gap-1 shrink-0">
                            <button type="button" onclick="bukaModalPreviewTni('ktp')" class="px-2.5 py-1.5 bg-emerald-50 hover:bg-[#0b4d3c] text-[#0b4d3c] hover:text-white text-[11px] font-bold rounded-lg transition">
                                Lihat Berkas
                            </button>
                            <button type="button" onclick="hapusBerkasTni('input_tni_ktp', 'ktp')" title="Hapus berkas" class="p-1.5 text-slate-400 hover:text-red-600 rounded-lg hover:bg-red-50 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>
                    </div>
                    <p id="preview_warn_tni_ktp" class="hidden text-[10px] font-bold text-red-600">Ukuran file melebihi batas maksimal 2 MB!</p>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="{{ route('tni.dashboard') }}" class="px-6 py-3 bg-slate-100 text-slate-600 text-xs font-bold rounded-xl hover:bg-slate-200 transition-all">
                Batal
            </a>
            <button type="submit" class="px-8 py-3 bg-[#0b4d3c] text-white text-xs font-bold rounded-xl hover:bg-[#07362a] transition-all shadow-sm">
                Kirim Permohonan SKTPD
            </button>
        </div>
    </form>

</div>

<!-- MODAL PRATINJAU BERKAS SKTPD -->
<div id="modalPreviewTni" class="fixed inset-0 z-50 hidden bg-slate-900/75 backdrop-blur-xs flex items-center justify-center p-4" onclick="if(event.target === this) tutupModalPreviewTni()">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden border border-slate-200">
        <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between gap-4">
            <div class="min-w-0">
                <span id="modalPreviewTniLabel" class="text-[10px] font-bold uppercase tracking-wider text-[#0b4d3c] block">Pratinjau Dokumen</span>
                <h4 id="modalPreviewTniTitle" class="text-sm font-extrabold text-slate-900 truncate">Nama Berkas</h4>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a id="modalPreviewTniNewTab" href="#" target="_blank" class="px-3 py-1.5 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-bold rounded-xl transition">
                    Buka Tab Baru
                </a>
                <button type="button" onclick="tutupModalPreviewTni()" class="px-3.5 py-1.5 bg-[#0b4d3c] hover:bg-[#07362a] text-white text-xs font-bold rounded-xl transition">
                    Tutup
                </button>
            </div>
        </div>
        <div id="modalPreviewTniContent" class="flex-1 bg-slate-100 overflow-auto flex items-center justify-center p-4 min-h-[65vh]">
        </div>
    </div>
</div>

<script>
    const berkasTniStore = {};

    function formatUkuranTni(bytes) {
        if (bytes < 1024 * 1024) {
            return (bytes / 1024).toFixed(1) + ' KB';
        }
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function previewBerkasTni(input, key, labelDokumen) {
        const box = document.getElementById('preview_box_tni_' + key);
        const thumb = document.getElementById('preview_thumb_tni_' + key);
        const nameEl = document.getElementById('preview_name_tni_' + key);
        const sizeEl = document.getElementById('preview_size_tni_' + key);
        const warnEl = document.getElementById('preview_warn_tni_' + key);

        if (berkasTniStore[key] && berkasTniStore[key].url) {
            URL.revokeObjectURL(berkasTniStore[key].url);
        }

        if (!input.files || !input.files[0]) {
            box.classList.add('hidden');
            delete berkasTniStore[key];
            return;
        }

        if (key === 'kta' || key === 'ktp') {
            document.getElementById('alert_identitas_sktpd').classList.add('hidden');
        }

        const file = input.files[0];
        const objectUrl = URL.createObjectURL(file);
        const isImage = file.type.startsWith('image/');
        const isPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');

        berkasTniStore[key] = {
            url: objectUrl,
            name: file.name,
            label: labelDokumen,
            isImage: isImage,
            isPdf: isPdf
        };

        nameEl.textContent = file.name;
        sizeEl.textContent = (isPdf ? 'Dokumen PDF • ' : 'Gambar • ') + formatUkuranTni(file.size);

        if (file.size > 2 * 1024 * 1024) {
            warnEl.classList.remove('hidden');
        } else {
            warnEl.classList.add('hidden');
        }

        if (isImage) {
            thumb.innerHTML = `
                <div onclick="bukaModalPreviewTni('${key}')" class="cursor-pointer group relative rounded-xl overflow-hidden border border-slate-200 bg-white h-28 flex items-center justify-center">
                    <img src="${objectUrl}" alt="Pratinjau ${file.name}" class="w-full h-full object-cover group-hover:scale-105 transition duration-200">
                    <span class="absolute bottom-1.5 right-1.5 px-2 py-0.5 bg-slate-900/75 text-white text-[10px] font-semibold rounded-md">Klik perbesar</span>
                </div>
            `;
        } else {
            thumb.innerHTML = `
                <div onclick="bukaModalPreviewTni('${key}')" class="cursor-pointer rounded-xl border border-emerald-200 bg-emerald-50/70 hover:bg-emerald-100/70 p-3 flex items-center gap-3 transition">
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

    function bukaModalPreviewTni(key) {
        const data = berkasTniStore[key];
        if (!data) return;

        const modal = document.getElementById('modalPreviewTni');
        const labelEl = document.getElementById('modalPreviewTniLabel');
        const titleEl = document.getElementById('modalPreviewTniTitle');
        const newTabEl = document.getElementById('modalPreviewTniNewTab');
        const contentEl = document.getElementById('modalPreviewTniContent');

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

    function tutupModalPreviewTni() {
        const modal = document.getElementById('modalPreviewTni');
        const contentEl = document.getElementById('modalPreviewTniContent');
        modal.classList.add('hidden');
        contentEl.innerHTML = '';
        document.body.classList.remove('overflow-hidden');
    }

    function hapusBerkasTni(inputId, key) {
        const input = document.getElementById(inputId);
        const box = document.getElementById('preview_box_tni_' + key);
        if (berkasTniStore[key] && berkasTniStore[key].url) {
            URL.revokeObjectURL(berkasTniStore[key].url);
        }
        delete berkasTniStore[key];
        input.value = '';
        box.classList.add('hidden');
    }

    document.getElementById('formSktpd').addEventListener('submit', function (e) {
        const inputKta = document.getElementById('input_tni_kta');
        const inputKtp = document.getElementById('input_tni_ktp');
        const alertBox = document.getElementById('alert_identitas_sktpd');

        const hasKta = inputKta.files && inputKta.files.length > 0;
        const hasKtp = inputKtp.files && inputKtp.files.length > 0;

        if (!hasKta && !hasKtp) {
            e.preventDefault();
            alertBox.classList.remove('hidden');
            alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
        } else {
            alertBox.classList.add('hidden');
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') tutupModalPreviewTni();
    });
</script>
@endsection