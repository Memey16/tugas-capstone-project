<x-guest-layout>
    <div class="max-w-md mx-auto p-8 bg-white rounded-3xl shadow-[0_10px_40px_rgba(0,0,0,0.04)] border border-slate-100 relative overflow-hidden">
        
        <!-- Aksen Dekoratif -->
        <div class="absolute -right-12 -top-12 w-32 h-32 bg-emerald-50 rounded-full blur-2xl pointer-events-none"></div>

        <!-- Header -->
        <div class="text-center mb-8 relative z-10">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-emerald-50 border border-emerald-100 text-[#0b4d3c] mb-5 shadow-inner">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4v-3.252l7.743-7.743A6 6 0 0115 7h.01"></path></svg>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Lupa Password?</h1>
            <p class="text-sm text-slate-500 font-medium mt-2 leading-relaxed">
                Tidak masalah. Masukkan alamat email akun Anda, dan kami akan mengirimkan tautan untuk membuat password baru.
            </p>
        </div>

        <!-- Notifikasi Status (jika email berhasil dikirim) -->
        <x-auth-session-status class="mb-6 p-4 bg-emerald-50 text-emerald-700 rounded-xl text-sm font-bold border border-emerald-100" :status="session('status')" />

        <!-- Form Reset -->
        <form method="POST" action="{{ route('password.email') }}" class="space-y-6 relative z-10">
            @csrf

            <div class="space-y-2">
                <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Alamat Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-medium focus:outline-none focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c] transition-all">
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs text-red-500 font-bold" />
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full flex justify-center items-center gap-2 px-6 py-3.5 bg-[#0b4d3c] text-white text-sm font-bold rounded-xl hover:bg-[#083a2d] transition-all shadow-lg shadow-emerald-900/15 hover:-translate-y-0.5">
                    Kirim Link Reset Password
                </button>
            </div>

            <div class="text-center pt-2">
                <a href="{{ route('login') }}" class="text-sm font-bold text-slate-500 hover:text-[#0b4d3c] transition-colors">
                    Kembali ke Halaman Login
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>