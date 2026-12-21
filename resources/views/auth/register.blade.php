<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - ELADILMIL</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased min-h-screen md:h-screen md:overflow-hidden flex flex-col md:flex-row">

    <!-- BAGIAN KIRI: Form Registrasi -->
    <div class="w-full md:w-1/2 md:h-screen flex flex-col px-8 sm:px-16 lg:px-20 py-8 bg-white overflow-y-auto">
        <div class="max-w-md w-full mx-auto my-auto">
            <!-- Tombol Kembali -->
            <a href="{{ route('beranda') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-[#0b4d3c] mb-5">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Beranda
            </a>

            <h2 class="text-3xl font-bold text-gray-900 mb-1">Daftar Akun</h2>
            <p class="text-sm text-gray-500 mb-6">Pilih kategori pemohon sesuai keperluan layanan Anda.</p>

            @php
                $defaultKategori = old('kategori_akun', request('jalur') === 'tni' ? 'tni' : 'mahasiswa');
            @endphp

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="kategori_akun" id="kategori_akun" value="{{ $defaultKategori }}">

                <!-- Pilihan Jalur Pendaftaran (2 Tab) -->
                <div class="grid grid-cols-2 gap-2.5 p-1.5 bg-gray-100 rounded-2xl border border-gray-200/80">
                    <button type="button" id="btn-tab-mahasiswa" onclick="switchKategori('mahasiswa')"
                        class="py-2.5 px-3 rounded-xl text-xs font-bold transition-all flex flex-col items-center justify-center text-center">
                        <span>Mahasiswa / Umum</span>
                        <span class="text-[10px] font-normal opacity-80 mt-0.5">Magang & Penelitian</span>
                    </button>
                    <button type="button" id="btn-tab-tni" onclick="switchKategori('tni')"
                        class="py-2.5 px-3 rounded-xl text-xs font-bold transition-all flex flex-col items-center justify-center text-center">
                        <span>Prajurit TNI</span>
                        <span class="text-[10px] font-normal opacity-80 mt-0.5">Khusus Layanan SKTPD</span>
                    </button>
                </div>

                <!-- Nama Lengkap -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap *</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Masukkan nama lengkap" class="mt-1 block w-full rounded-xl border-gray-200 bg-gray-50 py-3 px-4 text-sm focus:border-[#0b4d3c] focus:bg-white focus:ring-0 shadow-sm transition-colors">
                    <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
                </div>

                <!-- Field Khusus Prajurit TNI -->
                <div id="fields-tni" class="space-y-4 {{ $defaultKategori === 'tni' ? '' : 'hidden' }} bg-emerald-50/50 p-4 rounded-2xl border border-emerald-100">
                    <div class="text-xs font-bold text-[#0b4d3c] uppercase tracking-wider">Data Identitas Prajurit TNI</div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="nrp" class="block text-xs font-semibold text-gray-700">NRP *</label>
                            <input id="nrp" type="text" name="nrp" value="{{ old('nrp') }}" placeholder="Contoh: 11180012340595" class="mt-1 block w-full rounded-xl border-gray-200 bg-white py-2.5 px-3.5 text-sm focus:border-[#0b4d3c] focus:ring-0 shadow-sm">
                            <x-input-error :messages="$errors->get('nrp')" class="mt-1" />
                        </div>
                        <div>
                            <label for="pangkat_korps" class="block text-xs font-semibold text-gray-700">Pangkat / Korps *</label>
                            <input id="pangkat_korps" type="text" name="pangkat_korps" value="{{ old('pangkat_korps') }}" placeholder="Contoh: Lettu Chk" class="mt-1 block w-full rounded-xl border-gray-200 bg-white py-2.5 px-3.5 text-sm focus:border-[#0b4d3c] focus:ring-0 shadow-sm">
                            <x-input-error :messages="$errors->get('pangkat_korps')" class="mt-1" />
                        </div>
                    </div>

                    <div>
                        <label for="kesatuan" class="block text-xs font-semibold text-gray-700">Kesatuan / Satuan Kerja *</label>
                        <input id="kesatuan" type="text" name="kesatuan" value="{{ old('kesatuan') }}" placeholder="Contoh: Kumdam II/Sriwijaya" class="mt-1 block w-full rounded-xl border-gray-200 bg-white py-2.5 px-3.5 text-sm focus:border-[#0b4d3c] focus:ring-0 shadow-sm">
                        <x-input-error :messages="$errors->get('kesatuan')" class="mt-1" />
                    </div>
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email *</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="nama@email.com" class="mt-1 block w-full rounded-xl border-gray-200 bg-gray-50 py-3 px-4 text-sm focus:border-[#0b4d3c] focus:bg-white focus:ring-0 shadow-sm transition-colors">
                    <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                </div>

                <!-- Nomor Telepon -->
                <div>
                    <label for="nomor_telepon" class="block text-sm font-medium text-gray-700">Nomor Telepon / WhatsApp *</label>
                    <input id="nomor_telepon" type="text" name="nomor_telepon" value="{{ old('nomor_telepon') }}" required placeholder="081234567890" class="mt-1 block w-full rounded-xl border-gray-200 bg-gray-50 py-3 px-4 text-sm focus:border-[#0b4d3c] focus:bg-white focus:ring-0 shadow-sm transition-colors">
                    <x-input-error :messages="$errors->get('nomor_telepon')" class="mt-1.5" />
                </div>

                <!-- Password & Konfirmasi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Password *</label>
                        <div class="relative mt-1">
                            <input id="password" type="password" name="password" required autocomplete="new-password"
                                class="block w-full rounded-xl border-gray-200 bg-gray-50 py-3 pl-4 pr-11 text-sm focus:border-[#0b4d3c] focus:bg-white focus:ring-0 shadow-sm transition-colors">
                            <button type="button" onclick="togglePassword('password', 'eye-open-password', 'eye-off-password')"
                                aria-label="Tampilkan atau sembunyikan password"
                                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-gray-400 hover:text-[#0b4d3c] focus:outline-none">
                                <!-- Ikon Mata Terbuka -->
                                <svg id="eye-open-password" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <!-- Ikon Mata Tertutup -->
                                <svg id="eye-off-password" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Password *</label>
                        <div class="relative mt-1">
                            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                                class="block w-full rounded-xl border-gray-200 bg-gray-50 py-3 pl-4 pr-11 text-sm focus:border-[#0b4d3c] focus:bg-white focus:ring-0 shadow-sm transition-colors">
                            <button type="button" onclick="togglePassword('password_confirmation', 'eye-open-confirm', 'eye-off-confirm')"
                                aria-label="Tampilkan atau sembunyikan konfirmasi password"
                                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-gray-400 hover:text-[#0b4d3c] focus:outline-none">
                                <!-- Ikon Mata Terbuka -->
                                <svg id="eye-open-confirm" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <!-- Ikon Mata Tertutup -->
                                <svg id="eye-off-confirm" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-[#0b4d3c] hover:bg-green-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#0b4d3c] transition">
                        Daftar Akun Sekarang
                    </button>
                </div>
            </form>

            <p class="mt-5 text-center text-sm text-gray-600">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="font-semibold text-[#0b4d3c] hover:underline">Login di sini</a>
            </p>
        </div>
    </div>

    <!-- BAGIAN KANAN: Visual Gedung (Ukuran Terkunci Konsisten) -->
    <div class="hidden md:flex md:w-1/2 md:h-screen relative bg-[#0b4d3c] flex-col justify-end pb-14 items-center overflow-hidden shrink-0">
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/bg-pengadilan.png') }}" alt="Gedung Pengadilan Militer" class="w-full h-full object-cover object-center opacity-50">
        </div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#04241c] via-[#0b4d3c]/55 to-transparent z-10"></div>
        
        <div class="relative z-20 max-w-md text-center px-12">
            <h3 class="text-3xl font-bold mb-3 text-white drop-shadow-md">Portal Layanan Terpadu</h3>
            <p class="text-green-50/95 leading-relaxed text-sm drop-shadow-sm">
                Layanan elektronik Pengadilan Militer I-05 Palembang untuk permohonan Magang, Penelitian Akademik, serta Penerbitan SKTPD khusus Prajurit TNI.
            </p>
        </div>
    </div>

    <script>
        function togglePassword(inputId, eyeOpenId, eyeOffId) {
            const input = document.getElementById(inputId);
            const eyeOpen = document.getElementById(eyeOpenId);
            const eyeOff = document.getElementById(eyeOffId);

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

        function switchKategori(kategori) {
            document.getElementById('kategori_akun').value = kategori;

            const btnMahasiswa = document.getElementById('btn-tab-mahasiswa');
            const btnTni = document.getElementById('btn-tab-tni');
            const fieldsTni = document.getElementById('fields-tni');

            const inputNrp = document.getElementById('nrp');
            const inputPangkat = document.getElementById('pangkat_korps');
            const inputKesatuan = document.getElementById('kesatuan');

            if (kategori === 'tni') {
                btnTni.className = 'py-2.5 px-3 rounded-xl text-xs font-bold transition-all flex flex-col items-center justify-center text-center bg-[#0b4d3c] text-white shadow-sm';
                btnMahasiswa.className = 'py-2.5 px-3 rounded-xl text-xs font-bold transition-all flex flex-col items-center justify-center text-center text-gray-600 hover:text-gray-900';
                fieldsTni.classList.remove('hidden');
                inputNrp.required = true;
                inputPangkat.required = true;
                inputKesatuan.required = true;
            } else {
                btnMahasiswa.className = 'py-2.5 px-3 rounded-xl text-xs font-bold transition-all flex flex-col items-center justify-center text-center bg-[#0b4d3c] text-white shadow-sm';
                btnTni.className = 'py-2.5 px-3 rounded-xl text-xs font-bold transition-all flex flex-col items-center justify-center text-center text-gray-600 hover:text-gray-900';
                fieldsTni.classList.add('hidden');
                inputNrp.required = false;
                inputPangkat.required = false;
                inputKesatuan.required = false;
            }
        }

        // Inisialisasi status awal saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function () {
            switchKategori(document.getElementById('kategori_akun').value);
        });
    </script>
</body>
</html>