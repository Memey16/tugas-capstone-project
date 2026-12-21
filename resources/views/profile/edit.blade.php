@extends('layouts.pemohon')

@section('title', 'Profil Saya - ELADILMIL')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
    
    <!-- Header Halaman -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="space-y-1">
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-emerald-50 border border-emerald-100 text-[#0b4d3c] text-xs font-bold rounded-lg uppercase tracking-wider">
                <span class="w-1.5 h-1.5 rounded-full bg-[#0b4d3c]"></span>
                Pengaturan Akun
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                Profil & Identitas Pemohon
            </h1>
            <p class="text-sm text-slate-500 font-medium">
                Kelola informasi akun, nomor WhatsApp, serta asal instansi akademik Anda.
            </p>
        </div>
        <div class="w-16 h-16 rounded-2xl bg-emerald-100 text-[#0b4d3c] font-extrabold text-2xl flex items-center justify-center shrink-0 shadow-inner">
            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
        </div>
    </div>

    @if (session('status') === 'profile-updated')
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-sm font-bold flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            Profil berhasil diperbarui dan disimpan ke sistem!
        </div>
    @endif

    <!-- Form Edit Profil & Identitas -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
        <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
            @csrf
            @method('patch')

            <h3 class="text-base font-extrabold text-slate-900 pb-2 border-b border-slate-100">Informasi Personal & Instansi</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nama Lengkap -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c]">
                    @error('name') <p class="text-xs text-red-500 font-bold">{{ $message }}</p> @enderror
                </div>

                <!-- Email -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c]">
                    @error('email') <p class="text-xs text-red-500 font-bold">{{ $message }}</p> @enderror
                </div>

                <!-- Nomor Telepon / WhatsApp -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase">Nomor Telepon / WhatsApp</label>
                    <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon', $user->nomor_telepon) }}" placeholder="Contoh: 081234567890" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c]">
                    @error('nomor_telepon') <p class="text-xs text-red-500 font-bold">{{ $message }}</p> @enderror
                </div>

                <!-- Asal Instansi -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase">Asal Instansi / Universitas</label>
                    <input type="text" name="asal_instansi" value="{{ old('asal_instansi', $user->asal_instansi) }}" placeholder="Contoh: UIN Raden Fatah" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c]">
                    @error('asal_instansi') <p class="text-xs text-red-500 font-bold">{{ $message }}</p> @enderror
                </div>

                <!-- Nomor Identitas (KTP / Kartu Pelajar) -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase">Nomor Identitas (KTP / Kartu Pelajar)</label>
                    <input type="text" name="nomor_identitas" value="{{ old('nomor_identitas', $user->nomor_identitas) }}" placeholder="Contoh: 167117**********" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c]">
                    @error('nomor_identitas') <p class="text-xs text-red-500 font-bold">{{ $message }}</p> @enderror
                </div>

                <!-- Program Studi / Jurusan -->
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase">Program Studi / Jurusan</label>
                    <input type="text" name="program_studi" value="{{ old('program_studi', $user->program_studi) }}" placeholder="Contoh: Sistem Informasi" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c]">
                    @error('program_studi') <p class="text-xs text-red-500 font-bold">{{ $message }}</p> @enderror
                </div>
                
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="px-6 py-3 bg-[#0b4d3c] hover:bg-[#07362a] text-white text-xs font-bold rounded-xl transition-all shadow-sm">
                    Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </div>

    <!-- Form Update Password -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
        <form method="post" action="{{ route('password.update') }}" class="space-y-6">
            @csrf
            @method('put')

            <h3 class="text-base font-extrabold text-slate-900 pb-2 border-b border-slate-100">Keamanan & Ubah Password</h3>

            @if (session('status') === 'password-updated')
                <div class="p-3 bg-emerald-50 text-emerald-700 rounded-xl text-xs font-bold">Password berhasil diperbarui!</div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase">Password Saat Ini</label>
                    <input type="password" name="current_password" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:border-[#0b4d3c]">
                    @error('current_password', 'updatePassword') <p class="text-xs text-red-500 font-bold">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase">Password Baru</label>
                    <input type="password" name="password" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:border-[#0b4d3c]">
                    @error('password', 'updatePassword') <p class="text-xs text-red-500 font-bold">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 uppercase">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:border-[#0b4d3c]">
                    @error('password_confirmation', 'updatePassword') <p class="text-xs text-red-500 font-bold">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="px-6 py-3 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl transition-all shadow-sm">
                    Perbarui Password
                </button>
            </div>
        </form>
    </div>

</div>
@endsection