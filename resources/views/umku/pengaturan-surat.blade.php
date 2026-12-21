@extends('layouts.umku')

@section('title', 'Pengaturan Kop, Nama Pengadilan & TTD Surat - UMKU')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div>
        <a href="{{ route('umku.dashboard') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-slate-800 transition-colors">
            &larr; Kembali ke Dashboard UMKU
        </a>
    </div>

    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
        <span class="inline-flex px-3 py-1 bg-emerald-50 text-[#0b4d3c] text-xs font-bold rounded-lg uppercase tracking-wider mb-2">
            Pengaturan Surat Balasan Otomatis
        </span>
        <h1 class="text-2xl font-extrabold text-slate-900">Identitas Pengadilan, Logo Kop, Pejabat TTD & Cap</h1>
        <p class="text-xs text-slate-500 mt-1">Ubah data di bawah ini apabila terjadi pergantian pejabat penandatangan, pergantian spesimen TTD/cap, perubahan logo kop, maupun perubahan nama/kode pengadilan.</p>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-sm font-bold">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-2xl text-xs space-y-1">
            @foreach($errors->all() as $error)
                <p>• {{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('umku.pengaturan-surat.simpan') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] space-y-6">
        @csrf

        <!-- 1. Identitas Pengadilan & Kop Surat -->
        <div class="space-y-4">
            <h2 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider border-b border-slate-100 pb-2">1. Nama Pengadilan & Identitas Kop Surat</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Pengadilan Militer Tinggi (Baris Kop Atas) *</label>
                    <input type="text" name="nama_dilmilti" value="{{ old('nama_dilmilti', $pengaturan->nama_dilmilti) }}" required
                        placeholder="Contoh: PENGADILAN MILITER TINGGI I MEDAN"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Pengadilan di Kop (Huruf Kapital) *</label>
                    <input type="text" name="nama_satker" value="{{ old('nama_satker', $pengaturan->nama_satker) }}" required
                        placeholder="Contoh: PENGADILAN MILITER I-05 PALEMBANG"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Pengadilan di Isi Surat *</label>
                    <input type="text" name="nama_satker_surat" value="{{ old('nama_satker_surat', $pengaturan->nama_satker_surat) }}" required
                        placeholder="Contoh: Pengadilan Militer I-05 Palembang"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kode Nomor Surat Satker *</label>
                    <input type="text" name="kode_surat_satker" value="{{ old('kode_surat_satker', $pengaturan->kode_surat_satker) }}" required
                        placeholder="Contoh: KPM.W1-Mil 05"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kota Tanggal Surat *</label>
                    <input type="text" name="kota_surat" value="{{ old('kota_surat', $pengaturan->kota_surat) }}" required
                        placeholder="Contoh: Palembang"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Alamat Lengkap Pengadilan *</label>
                    <input type="text" name="alamat_satker" value="{{ old('alamat_satker', $pengaturan->alamat_satker) }}" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Telp / Fax</label>
                    <input type="text" name="telepon_satker" value="{{ old('telepon_satker', $pengaturan->telepon_satker) }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Email Resmi</label>
                    <input type="text" name="email_satker" value="{{ old('email_satker', $pengaturan->email_satker) }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Website</label>
                    <input type="text" name="website_satker" value="{{ old('website_satker', $pengaturan->website_satker) }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>
        </div>

        <!-- 2. Pejabat Penandatangan Surat -->
        <div class="space-y-4 pt-2 border-t border-slate-100">
            <h2 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider pb-1">2. Pejabat Penandatangan Surat</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Jabatan Penandatangan *</label>
                    <input type="text" name="jabatan" value="{{ old('jabatan', $pengaturan->jabatan) }}" required
                        placeholder="Contoh: Kepala Pengadilan Militer I-05 Palembang atau Plh. Kepala Pengadilan Militer I-05 Palembang"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Pangkat / Korps</label>
                    <input type="text" name="pangkat_korps" value="{{ old('pangkat_korps', $pengaturan->pangkat_korps) }}"
                        placeholder="Contoh: Mayor Laut (H)"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Pejabat *</label>
                    <input type="text" name="nama_pejabat" value="{{ old('nama_pejabat', $pengaturan->nama_pejabat) }}" required
                        placeholder="Contoh: Hendi Rosadi"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">NRP (Opsional — Kosongkan jika tidak ditampilkan)</label>
                    <input type="text" name="nrp" value="{{ old('nrp', $pengaturan->nrp) }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>
        </div>

        <!-- 3. Upload Logo Kop, TTD & Cap -->
        <div class="space-y-4 pt-2 border-t border-slate-100">
            <h2 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider pb-1">3. Upload / Ganti Logo Kop, TTD & Cap Dinas</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Logo Kop -->
                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200 space-y-3">
                    <h3 class="text-xs font-extrabold text-slate-800 uppercase">Logo Kop Surat</h3>
                    <div class="h-28 bg-white rounded-xl border border-dashed border-slate-300 flex items-center justify-center p-2 overflow-hidden">
                        <img id="img_preview_logo" src="{{ $pengaturan->file_logo ? asset('storage/' . $pengaturan->file_logo) : '' }}"
                             class="max-h-20 object-contain {{ $pengaturan->file_logo ? '' : 'hidden' }}">
                        <span id="empty_logo" class="text-[11px] text-slate-400 text-center {{ $pengaturan->file_logo ? 'hidden' : '' }}">Belum ada logo</span>
                    </div>
                    <input type="file" name="file_logo" accept=".png,.jpg,.jpeg" onchange="previewSpesimen(this, 'img_preview_logo', 'empty_logo')"
                        class="w-full text-[11px] text-slate-500 file:mr-2 file:py-1.5 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-[#0b4d3c] file:text-white cursor-pointer">
                    @if($pengaturan->file_logo)
                        <label class="inline-flex items-center gap-1.5 text-[11px] text-red-600 font-semibold cursor-pointer">
                            <input type="checkbox" name="hapus_logo" value="1" class="rounded border-slate-300 text-red-600"> Hapus logo saat ini
                        </label>
                    @endif
                </div>

                <!-- TTD Pejabat -->
                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200 space-y-3">
                    <h3 class="text-xs font-extrabold text-slate-800 uppercase">Tanda Tangan (PNG)</h3>
                    <div class="h-28 bg-white rounded-xl border border-dashed border-slate-300 flex items-center justify-center p-2 overflow-hidden">
                        <img id="img_preview_ttd" src="{{ $pengaturan->file_ttd ? asset('storage/' . $pengaturan->file_ttd) : '' }}"
                             class="max-h-20 object-contain {{ $pengaturan->file_ttd ? '' : 'hidden' }}">
                        <span id="empty_ttd" class="text-[11px] text-slate-400 text-center {{ $pengaturan->file_ttd ? 'hidden' : '' }}">Belum ada TTD</span>
                    </div>
                    <input type="file" name="file_ttd" accept=".png,.jpg,.jpeg" onchange="previewSpesimen(this, 'img_preview_ttd', 'empty_ttd')"
                        class="w-full text-[11px] text-slate-500 file:mr-2 file:py-1.5 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-[#0b4d3c] file:text-white cursor-pointer">
                    @if($pengaturan->file_ttd)
                        <label class="inline-flex items-center gap-1.5 text-[11px] text-red-600 font-semibold cursor-pointer">
                            <input type="checkbox" name="hapus_ttd" value="1" class="rounded border-slate-300 text-red-600"> Hapus TTD saat ini
                        </label>
                    @endif
                </div>

                <!-- Cap Dinas -->
                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200 space-y-3">
                    <h3 class="text-xs font-extrabold text-slate-800 uppercase">Cap / Stempel (PNG)</h3>
                    <div class="h-28 bg-white rounded-xl border border-dashed border-slate-300 flex items-center justify-center p-2 overflow-hidden">
                        <img id="img_preview_cap" src="{{ $pengaturan->file_cap ? asset('storage/' . $pengaturan->file_cap) : '' }}"
                             class="max-h-20 object-contain {{ $pengaturan->file_cap ? '' : 'hidden' }}">
                        <span id="empty_cap" class="text-[11px] text-slate-400 text-center {{ $pengaturan->file_cap ? 'hidden' : '' }}">Belum ada Cap</span>
                    </div>
                    <input type="file" name="file_cap" accept=".png,.jpg,.jpeg" onchange="previewSpesimen(this, 'img_preview_cap', 'empty_cap')"
                        class="w-full text-[11px] text-slate-500 file:mr-2 file:py-1.5 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-[#0b4d3c] file:text-white cursor-pointer">
                    @if($pengaturan->file_cap)
                        <label class="inline-flex items-center gap-1.5 text-[11px] text-red-600 font-semibold cursor-pointer">
                            <input type="checkbox" name="hapus_cap" value="1" class="rounded border-slate-300 text-red-600"> Hapus Cap saat ini
                        </label>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex justify-end pt-3 border-t border-slate-100">
            <button type="submit" class="px-7 py-3 bg-[#0b4d3c] hover:bg-[#07362a] text-white text-xs font-bold rounded-xl shadow-sm transition">
                Simpan Pengaturan Surat
            </button>
        </div>
    </form>
</div>

<script>
    function previewSpesimen(input, imgId, emptyId) {
        const img = document.getElementById(imgId);
        const empty = document.getElementById(emptyId);
        if (input.files && input.files[0]) {
            img.src = URL.createObjectURL(input.files[0]);
            img.classList.remove('hidden');
            empty.classList.add('hidden');
        }
    }
</script>
@endsection