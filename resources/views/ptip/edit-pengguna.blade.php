@extends('layouts.ptip')

@section('title', 'Edit Pengguna - Admin PTIP')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
        <div class="mb-8">
            <a href="{{ url('/ptip/pengguna') }}" class="text-sm font-bold text-slate-400 hover:text-[#0b4d3c] transition-colors flex items-center gap-2 mb-4">
                &larr; Kembali ke Daftar Pengguna
            </a>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Edit Data Pengguna</h1>
            <p class="text-sm text-slate-500 font-medium mt-1">Perbarui informasi nama, email, hak akses, atau reset password pengguna.</p>
        </div>

        <form action="{{ route('ptip.pengguna.update', $user->id) }}" method="POST" class="grid grid-cols-1 gap-6">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="{{ $user->name }}" required class="w-full px-4 py-3 rounded-xl border-slate-200 focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c] text-sm font-medium transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Email Address</label>
                <input type="email" name="email" value="{{ $user->email }}" required class="w-full px-4 py-3 rounded-xl border-slate-200 focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c] text-sm font-medium transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Hak Akses (Role)</label>
                <select name="role" id="edit_role" onchange="toggleTniFieldsEdit()" required class="w-full px-4 py-3 rounded-xl border-slate-200 focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c] text-sm font-medium transition-all">
                    <option value="pemohon" {{ $user->role == 'pemohon' ? 'selected' : '' }}>Pemohon (Mahasiswa / Umum)</option>
                    <option value="pemohon_tni" {{ $user->role == 'pemohon_tni' ? 'selected' : '' }}>Pemohon Prajurit TNI (SKTPD)</option>
                    <option value="panitera" {{ $user->role == 'panitera' ? 'selected' : '' }}>Petugas Kepaniteraan (SKTPD)</option>
                    <option value="umum_keuangan" {{ $user->role == 'umum_keuangan' ? 'selected' : '' }}>Petugas UMKU (Umum & Keuangan)</option>
                    <option value="admin_ptip" {{ $user->role == 'admin_ptip' ? 'selected' : '' }}>Admin PTIP</option>
                </select>
            </div>

            <!-- Kolom Khusus Identitas Prajurit TNI -->
            <div id="edit_tni_fields" class="{{ $user->role == 'pemohon_tni' ? 'grid' : 'hidden' }} grid-cols-1 md:grid-cols-3 gap-4 p-4 bg-emerald-50/60 rounded-2xl border border-emerald-100">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">NRP</label>
                    <input type="text" name="nrp" value="{{ $user->nrp }}" class="w-full px-4 py-2.5 rounded-xl border-slate-200 bg-white text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Pangkat / Korps</label>
                    <input type="text" name="pangkat_korps" value="{{ $user->pangkat_korps }}" class="w-full px-4 py-2.5 rounded-xl border-slate-200 bg-white text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Kesatuan</label>
                    <input type="text" name="kesatuan" value="{{ $user->kesatuan }}" class="w-full px-4 py-2.5 rounded-xl border-slate-200 bg-white text-sm font-medium">
                </div>
            </div>

            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Ganti Password (Opsional)</label>
                <input type="password" name="password" minlength="8" placeholder="Ketik password baru..." class="w-full px-4 py-3 rounded-xl border-slate-200 focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c] text-sm font-medium transition-all">
                <p class="text-xs text-slate-400 mt-2 italic">* Kosongkan kolom ini jika tidak ingin mengubah password akun.</p>
            </div>

            <div class="flex justify-end mt-4">
                <button type="submit" class="px-8 py-3 bg-[#0b4d3c] text-white text-sm font-bold rounded-xl hover:bg-[#07362a] transition-all shadow-sm">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleTniFieldsEdit() {
        const role = document.getElementById('edit_role').value;
        const box = document.getElementById('edit_tni_fields');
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