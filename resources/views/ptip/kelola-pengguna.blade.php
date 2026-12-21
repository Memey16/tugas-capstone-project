@extends('layouts.ptip')

@section('title', 'Kelola Pengguna - Admin PTIP')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">
    
    <!-- Banner Header -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <span class="inline-flex items-center gap-2 px-3 py-1 bg-emerald-50 border border-emerald-100 text-[#0b4d3c] text-xs font-bold rounded-lg uppercase tracking-wider mb-2">
                Manajemen Akses Sistem
            </span>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Kelola Pengguna & Hak Akses</h1>
            <p class="text-sm text-slate-500 font-medium mt-1">Kelola akun pemohon mahasiswa, prajurit TNI, petugas UMKU, Kepaniteraan, dan administrator sistem.</p>
        </div>
    </div>

    <!-- Notifikasi -->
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

    <!-- Form Tambah Pengguna Baru (Buka Tutup) -->
    <details class="group bg-white rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] overflow-hidden">
        <summary class="p-6 cursor-pointer list-none flex justify-between items-center bg-slate-50/50 hover:bg-slate-50 transition-colors">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-[#0b4d3c] text-white rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                </div>
                <span class="font-extrabold text-slate-900 text-base">Tambah Petugas / Pengguna Baru</span>
            </div>
            <span class="transition group-open:rotate-180 text-slate-400">
                <svg fill="none" height="24" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" width="24"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
        </summary>
        <div class="p-8 border-t border-slate-100">
            <form action="{{ route('ptip.pengguna.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Lengkap</label>
                    <input type="text" name="name" required class="w-full px-4 py-3 rounded-xl border-slate-200 focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c] text-sm font-medium transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Email Address</label>
                    <input type="email" name="email" required class="w-full px-4 py-3 rounded-xl border-slate-200 focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c] text-sm font-medium transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Password Login</label>
                    <input type="password" name="password" required minlength="8" class="w-full px-4 py-3 rounded-xl border-slate-200 focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c] text-sm font-medium transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Hak Akses (Role)</label>
                    <select name="role" id="create_role" onchange="toggleTniFieldsCreate()" required class="w-full px-4 py-3 rounded-xl border-slate-200 focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c] text-sm font-medium transition-all">
                        <option value="panitera">Petugas Kepaniteraan (SKTPD)</option>
                        <option value="umum_keuangan">Petugas UMKU (Umum & Keuangan)</option>
                        <option value="admin_ptip">Admin PTIP</option>
                        <option value="pemohon">Pemohon (Mahasiswa / Umum)</option>
                        <option value="pemohon_tni">Pemohon Prajurit TNI (SKTPD)</option>
                    </select>
                </div>

                <!-- Kolom Tambahan Khusus Jika Memilih Pemohon TNI -->
                <div id="create_tni_fields" class="md:col-span-2 hidden grid-cols-1 md:grid-cols-3 gap-4 p-4 bg-emerald-50/60 rounded-2xl border border-emerald-100">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">NRP</label>
                        <input type="text" name="nrp" placeholder="Nomor Registrasi Pusat" class="w-full px-4 py-2.5 rounded-xl border-slate-200 bg-white text-sm font-medium">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Pangkat / Korps</label>
                        <input type="text" name="pangkat_korps" placeholder="Contoh: Lettu Chk" class="w-full px-4 py-2.5 rounded-xl border-slate-200 bg-white text-sm font-medium">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Kesatuan</label>
                        <input type="text" name="kesatuan" placeholder="Contoh: Kumdam II/Swj" class="w-full px-4 py-2.5 rounded-xl border-slate-200 bg-white text-sm font-medium">
                    </div>
                </div>

                <div class="md:col-span-2 flex justify-end mt-2">
                    <button type="submit" class="px-6 py-3 bg-[#0b4d3c] text-white text-xs font-bold rounded-xl hover:bg-[#07362a] transition-all shadow-sm">
                        Simpan Akun Baru
                    </button>
                </div>
            </form>
        </div>
    </details>

    <!-- Tabel Daftar Pengguna -->
    <div class="bg-white rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] overflow-hidden">
        <div class="p-8 border-b border-slate-100 flex justify-between items-center">
            <h3 class="font-extrabold text-slate-900 text-base">Daftar Seluruh Pengguna Sistem</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-5 px-8">Nama Lengkap</th>
                        <th class="py-5 px-8">Hak Akses</th>
                        <th class="py-5 px-8">Status Akun</th>
                        <th class="py-5 px-8 text-right">Aksi Kelola</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 text-sm font-medium">
                    @foreach($users as $user)
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="py-5 px-8">
                            <div class="text-slate-900 font-bold">{{ $user->name }}</div>
                            <div class="text-slate-500 text-xs mt-0.5">{{ $user->email }}</div>
                            @if($user->role === 'pemohon_tni' && ($user->nrp || $user->kesatuan))
                                <div class="text-[11px] text-emerald-700 font-semibold mt-0.5">
                                    NRP: {{ $user->nrp ?? '-' }} • {{ $user->kesatuan ?? '-' }}
                                </div>
                            @endif
                        </td>
                        <td class="py-5 px-8">
                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                                {{ $user->role == 'admin_ptip' ? 'bg-purple-100 text-purple-700' : ($user->role == 'umum_keuangan' ? 'bg-blue-100 text-blue-700' : ($user->role == 'panitera' ? 'bg-amber-100 text-amber-800' : ($user->role == 'pemohon_tni' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700'))) }}">
                                {{ str_replace('_', ' ', $user->role) }}
                            </span>
                        </td>
                        <td class="py-5 px-8">
                            @if($user->is_active)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-bold tracking-wider">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-bold tracking-wider">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span> Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="py-5 px-8 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('ptip.pengguna.edit', $user->id) }}" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 rounded-xl text-xs font-bold transition-all text-center flex items-center">
                                    Edit
                                </a>

                                @if(auth()->id() !== $user->id)
                                    <form action="{{ route('ptip.pengguna.status', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin mengubah status akses akun ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all border 
                                            {{ $user->is_active ? 'bg-amber-50 text-amber-600 border-amber-100 hover:bg-amber-100' : 'bg-emerald-50 text-emerald-600 border-emerald-100 hover:bg-emerald-100' }}">
                                            {{ $user->is_active ? 'Blokir Akun' : 'Buka Blokir' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('ptip.pengguna.hapus', $user->id) }}" method="POST" onsubmit="return confirm('PERINGATAN Keras! Yakin ingin MENGHAPUS PERMANEN akun ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3.5 py-2 bg-red-50 hover:bg-red-100 text-red-600 border border-red-100 rounded-xl text-xs font-bold transition-all text-center flex items-center">
                                            Hapus
                                        </button>
                                    </form>
                                @else
                                    <span class="px-3.5 py-2 text-xs font-bold text-slate-300 italic flex items-center">Akun Anda</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function toggleTniFieldsCreate() {
        const role = document.getElementById('create_role').value;
        const box = document.getElementById('create_tni_fields');
        if (role === 'pemohon_tni') {
            box.classList.remove('hidden');
            box.classList.add('grid');
        } else {
            box.classList.add('hidden');
            box.classList.remove('grid');
        }
    }
</script>
@endsection