@extends('layouts.pemohon')

@section('title', 'Pilih Jenis Layanan - ELADILMIL')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">
    
    <!-- Banner Sambutan Utama (Konsisten dengan Dashboard) -->
    <div class="bg-white rounded-3xl p-8 md:p-10 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex flex-col md:flex-row justify-between items-start md:items-center gap-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-slate-50 rounded-bl-full pointer-events-none -z-0"></div>
        
        <div class="relative z-10 space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-emerald-50 border border-emerald-100 text-[#0b4d3c] text-xs font-bold rounded-lg uppercase tracking-wider">
                <span class="w-1.5 h-1.5 rounded-full bg-[#0b4d3c]"></span>
                Portal Permohonan Elektronik
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                Pilih Jenis Layanan
            </h1>
            <p class="text-sm text-slate-500 font-medium max-w-xl leading-relaxed">
                Pilih kategori permohonan layanan hukum yang sesuai dengan keperluan Anda di Pengadilan Militer I-05 Palembang.
            </p>
        </div>
    </div>

    <!-- Grid Pilihan Layanan -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <!-- Layanan 1: Magang -->
        <div class="group bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] hover:shadow-lg hover:border-[#0b4d3c]/30 transition-all duration-300 flex flex-col justify-between relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-slate-50 rounded-bl-full pointer-events-none -z-0 group-hover:bg-emerald-50/50 transition-colors"></div>
            
            <div class="relative z-10">
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 border border-emerald-100 text-[#0b4d3c] flex items-center justify-center font-bold mb-6 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-[#0b4d3c] transition-colors">Magang / Praktik Kerja</h3>
                <p class="text-sm text-slate-500 leading-relaxed">Pengajuan permohonan kegiatan magang, prakerin, atau kerja praktik bagi siswa sekolah menengah dan mahasiswa.</p>
            </div>

            <div class="relative z-10 mt-8 pt-6 border-t border-slate-100 flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-400">Estimasi proses: 3 hari kerja</span>
                <a href="{{ route('pemohon.buat-form', 'magang') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#0b4d3c] text-white text-xs font-bold rounded-xl hover:bg-[#083a2d] transition-all shadow-sm">
                    <span>Mulai Ajukan</span>
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
        </div>

        <!-- Layanan 2: Penelitian -->
        <div class="group bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] hover:shadow-lg hover:border-[#0b4d3c]/30 transition-all duration-300 flex flex-col justify-between relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-slate-50 rounded-bl-full pointer-events-none -z-0 group-hover:bg-emerald-50/50 transition-colors"></div>

            <div class="relative z-10">
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 border border-emerald-100 text-[#0b4d3c] flex items-center justify-center font-bold mb-6 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-[#0b4d3c] transition-colors">Penelitian / Riset Akademik</h3>
                <p class="text-sm text-slate-500 leading-relaxed">Pengajuan izin riset atau pengambilan data instansi untuk keperluan penyusunan tugas akhir, skripsi, tesis, maupun jurnal.</p>
            </div>

            <div class="relative z-10 mt-8 pt-6 border-t border-slate-100 flex items-center justify-between">
                <span class="text-xs font-semibold text-slate-400">Estimasi proses: 3 hari kerja</span>
                <a href="{{ route('pemohon.buat-form', 'penelitian') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#0b4d3c] text-white text-xs font-bold rounded-xl hover:bg-[#083a2d] transition-all shadow-sm">
                    <span>Mulai Ajukan</span>
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
        </div>

    </div>
</div>
@endsection