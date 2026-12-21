@extends('layouts.panitera')

@section('title', 'Kelola Salinan Putusan - Kepaniteraan')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    <!-- Header -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
        <span class="inline-flex px-3 py-1 bg-purple-50 text-purple-700 border border-purple-200 text-xs font-bold rounded-lg uppercase tracking-wider mb-2">
            Arsip Putusan Kepaniteraan
        </span>
        <h1 class="text-xl font-extrabold text-slate-900">Kelola Layanan Salinan Putusan</h1>
        <p class="text-sm text-slate-500 mt-1">Tindak lanjuti permintaan pengadaan salinan putusan dan unggah dokumen PDF resmi.</p>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-sm font-bold">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-2xl text-sm space-y-1">
            <p class="font-bold">Gagal menyimpan data:</p>
            <ul class="list-disc list-inside text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- 1. DAFTAR PERMINTAAN PENGADAAN SALINAN PUTUSAN -->
    <div class="bg-white rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex flex-wrap justify-between items-center gap-3">
            <div>
                <h2 class="font-extrabold text-slate-900 text-base">Permintaan Pengadaan Salinan Putusan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Nomor perkara yang diminta pengunjung untuk segera diunggah salinan putusannya.</p>
            </div>
            @php
                $jumlahMenunggu = $permohonans->where('status', 'menunggu')->count();
            @endphp
            <span class="px-3 py-1.5 rounded-full text-xs font-bold {{ $jumlahMenunggu > 0 ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-slate-100 text-slate-600' }}">
                {{ $jumlahMenunggu }} Permintaan Menunggu
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-4 px-6">Nomor Perkara</th>
                        <th class="py-4 px-6">Waktu Permintaan</th>
                        <th class="py-4 px-6">Status & Keterangan</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-sm font-medium">
                    @forelse($permohonans as $req)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-4 px-6 font-extrabold text-slate-900">{{ $req->nomor_perkara }}</td>
                            <td class="py-4 px-6 text-xs text-slate-500">{{ $req->created_at->format('d M Y, H:i') }} WIB</td>
                            <td class="py-4 px-6">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-bold uppercase border
                                    {{ $req->status == 'tersedia' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($req->status == 'ditolak' ? 'bg-red-50 text-red-600 border-red-100' : 'bg-amber-50 text-amber-700 border-amber-200') }}">
                                    {{ ucfirst($req->status) }}
                                </span>
                                @if($req->catatan_panitera)
                                    <span class="block mt-1 text-xs text-slate-500">{{ $req->catatan_panitera }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex flex-wrap justify-end items-center gap-2">
                                    @if($req->status === 'menunggu')
                                        <button type="button"
                                            onclick="isiFormUnggah('{{ addslashes($req->nomor_perkara) }}')"
                                            class="px-3 py-1.5 bg-[#0b4d3c] hover:bg-[#07362a] text-white text-xs font-bold rounded-lg transition-all shadow-sm">
                                            Isi ke Form Unggah
                                        </button>

                                        <form action="{{ route('panitera.permohonan-salinan.tolak', $req->id) }}" method="POST" class="inline-flex items-center gap-1" onsubmit="const alasan = prompt('Masukkan keterangan (misal: Perkara masih dalam proses banding / nomor perkara tidak terdaftar):'); if(!alasan) return false; this.querySelector('input[name=catatan_panitera]').value = alasan;">
                                            @csrf
                                            <input type="hidden" name="catatan_panitera" value="">
                                            <button type="submit" class="px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-xs font-bold rounded-lg transition-all">
                                                Beri Keterangan
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('panitera.permohonan-salinan.destroy', $req->id) }}" method="POST" onsubmit="return confirm('Hapus permintaan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 bg-red-50 hover:bg-red-600 hover:text-white text-red-600 text-xs font-bold rounded-lg transition-all">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-slate-400 text-xs">
                                Belum ada permintaan pengadaan salinan putusan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 2. FORM UNGGAH SALINAN PUTUSAN BARU -->
    <form id="form-unggah-salinan" action="{{ route('panitera.salinan.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] space-y-5">
        @csrf
        <h2 class="text-base font-extrabold text-slate-900 border-b border-slate-100 pb-3">Unggah Salinan Putusan Baru</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Nomor Perkara *</label>
                <input type="text" id="input_nomor_perkara" name="nomor_perkara" value="{{ old('nomor_perkara') }}" required placeholder="Contoh: 12-K/PM.I-05/AD/III/2026" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-medium focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c]">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Nama Terdakwa *</label>
                <input type="text" id="input_nama_terdakwa" name="nama_terdakwa" value="{{ old('nama_terdakwa') }}" required placeholder="Nama lengkap terdakwa" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-medium focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c]">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Pangkat / Korps / NRP</label>
                <input type="text" name="pangkat_nrp" value="{{ old('pangkat_nrp') }}" placeholder="Contoh: Serda Inf / 21190012340598" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-medium focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c]">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Tanggal Putusan</label>
                <input type="date" name="tanggal_putusan" value="{{ old('tanggal_putusan') }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-medium focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c]">
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">Keterangan / Amar Singkat (Opsional)</label>
                <input type="text" name="amar_singkat" value="{{ old('amar_singkat') }}" placeholder="Contoh: Salinan Putusan Pidana Militer Tingkat Pertama" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-medium focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c]">
            </div>

            <div class="md:col-span-2 p-4 bg-slate-50 rounded-2xl border border-slate-200/70">
                <label class="block text-xs font-bold text-slate-800 uppercase mb-1">File Dokumen Salinan Putusan (PDF, Maks. 5 MB) *</label>
                <input type="file" name="file_salinan" accept=".pdf" required class="w-full text-xs text-slate-600 mt-2 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#0b4d3c] file:text-white hover:file:bg-[#07362a] cursor-pointer">
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-7 py-3 bg-[#0b4d3c] hover:bg-[#07362a] text-white text-xs font-bold rounded-xl transition-all shadow-sm">
                Simpan & Publikasikan
            </button>
        </div>
    </form>

    <!-- 3. TABEL DAFTAR SALINAN PUTUSAN TERPUBLIKASI -->
    <div class="bg-white rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <h3 class="font-extrabold text-slate-900 text-base">Daftar Salinan Putusan Terpublikasi</h3>
            <form method="GET" action="{{ route('panitera.salinan') }}" class="flex gap-2 w-full sm:w-auto">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari no. perkara / nama..." class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-medium w-full sm:w-64">
                <button type="submit" class="px-4 py-2 bg-[#0b4d3c] text-white text-xs font-bold rounded-xl">Cari</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-4 px-6">Nomor Perkara</th>
                        <th class="py-4 px-6">Terdakwa</th>
                        <th class="py-4 px-6">Tgl Putusan</th>
                        <th class="py-4 px-6">Diunduh</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-sm font-medium">
                    @forelse($salinans as $item)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-4 px-6 font-bold text-slate-900">{{ $item->nomor_perkara }}</td>
                            <td class="py-4 px-6">
                                <span class="block font-bold text-slate-800">{{ $item->nama_terdakwa }}</span>
                                <span class="block text-xs text-slate-400">{{ $item->pangkat_nrp ?? '-' }}</span>
                            </td>
                            <td class="py-4 px-6 text-slate-600">{{ $item->tanggal_putusan ? $item->tanggal_putusan->format('d M Y') : '-' }}</td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 bg-slate-100 text-slate-700 text-xs font-bold rounded-lg">{{ $item->jumlah_unduhan }}x</span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ asset('storage/' . $item->file_salinan) }}" target="_blank" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg">
                                        Lihat PDF
                                    </a>
                                    <form action="{{ route('panitera.salinan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus salinan putusan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 bg-red-50 hover:bg-red-600 hover:text-white text-red-600 text-xs font-bold rounded-lg transition-all">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-400 text-sm">
                                Belum ada dokumen salinan putusan yang diunggah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
    function isiFormUnggah(nomorPerkara) {
        const inputNomor = document.getElementById('input_nomor_perkara');
        const inputNama = document.getElementById('input_nama_terdakwa');
        const formEl = document.getElementById('form-unggah-salinan');

        if (inputNomor) inputNomor.value = nomorPerkara;
        if (formEl) {
            formEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
            if (inputNama) inputNama.focus();
        }
    }
</script>
@endsection