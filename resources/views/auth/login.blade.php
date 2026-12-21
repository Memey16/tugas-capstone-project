<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ELADILMIL</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased min-h-screen md:h-screen md:overflow-hidden flex flex-col md:flex-row">

    <!-- BAGIAN KIRI: Form Login -->
    <div class="relative z-10 w-full md:w-1/2 md:h-screen flex flex-col justify-center px-8 sm:px-16 lg:px-24 py-10 bg-white shadow-[20px_0_30px_rgba(0,0,0,0.05)] overflow-y-auto">
        <div class="max-w-md w-full mx-auto">
            <a href="{{ route('beranda') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-[#0b4d3c] mb-8">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Beranda
            </a>

            <h2 class="text-3xl font-bold text-gray-900 mb-2">Login</h2>
            <p class="text-sm text-gray-500 mb-8">Masuk ke akun Anda untuk mengakses layanan ELADILMIL.</p>

            <!-- Status Session (Misal habis reset password) -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email *</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="mt-1 block w-full rounded-xl border-gray-200 bg-gray-50 py-3 px-4 text-sm focus:border-[#0b4d3c] focus:bg-white focus:ring-0 shadow-sm transition-colors">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password + Ikon Mata -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password *</label>
                    <div class="relative mt-1">
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                            class="block w-full rounded-xl border-gray-200 bg-gray-50 py-3 pl-4 pr-11 text-sm focus:border-[#0b4d3c] focus:bg-white focus:ring-0 shadow-sm transition-colors">
                        <button type="button" onclick="togglePasswordLogin()"
                            aria-label="Tampilkan atau sembunyikan password"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-gray-400 hover:text-[#0b4d3c] focus:outline-none">
                            <!-- Ikon Mata Terbuka -->
                            <svg id="eye-open-login" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <!-- Ikon Mata Tertutup -->
                            <svg id="eye-off-login" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Ingat Saya & Lupa Password -->
                <div class="flex items-center justify-between">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#0b4d3c] shadow-sm focus:ring-[#0b4d3c]" name="remember">
                        <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm font-medium text-[#0b4d3c] hover:underline" href="{{ route('password.request') }}">
                            Lupa password?
                        </a>
                    @endif
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-[0_4px_14px_0_rgb(11,77,60,0.39)] text-sm font-bold text-white bg-[#0b4d3c] hover:bg-[#083a2d] hover:-translate-y-0.5 transition-all duration-200">
                        Login
                    </button>
                </div>
            </form>

            <p class="mt-8 text-center text-sm text-gray-600">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="font-medium text-[#0b4d3c] hover:underline">Daftar di sini</a>
            </p>
        </div>
    </div>

    <!-- BAGIAN KANAN: Visual Gedung (Tanpa Ikon Gembok) -->
    <div class="hidden md:flex md:w-1/2 md:h-screen relative bg-[#0b4d3c] flex-col justify-end pb-14 items-center overflow-hidden shrink-0">
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/bg-pengadilan.png') }}" alt="Gedung Pengadilan Militer" class="w-full h-full object-cover object-center opacity-50">
        </div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#04241c] via-[#0b4d3c]/55 to-transparent z-10"></div>
        
        <div class="relative z-20 max-w-md text-center px-12">
            <h3 class="text-3xl font-bold mb-3 text-white drop-shadow-md">Akses Layanan</h3>
            <p class="text-green-50/95 leading-relaxed text-sm drop-shadow-sm">
                "Melayani dengan Profesional, Akuntabel, Cermat, Akurat, dan Kolaboratif." <br>Masuk untuk mengelola pengajuan layanan Anda.
            </p>
        </div>
    </div>

    <script>
        function togglePasswordLogin() {
            const input = document.getElementById('password');
            const eyeOpen = document.getElementById('eye-open-login');
            const eyeOff = document.getElementById('eye-off-login');

            if (input.type === 'password') {
                input.type = 'text';
                eyeOpen.classList.add('hidden');
                eyeOff.classList.remove('hidden');
            } else {
                input.type = 'password';
                eyeOpen.classList.remove('hidden');
                eyeOff.classList.add('hidden');
            }
        }
    </script>
</body>
</html>