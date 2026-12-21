@extends('layouts.main')

@section('content')
<style>
    @media (min-width: 1024px) {
        html, body {
            height: 100%;
            overflow: hidden;
        }
    }
</style>

<div class="min-h-[calc(100vh-4.25rem)] lg:h-[calc(100vh-4.25rem)] lg:overflow-hidden flex flex-col justify-between bg-slate-50">

    <!-- Bagian Hero / Sambutan dengan Gambar di Kanan -->
    <div class="relative flex-1 bg-[#0b4d3c] text-white pt-10 pb-24 lg:py-0 lg:pb-14 overflow-hidden flex items-center">
        
        <!-- Wadah Gambar di Sebelah Kanan -->
        <div class="absolute inset-y-0 right-0 w-full md:w-[55%] z-0">
            <div class="absolute inset-0 bg-gradient-to-r from-[#0b4d3c] via-[#0b4d3c]/66 to-transparent z-10"></div>
            <img src="{{ asset('images/bg-pengadilan.png') }}" alt="Gedung Pengadilan Militer" class="w-full h-full object-cover object-right-bottom opacity-90">
        </div>
        
        <!-- Konten Teks di Sebelah Kiri -->
        <div class="relative z-20 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center">
            <div class="w-full md:w-3/5 lg:w-[55%]">
                <h1 class="text-4xl md:text-5xl font-extrabold mb-3 leading-tight tracking-tight drop-shadow-md">
                    Selamat Datang di<br>
                    <span class="tracking-wide">ELADILMIL</span>
                </h1>
                <p class="text-base md:text-lg text-emerald-100/90 font-medium mb-6 drop-shadow">
                    Elektronik Layanan Pengadilan Militer I-05 Palembang
                </p>

                <!-- Slogan Resmi Pengadilan Militer I-05 Palembang -->
                <div class="border-l-4 border-amber-400 pl-4 pr-5 py-2.5 bg-black/15 backdrop-blur-[2px] rounded-r-xl inline-block">
                    <p class="text-xs md:text-sm font-extrabold uppercase tracking-[0.2em] text-white mb-1">
                        Bersamo Kito <span class="text-amber-300">PACAK</span>
                    </p>
                    <p class="text-xs md:text-sm text-emerald-50/95 tracking-wide font-medium">
                        <span class="text-amber-300 font-extrabold">P</span>rofesional
                        <span class="text-amber-400/70 mx-1.5">&bull;</span>
                        <span class="text-amber-300 font-extrabold">A</span>kuntabel
                        <span class="text-amber-400/70 mx-1.5">&bull;</span>
                        <span class="text-amber-300 font-extrabold">C</span>ermat
                        <span class="text-amber-400/70 mx-1.5">&bull;</span>
                        <span class="text-amber-300 font-extrabold">A</span>kurat
                        <span class="text-amber-400/70 mx-1.5">&bull;</span>
                        <span class="text-amber-300 font-extrabold">K</span>olaboratif
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bagian 3 Kotak Layanan -->
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-14 pb-8 lg:pb-7 relative z-20 shrink-0">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Kotak 1: SKTPD Khusus TNI -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-t-4 border-amber-500 hover:-translate-y-1 transition duration-300 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3.5">
                        <div class="bg-amber-100 text-amber-700 w-11 h-11 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <span class="px-2.5 py-1 bg-amber-100 text-amber-800 text-[10px] font-bold rounded-full uppercase">Khusus Prajurit TNI</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-1.5">Penerbitan SKTPD</h3>
                    <p class="text-xs text-gray-500 leading-relaxed mb-4">Surat Keterangan Tidak Pernah Dipidana khusus prajurit TNI melalui Kepaniteraan.</p>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <a href="{{ route('tni.form') }}" class="inline-flex items-center text-amber-700 font-semibold text-sm hover:underline">
                        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Buat Pengajuan
                    </a>
                    <a href="{{ route('register', ['jalur' => 'tni']) }}" class="text-[11px] font-bold text-slate-500 hover:text-[#0b4d3c]">
                        Daftar TNI &rarr;
                    </a>
                </div>
            </div>

            <!-- Kotak 2: Magang -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-t-4 border-green-600 hover:-translate-y-1 transition duration-300 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3.5">
                        <div class="bg-green-100 text-[#0b4d3c] w-11 h-11 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <span class="px-2.5 py-1 bg-slate-100 text-slate-600 text-[10px] font-bold rounded-full uppercase">Mahasiswa / Siswa</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-1.5">Magang / Praktik Kerja</h3>
                    <p class="text-xs text-gray-500 leading-relaxed mb-4">Pengajuan kegiatan magang atau kerja praktik di lingkungan Pengadilan Militer I-05 Palembang.</p>
                </div>
                <a href="{{ route('pemohon.buat-form', 'magang') }}" class="inline-flex items-center text-[#0b4d3c] font-semibold text-sm hover:underline">
                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Buat Pengajuan
                </a>
            </div>

            <!-- Kotak 3: Penelitian -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-t-4 border-blue-600 hover:-translate-y-1 transition duration-300 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-3.5">
                        <div class="bg-blue-100 text-blue-600 w-11 h-11 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <span class="px-2.5 py-1 bg-slate-100 text-slate-600 text-[10px] font-bold rounded-full uppercase">Akademik</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-1.5">Penelitian / Riset</h3>
                    <p class="text-xs text-gray-500 leading-relaxed mb-4">Pengajuan izin penelitian atau pengambilan data untuk keperluan skripsi, tesis, maupun disertasi.</p>
                </div>
                <a href="{{ route('pemohon.buat-form', 'penelitian') }}" class="inline-flex items-center text-blue-600 font-semibold text-sm hover:underline">
                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Buat Pengajuan
                </a>
            </div>

        </div>
    </div>

</div>
@endsection