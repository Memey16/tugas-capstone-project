@extends('layouts.tni')

@section('title', 'Profil Prajurit TNI - ELADILMIL')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="bg-white rounded-3xl p-8 border border-slate-200/70 shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
        <h1 class="text-xl font-extrabold text-slate-900">Profil Identitas Prajurit TNI</h1>
        <p class="text-sm text-slate-500 mt-1">Data di bawah ini akan otomatis terisi saat Anda mengajukan permohonan SKTPD.</p>

        @if(session('success'))
            <div class="mt-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-sm font-bold">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('tni.profil.update') }}" method="POST" class="mt-6 space-y-5">
            @csrf
            @method('PATCH')

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-medium">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">NRP</label>
                    <input type="text" name="nrp" value="{{ old('nrp', $user->nrp) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Pangkat / Korps</label>
                    <input type="text" name="pangkat_korps" value="{{ old('pangkat_korps', $user->pangkat_korps) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-medium">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Kesatuan / Satker</label>
                    <input type="text" name="kesatuan" value="{{ old('kesatuan', $user->kesatuan) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nomor Telepon / WhatsApp</label>
                    <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon', $user->nomor_telepon) }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-medium">
                </div>
            </div>

            <div class="flex justify-end pt-3">
                <button type="submit" class="px-6 py-3 bg-[#0b4d3c] hover:bg-[#07362a] text-white text-xs font-bold rounded-xl transition-all">
                    Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </div>
</div>
@endsection