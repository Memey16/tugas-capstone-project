@extends('layouts.pemohon')

@section('title', 'Profil Saya - ELADILMIL')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    
    <!-- Kartu Profil Utama -->
    <div class="bg-white rounded-3xl shadow-[0_10px_40px_rgba(0,0,0,0.03)] border border-slate-100 p-8 md:p-10 relative overflow-hidden">
        
        <!-- Aksen Dekoratif Halus di Sudut Kartu -->
        <div class="absolute -right-16 -top-16 w-48 h-48 bg-emerald-50 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Bagian Header Profil -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 pb-8 border-b border-slate-100 relative z-10">
            <div class="flex items-center gap-5">
                <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-emerald-50 to-emerald-100 border border-emerald-200/60 flex items-center justify-center text-[#0b4d3c] text-3xl font-extrabold shadow-inner">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div>
                    <h2 class="text-2xl font-black text-slate-800 tracking-tight">{{ Auth::user()->name }}</h2>
                    <p class="text-sm text-slate-500 font-medium mt-0.5">{{ Auth::user()->email }}</p>
                </div>
            </div>
            
            <!-- Tombol Ubah Profil -->
            <a href="{{ route('profile.edit') }}" class="inline-flex justify-center items-center gap-2 px-6 py-3 bg-[#0b4d3c] text-white text-sm font-bold rounded-2xl hover:bg-[#083a2d] shadow-lg shadow-emerald-900/15 hover:-translate-y-0.5 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                Ubah Profil
            </a>
        </div>

        <!-- Detail Data (Grid 2 Kolom dengan Kotak Pembungkus Halus) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-8 relative z-10">
            
            <!-- Informasi Akun -->
            <div class="bg-slate-50/70 p-6 rounded-2xl border border-slate-100 space-y-5">
                <h3 class="text-xs font-extrabold text-slate-400 uppercase tracking-wider mb-2 flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Informasi Akun
                </h3>
                
                <div>
                    <p class="text-xs text-slate-400 font-medium mb-1">Nama Lengkap</p>
                    <p class="text-sm font-bold text-slate-800">{{ Auth::user()->name }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-medium mb-1">Alamat Email</p>
                    <p class="text-sm font-bold text-slate-800">{{ Auth::user()->email }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-medium mb-1">Nomor Telepon / WhatsApp</p>
                    <p class="text-sm font-bold text-slate-800">{{ Auth::user()->nomor_telepon ?? '-' }}</p>
                </div>
            </div>

            <!-- Data Identitas & Instansi -->
            <div class="bg-slate-50/70 p-6 rounded-2xl border border-slate-100 space-y-5">
                <h3 class="text-xs font-extrabold text-slate-400 uppercase tracking-wider mb-2 flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    Data Identitas & Instansi
                </h3>
                
                <div>
                    <p class="text-xs text-slate-400 font-medium mb-1">Nomor Identitas (KTP / Kartu Pelajar)</p>
                    <p class="text-sm font-bold text-slate-800">{{ Auth::user()->nomor_identitas ?? 'Belum diisi' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-medium mb-1">Asal Instansi / Universitas</p>
                    <p class="text-sm font-bold text-slate-800">{{ Auth::user()->asal_instansi ?? 'Belum diisi' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-400 font-medium mb-1">Program Studi / Jurusan</p>
                    <p class="text-sm font-bold text-slate-800">{{ Auth::user()->program_studi ?? 'Belum diisi' }}</p>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection