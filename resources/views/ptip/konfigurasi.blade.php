@extends('layouts.ptip')

@section('title', 'Konfigurasi Teknis - PTIP')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    
    <!-- Header -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-sm flex justify-between items-center">
        <div>
            <a href="{{ route('ptip.laporan') }}" class="text-indigo-600 text-sm font-bold hover:underline mb-2 inline-block">&larr; Kembali ke Laporan</a>
            <h1 class="text-2xl font-extrabold text-slate-900">Konfigurasi Teknis Sistem</h1>
            <p class="text-sm text-slate-500 mt-1">Atur variabel sistem, email notifikasi, dan maintenance mode ELADILMIL.</p>
        </div>
    </div>

    <!-- Form Konfigurasi -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-sm">
        <form action="{{ route('ptip.konfigurasi.simpan') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Pengaturan Dasar -->
                <div class="space-y-4">
                    <h3 class="font-bold text-slate-800 text-sm border-b pb-2">Informasi Aplikasi</h3>
                    
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Nama Sistem</label>
                        <input type="text" value="ELADILMIL" class="w-full rounded-xl border-slate-200 text-sm p-3 focus:border-indigo-500 focus:ring-indigo-500" readonly>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Email Administrator (Pengirim Notifikasi)</label>
                        <input type="email" value="admin.ptip@instansi.go.id" class="w-full rounded-xl border-slate-200 text-sm p-3 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Batas Maksimal Ukuran File (MB)</label>
                        <input type="number" value="5" class="w-full rounded-xl border-slate-200 text-sm p-3 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>

                <!-- Pengaturan Keamanan & Status -->
                <div class="space-y-4">
                    <h3 class="font-bold text-slate-800 text-sm border-b pb-2">Keamanan & Pemeliharaan</h3>
                    
                    <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" class="w-5 h-5 rounded text-amber-600 focus:ring-amber-500 border-amber-300">
                            <div>
                                <span class="block text-sm font-bold text-amber-900">Aktifkan Maintenance Mode</span>
                                <span class="block text-xs text-amber-700 mt-0.5">Mencegah user dan UMKU login ke sistem saat perbaikan.</span>
                            </div>
                        </label>
                    </div>

                    <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" checked class="w-5 h-5 rounded text-indigo-600 focus:ring-indigo-500 border-slate-300">
                            <div>
                                <span class="block text-sm font-bold text-slate-800">Notifikasi Email Otomatis</span>
                                <span class="block text-xs text-slate-500 mt-0.5">Kirim email ke pemohon saat status layanan berubah.</span>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100 flex justify-end">
                <button type="submit" class="py-3 px-6 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-bold transition-all shadow-sm">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection