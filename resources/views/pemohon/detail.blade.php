@extends('layouts.pemohon')

@section('title', 'Detail Pengajuan - ELADILMIL')

@section('content')
<div class="max-w-5xl mx-auto space-y-8">
    
    <!-- Tombol Kembali -->
    <div>
        <a href="{{ route('pemohon.riwayat') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-slate-800 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Riwayat Pengajuan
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

    <!-- Informasi Detail Permohonan -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] space-y-6">
        <div class="flex justify-between items-start border-b border-slate-100 pb-6">
            <div>
                <span class="inline-flex px-3 py-1 bg-emerald-50 text-[#0b4d3c] text-xs font-bold rounded-lg uppercase tracking-wider mb-2">
                    Kode Permohonan {{ $pengajuan->kode_pengajuan ? ' - ' . $pengajuan->kode_pengajuan : '#' . str_pad($pengajuan->id, 4, '0', STR_PAD_LEFT) }}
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

        <!-- Grid Data Pemohon & Jadwal -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="space-y-1 bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wide">Nama Lengkap</p>
                <p class="text-sm font-extrabold text-slate-800">{{ $pengajuan->nama ?? $pengajuan->user->name }}</p>
            </div>
            <div class="space-y-1 bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wide">No. Telepon / WhatsApp</p>
                <p class="text-sm font-extrabold text-slate-800">{{ $pengajuan->nomor_telepon ?? '-' }}</p>
            </div>
            <div class="space-y-1 bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wide">Asal Instansi / Universitas</p>
                <p class="text-sm font-extrabold text-slate-800">{{ $pengajuan->asal_instansi ?? '-' }}</p>
            </div>
            <div class="space-y-1 bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wide">Program Studi / Jurusan</p>
                <p class="text-sm font-extrabold text-slate-800">{{ $pengajuan->program_studi ?? '-' }}</p>
            </div>
            
            <!-- Jadwal Pelaksanaan Kegiatan (Tervalidasi) -->
            <div class="space-y-1 bg-emerald-50/50 p-4 rounded-2xl border border-emerald-100 md:col-span-2">
                <p class="text-[10px] font-bold text-emerald-700 uppercase tracking-wide">Jadwal Pelaksanaan Kegiatan (Tervalidasi)</p>
                <p class="text-sm font-extrabold text-[#0b4d3c]">
                    {{ \Carbon\Carbon::parse($pengajuan->tanggal_mulai)->translatedFormat('d M Y') }} 
                    @if($pengajuan->tanggal_selesai)
                        - {{ \Carbon\Carbon::parse($pengajuan->tanggal_selesai)->translatedFormat('d M Y') }}
                    @endif
                </p>
                <p class="text-[11px] text-slate-500 mt-0.5">Jadwal di atas adalah waktu pelaksanaan resmi yang telah dikonfirmasi atau disesuaikan oleh pihak Pengadilan Militer.</p>
            </div>
        </div>

        <!-- Catatan / Keterangan Khusus dari Petugas UMKU -->
        @if($pengajuan->catatan)
            <div class="p-5 rounded-2xl border {{ $pengajuan->status === 'perbaikan' ? 'bg-amber-50 border-amber-200 text-amber-900' : ($pengajuan->status === 'ditolak' ? 'bg-red-50 border-red-200 text-red-900' : 'bg-blue-50 border-blue-200 text-blue-900') }}">
                <h4 class="text-xs font-extrabold uppercase tracking-wider mb-1">Catatan / Keterangan dari Petugas UMKU:</h4>
                <p class="text-sm font-medium leading-relaxed">{{ $pengajuan->catatan }}</p>
            </div>
        @endif

        <!-- FORM UPLOAD ULANG BERKAS (MUNCUL KHUSUS KETIKA STATUS PERBAIKAN) -->
        @if($pengajuan->status === 'perbaikan')
        <div class="bg-amber-50/60 rounded-3xl p-8 border border-amber-200 space-y-6">
            <div class="flex items-center gap-3 pb-4 border-b border-amber-200/60">
                <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-amber-900">Formulir Perbaikan & Unggah Ulang Berkas</h3>
                    <p class="text-xs text-amber-700">Silakan unggah ulang dokumen yang diminta oleh petugas pada catatan di atas.</p>
                </div>
            </div>

            <form action="{{ route('pemohon.perbarui-berkas', $pengajuan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    
                    <!-- Ganti Surat Pengantar -->
                    <div class="bg-white p-4 rounded-2xl border border-amber-100 space-y-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase">Ganti Surat Pengantar (PDF)</label>
                        <input type="file" name="file_surat" accept=".pdf" class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#0b4d3c] file:text-white cursor-pointer">
                    </div>

                    <!-- Ganti KTP -->
                    <div class="bg-white p-4 rounded-2xl border border-amber-100 space-y-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase">Ganti KTP / Identitas</label>
                        <input type="file" name="file_ktp" accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#0b4d3c] file:text-white cursor-pointer">
                    </div>

                    <!-- Ganti Foto -->
                    <div class="bg-white p-4 rounded-2xl border border-amber-100 space-y-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase">Ganti Pas Foto</label>
                        <input type="file" name="file_foto" accept=".jpg,.jpeg,.png" class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#0b4d3c] file:text-white cursor-pointer">
                    </div>

                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 bg-[#0b4d3c] hover:bg-[#07362a] text-white text-xs font-bold rounded-xl transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>Kirim Berkas Perbaikan</span>
                    </button>
                </div>
            </form>
        </div>
        @endif

        <!-- Jika Status Selesai (Unduh Surat Balasan) -->
        @if($pengajuan->status === 'selesai' && $pengajuan->surat_balasan)
            <div class="p-6 bg-emerald-50 border border-emerald-200 rounded-3xl space-y-4">
                <div>
                    <h4 class="text-sm font-extrabold text-emerald-900">Permohonan Telah Disetujui & Selesai</h4>
                    <p class="text-xs text-emerald-700 mt-0.5">Surat balasan resmi Pengadilan Militer I-05 Palembang telah diterbitkan.</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ asset('storage/' . $pengajuan->surat_balasan) }}" target="_blank" class="px-4 py-2.5 bg-white border border-emerald-200 text-emerald-800 rounded-xl text-xs font-bold hover:bg-emerald-100 transition-all shadow-sm">
                        Lihat Surat Balasan
                    </a>
                    <a href="{{ asset('storage/' . $pengajuan->surat_balasan) }}" download class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm">
                        Unduh Surat Balasan PDF
                    </a>
                </div>
            </div>
        @endif

        <!-- Berkas Persyaratan -->
        <div class="space-y-4 pt-2">
            <h3 class="font-extrabold text-slate-900 text-sm">Dokumen Persyaratan yang Diunggah:</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                
                <div class="p-4 bg-slate-50 border border-slate-200/60 rounded-2xl flex flex-col justify-between">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-red-50 text-red-600 flex items-center justify-center font-bold text-xs">PDF</div>
                        <p class="text-sm font-bold text-slate-800">Surat Pengantar</p>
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

                <div class="p-4 bg-slate-50 border border-slate-200/60 rounded-2xl flex flex-col justify-between">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">DOC</div>
                        <p class="text-sm font-bold text-slate-800">Identitas KTP</p>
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

                <div class="p-4 bg-slate-50 border border-slate-200/60 rounded-2xl flex flex-col justify-between">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-xs">IMG</div>
                        <p class="text-sm font-bold text-slate-800">Pas Foto</p>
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

        <!-- Tombol Batalkan / Hapus Pengajuan (Hanya jika belum diproses) -->
        @if(in_array($pengajuan->status, ['menunggu', 'perbaikan', 'ditolak']))
            <div class="pt-6 border-t border-slate-100 flex justify-between items-center">
                <p class="text-xs text-slate-400">Anda dapat membatalkan pengajuan ini jika belum mulai diproses oleh petugas.</p>
                <form action="{{ route('pemohon.destroy', $pengajuan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan dan menghapus pengajuan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2.5 bg-red-50 hover:bg-red-600 hover:text-white text-red-600 border border-red-200 rounded-xl text-xs font-bold transition-all shadow-sm">
                        Batalkan & Hapus Pengajuan
                    </button>
                </form>
            </div>
        @endif
    </div>

</div>
@endsection