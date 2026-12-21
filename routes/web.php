<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Pemohon\PengajuanController;
use App\Http\Controllers\Pemohon\DashboardController;
use App\Http\Controllers\TniController;
use App\Http\Controllers\PaniteraController;
use App\Http\Controllers\UmkuController;
use App\Http\Controllers\PtipController;

// Halaman Beranda Publik
Route::get('/', function () {
    return view('welcome');   
})->name('beranda');

// 1. Rute untuk PEMOHON MAHASISWA / UMUM (Magang & Penelitian)
Route::middleware(['auth', 'role:pemohon'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/pemohon/profil', function () {
        return view('pemohon.profile');
    })->name('pemohon.profil');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/pemohon/pilih-layanan', [PengajuanController::class, 'pilihLayanan'])->name('pemohon.pilih-layanan');
    Route::get('/pemohon/pengajuan/buat/{jenis}', [PengajuanController::class, 'buatForm'])->name('pemohon.buat-form');
    Route::post('/pemohon/pengajuan/simpan/{jenis}', [PengajuanController::class, 'simpanForm'])->name('pemohon.simpan-form');
    
    Route::get('/pemohon/riwayat', [PengajuanController::class, 'riwayat'])->name('pemohon.riwayat');
    Route::get('/pemohon/pengajuan/{id}', [PengajuanController::class, 'detail'])->name('pemohon.detail');
    Route::delete('/pemohon/pengajuan/{id}', [PengajuanController::class, 'destroy'])->name('pemohon.destroy');
    Route::post('/pemohon/pengajuan/{id}/perbarui-berkas', [PengajuanController::class, 'perbaruiBerkas'])->name('pemohon.perbarui-berkas');
    Route::get('/pemohon/notifikasi', [PengajuanController::class, 'notifikasi'])->name('pemohon.notifikasi');
});

// 2. Rute untuk PEMOHON PRAJURIT TNI (Khusus SKTPD)
Route::middleware(['auth', 'role:pemohon_tni'])->group(function () {
    Route::get('/tni/dashboard', [TniController::class, 'dashboard'])->name('tni.dashboard');
    Route::get('/tni/ajukan-sktpd', [TniController::class, 'formSktpd'])->name('tni.form');
    Route::post('/tni/ajukan-sktpd', [TniController::class, 'simpanSktpd'])->name('tni.simpan');
    Route::get('/tni/riwayat', [TniController::class, 'riwayat'])->name('tni.riwayat');
    Route::get('/tni/pengajuan/{id}', [TniController::class, 'detail'])->name('tni.detail');
    Route::post('/tni/pengajuan/{id}/perbarui-berkas', [TniController::class, 'perbaruiBerkas'])->name('tni.perbarui-berkas');
    Route::delete('/tni/pengajuan/{id}', [TniController::class, 'destroy'])->name('tni.destroy');
    Route::get('/tni/profil', [TniController::class, 'profil'])->name('tni.profil');
    Route::patch('/tni/profil', [TniController::class, 'updateProfil'])->name('tni.profil.update');
    Route::get('/tni/notifikasi', [TniController::class, 'notifikasi'])->name('tni.notifikasi');
});

// 3. Rute untuk BAGIAN KEPANITERAAN / PANITERA (Verifikasi SKTPD)
Route::middleware(['auth', 'role:panitera'])->group(function () {
    Route::get('/panitera/dashboard', [PaniteraController::class, 'index'])->name('panitera.dashboard');
    Route::get('/panitera/pengajuan-list', [PaniteraController::class, 'daftarPengajuan'])->name('panitera.pengajuan');
    Route::get('/panitera/pemeriksaan', [PaniteraController::class, 'pemeriksaanDokumen'])->name('panitera.pemeriksaan');
    Route::get('/panitera/tindak-lanjut', [PaniteraController::class, 'tindakLanjut'])->name('panitera.tindak-lanjut');
    Route::get('/panitera/surat-sktpd', [PaniteraController::class, 'suratBalasan'])->name('panitera.surat-balasan');
    Route::get('/panitera/laporan', [PaniteraController::class, 'laporan'])->name('panitera.laporan');

    Route::get('/panitera/pengajuan/{id}', [PaniteraController::class, 'detail'])->name('panitera.detail');
    Route::post('/panitera/pengajuan/{id}/proses', [PaniteraController::class, 'proses'])->name('panitera.proses');
    Route::post('/panitera/pengajuan/{id}/minta-perbaikan', [PaniteraController::class, 'mintaPerbaikan'])->name('panitera.minta-perbaikan');
    Route::post('/panitera/pengajuan/{id}/tolak', [PaniteraController::class, 'tolak'])->name('panitera.tolak');
    Route::post('/panitera/pengajuan/{id}/upload-surat', [PaniteraController::class, 'uploadSurat'])->name('panitera.upload-surat');
    Route::delete('/panitera/pengajuan/{id}/hapus-surat', [PaniteraController::class, 'hapusSurat'])->name('panitera.hapus-surat');
});

// 4. Rute untuk BAGIAN UMUM & KEUANGAN (UMKU - Magang & Penelitian)
Route::middleware(['auth', 'role:umum_keuangan'])->group(function () {
    Route::get('/umku/dashboard', [UmkuController::class, 'index'])->name('umku.dashboard');
    Route::get('/umku/pengajuan-list', [UmkuController::class, 'daftarPengajuan'])->name('umku.pengajuan');
    Route::get('/umku/pemeriksaan', [UmkuController::class, 'pemeriksaanDokumen'])->name('umku.pemeriksaan');
    Route::get('/umku/tindak-lanjut', [UmkuController::class, 'tindakLanjut'])->name('umku.tindak-lanjut');
    Route::get('/umku/surat-balasan', [UmkuController::class, 'suratBalasan'])->name('umku.surat-balasan');
    Route::get('/umku/laporan', [UmkuController::class, 'laporan'])->name('umku.laporan');

    Route::get('/umku/pengajuan/{id}', [UmkuController::class, 'detail'])->name('umku.detail');
    Route::post('/umku/pengajuan/{id}/proses', [UmkuController::class, 'proses'])->name('umku.proses');
    Route::post('/umku/pengajuan/{id}/minta-perbaikan', [UmkuController::class, 'mintaPerbaikan'])->name('umku.minta-perbaikan');
    Route::post('/umku/pengajuan/{id}/tolak', [UmkuController::class, 'tolak'])->name('umku.tolak');
    Route::post('/umku/pengajuan/{id}/upload-surat', [UmkuController::class, 'uploadSurat'])->name('umku.upload-surat');
    Route::delete('/umku/pengajuan/{id}/hapus-surat', [UmkuController::class, 'hapusSurat'])->name('umku.hapus-surat');
    Route::post('/umku/pengajuan/{id}/ubah-jadwal', [UmkuController::class, 'ubahJadwal'])->name('umku.ubah-jadwal');
    // Pengaturan Kop, Nama Pengadilan, Pejabat TTD & Cap + Generator Surat Balasan UMKU
    Route::get('/umku/pengaturan-surat', [UmkuController::class, 'pengaturanSurat'])->name('umku.pengaturan-surat');
    Route::post('/umku/pengaturan-surat', [UmkuController::class, 'simpanPengaturanSurat'])->name('umku.pengaturan-surat.simpan');
    Route::post('/umku/pengajuan/{id}/pratinjau-surat', [UmkuController::class, 'pratinjauSuratOtomatis'])->name('umku.pratinjau-surat');
    Route::post('/umku/pengajuan/{id}/generate-surat', [UmkuController::class, 'generateSuratOtomatis'])->name('umku.generate-surat');
});

// 5. Rute untuk ADMIN PTIP
Route::middleware(['auth', 'role:admin_ptip'])->group(function () {
    Route::get('/ptip/dashboard', [PtipController::class, 'dashboard'])->name('ptip.dashboard');
    Route::get('/ptip/pengguna', [PtipController::class, 'kelolaPengguna'])->name('ptip.pengguna');
    Route::get('/ptip/pemantauan', [PtipController::class, 'pemantauan'])->name('ptip.pemantauan');
    Route::delete('/ptip/pengajuan/{id}', [PtipController::class, 'hapusPengajuan'])->name('ptip.hapus-pengajuan');
    Route::post('/ptip/pengguna', [PtipController::class, 'storePengguna'])->name('ptip.pengguna.store');
    Route::patch('/ptip/pengguna/{id}/status', [PtipController::class, 'toggleStatus'])->name('ptip.pengguna.status');
    Route::get('/ptip/pengguna/{id}/edit', [PtipController::class, 'editPengguna'])->name('ptip.pengguna.edit');
    Route::delete('/ptip/pengguna/{id}/hapus', [PtipController::class, 'hapusPengguna'])->name('ptip.pengguna.hapus');
    Route::put('/ptip/pengguna/{id}', [PtipController::class, 'updatePengguna'])->name('ptip.pengguna.update');
    Route::get('/ptip/layanan', [PtipController::class, 'layanan'])->name('ptip.layanan');
    Route::post('/ptip/layanan', [PtipController::class, 'storeLayanan'])->name('ptip.layanan.store');
    Route::delete('/ptip/layanan/{id}', [PtipController::class, 'hapusLayanan'])->name('ptip.layanan.hapus');
    Route::get('/ptip/laporan', [PtipController::class, 'laporan'])->name('ptip.laporan');
    Route::get('/ptip/log-sistem', [PtipController::class, 'logAktivitas'])->name('ptip.log');
    Route::get('/ptip/backup-database', [PtipController::class, 'backupDatabase'])->name('ptip.backup');
    Route::get('/ptip/konfigurasi', [PtipController::class, 'konfigurasi'])->name('ptip.konfigurasi');
    Route::post('/ptip/konfigurasi/simpan', [PtipController::class, 'simpanKonfigurasi'])->name('ptip.konfigurasi.simpan');
});

require __DIR__.'/auth.php';