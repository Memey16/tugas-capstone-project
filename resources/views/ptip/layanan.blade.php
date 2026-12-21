@extends('layouts.ptip')

@section('title', 'Kelola Layanan - Admin PTIP')

@section('content')
<div class="max-w-7xl mx-auto space-y-8">
    
    <!-- Banner Header -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex justify-between items-center">
        <div>
            <span class="inline-flex items-center gap-2 px-3 py-1 bg-emerald-50 border border-emerald-100 text-[#0b4d3c] text-xs font-bold rounded-lg uppercase tracking-wider mb-2">
                Manajemen Sistem
            </span>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Kelola Jenis Layanan</h1>
            <p class="text-sm text-slate-500 font-medium mt-1">Atur deskripsi, persyaratan berkas, dan informasi layanan yang akan ditampilkan kepada pemohon.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-sm font-bold">
            {{ session('success') }}
        </div>
    @endif

    <!-- Form Tambah Layanan Baru -->
    <details class="group bg-white rounded-3xl border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] overflow-hidden">
        <summary class="p-6 cursor-pointer list-none flex justify-between items-center bg-slate-50/50 hover:bg-slate-50 transition-colors">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-[#0b4d3c] text-white rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                </div>
                <span class="font-extrabold text-slate-900 text-base">Tambah Jenis Layanan Baru</span>
            </div>
            <span class="transition group-open:rotate-180 text-slate-400">
                <svg fill="none" height="24" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" width="24"><polyline points="6 9 12 15 18 9"/></svg>
            </span>
        </summary>
        <div class="p-8 border-t border-slate-100">
            <form action="{{ route('ptip.layanan.store') }}" method="POST" class="grid grid-cols-1 gap-6">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Layanan</label>
                    <input type="text" name="nama_layanan" placeholder="Contoh: Magang / Praktik Kerja" required class="w-full px-4 py-3 rounded-xl border-slate-200 focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c] text-sm font-medium transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Deskripsi Layanan</label>
                    <textarea name="deskripsi" rows="3" required placeholder="Tuliskan penjelasan singkat mengenai layanan ini..." class="w-full px-4 py-3 rounded-xl border-slate-200 focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c] text-sm font-medium transition-all"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Persyaratan Dokumen (Pisahkan dengan koma atau enter)</label>
                    <textarea name="persyaratan" rows="3" required placeholder="1. Surat Pengantar Kampus&#10;2. Fotokopi KTP&#10;3. Pas Foto" class="w-full px-4 py-3 rounded-xl border-slate-200 focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c] text-sm font-medium transition-all"></textarea>
                </div>
                <div class="flex justify-end mt-2">
                    <button type="submit" class="px-6 py-3 bg-[#0b4d3c] text-white text-xs font-bold rounded-xl hover:bg-[#07362a] transition-all shadow-sm">
                        Simpan Layanan
                    </button>
                </div>
            </form>
        </div>
    </details>

    <!-- Daftar Layanan Tersedia (Bentuk Grid Cards) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($layanans as $layanan)
        <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)] flex flex-col justify-between h-full">
            <div>
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-[#0b4d3c] flex items-center justify-center border border-emerald-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-bold rounded-full uppercase tracking-wider">Aktif</span>
                </div>
                <h3 class="text-xl font-extrabold text-slate-900 mb-2">{{ $layanan->nama_layanan }}</h3>
                <p class="text-sm text-slate-500 font-medium mb-4 leading-relaxed">{{ $layanan->deskripsi }}</p>
                
                <div class="bg-slate-50 rounded-xl p-4 border border-slate-100 mb-6">
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Persyaratan:</p>
                    <p class="text-sm text-slate-700 font-medium whitespace-pre-line">{{ $layanan->persyaratan }}</p>
                </div>
            </div>
            
            <div class="flex justify-end gap-2 pt-4 border-t border-slate-100">
                <!-- Tombol Edit Aktif Membuka Modal -->
                <button onclick="openEditModal('{{ $layanan->id }}', '{{ addslashes($layanan->nama_layanan) }}', '{{ addslashes($layanan->deskripsi) }}', `{{ addslashes($layanan->persyaratan) }}`)" class="px-4 py-2 bg-slate-100 text-slate-700 text-xs font-bold rounded-xl hover:bg-slate-200 transition-all">Edit</button>
                
                <!-- Tombol Hapus -->
                <form action="{{ route('ptip.layanan.hapus', $layanan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-50 text-red-600 text-xs font-bold rounded-xl hover:bg-red-100 transition-all border border-red-100">Hapus</button>
                </form>
            </div>
        </div>
        @empty
        <div class="col-span-1 md:col-span-2 bg-white rounded-3xl p-12 border border-slate-200/70 text-center">
            <div class="w-16 h-16 rounded-full bg-slate-50 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            </div>
            <h3 class="text-lg font-extrabold text-slate-900 mb-1">Belum Ada Layanan</h3>
            <p class="text-sm text-slate-500 font-medium">Silakan tambah jenis layanan baru menggunakan form di atas.</p>
        </div>
        @endforelse
    </div>
</div>

<!-- Modal Edit Layanan -->
<div id="editModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-8 space-y-6 shadow-xl border border-slate-100">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-extrabold text-slate-900">Edit Jenis Layanan</h3>
            <button onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 font-bold text-xl">&times;</button>
        </div>
        
        <form id="editForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Layanan</label>
                <input type="text" id="edit_nama_layanan" name="nama_layanan" required class="w-full px-4 py-3 rounded-xl border-slate-200 focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c] text-sm font-medium">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Deskripsi Layanan</label>
                <textarea id="edit_deskripsi" name="deskripsi" rows="3" required class="w-full px-4 py-3 rounded-xl border-slate-200 focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c] text-sm font-medium"></textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Persyaratan Dokumen</label>
                <textarea id="edit_persyaratan" name="persyaratan" rows="3" required class="w-full px-4 py-3 rounded-xl border-slate-200 focus:border-[#0b4d3c] focus:ring-1 focus:ring-[#0b4d3c] text-sm font-medium"></textarea>
            </div>
            <div class="flex justify-end gap-3 pt-4">
                <button type="button" onclick="closeEditModal()" class="px-5 py-2.5 bg-slate-100 text-slate-700 text-xs font-bold rounded-xl hover:bg-slate-200">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-[#0b4d3c] text-white text-xs font-bold rounded-xl hover:bg-[#07362a]">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(id, nama, deskripsi, persyaratan) {
    const modal = document.getElementById('editModal');
    const form = document.getElementById('editForm');
    
    // Mengarahkan aksi form edit ke route update berdasarkan ID layanan PTIP
    form.action = `/ptip/layanan/update/${id}`;
    
    document.getElementById('edit_nama_layanan').value = nama;
    document.getElementById('edit_deskripsi').value = deskripsi;
    document.getElementById('edit_persyaratan').value = persyaratan;
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeEditModal() {
    const modal = document.getElementById('editModal');
    modal.classList.remove('flex');
    modal.classList.add('hidden');
}
</script>
@endsection