<?php

namespace App\Http\Controllers\Pemohon;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengajuan;
use App\Models\Layanan;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;

class PengajuanController extends Controller
{
    // Menampilkan Halaman Pilih Layanan
    public function pilihLayanan()
    {
        // Mengambil semua layanan yang statusnya aktif dari database PTIP
        $layanans = Layanan::where('is_active', 1)->get();
        
        return view('pemohon.pilih-layanan', compact('layanans'));
    }
   
    // Menampilkan Formulir Pengajuan sesuai jenis layanan
    public function buatForm($jenis)
    {
        // Hanya mengizinkan layanan magang dan penelitian
        $allowed = ['magang', 'penelitian'];
        if (!in_array($jenis, $allowed)) {
            abort(404);
        }

        return view('pemohon.form-pengajuan', compact('jenis'));
    }

    // Menampilkan Halaman Riwayat Pengajuan Pemohon
    public function riwayat()
    {
        // Ambil data pengajuan milik user yang sedang login saja
        $pengajuans = Pengajuan::where('user_id', Auth::id())->latest()->get();

        return view('pemohon.riwayat', compact('pengajuans'));
    }

    // Menampilkan detail pengajuan di sisi pemohon
    public function detail($id)
    {
        $pengajuan = Pengajuan::where('user_id', Auth::id())->findOrFail($id);
        return view('pemohon.detail', compact('pengajuan'));
    }

    // Menyimpan data formulir DAN dokumen upload langsung ke database
    public function simpanForm(Request $request, $jenis)
    {
        // Pastikan hanya magang dan penelitian yang bisa diproses
        $allowed = ['magang', 'penelitian'];
        if (!in_array($jenis, $allowed)) {
            abort(404);
        }

        // 1. Validasi input data & file dokumen
        $request->validate([
            'nama' => 'required|string|max:255',
            'nomor_telepon' => 'required|string|max:20',
            'asal_instansi' => 'required|string|max:255',
            'program_studi' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'file_ktp' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'file_foto' => 'required|file|mimes:jpg,jpeg,png|max:2048',
            'file_surat' => 'required|file|mimes:pdf|max:2048',
        ]);

        // 2. Proses simpan file unggahan ke folder public storage
        $ktpPath = $request->file('file_ktp')->store('pengajuan/ktp', 'public');
        $fotoPath = $request->file('file_foto')->store('pengajuan/foto', 'public');
        $suratPath = $request->file('file_surat')->store('pengajuan/surat', 'public');

        // 3. Generate Kode Pengajuan Unik
        $prefix = strtoupper(substr(str_replace('-', '', $jenis), 0, 3));
        $kodePengajuan = $prefix . '-' . date('Ymd') . '-' . rand(1000, 9999);

        // 4. Logika Jumlah Peserta: Jika layanan 'penelitian', otomatis 1 orang.
        $jumlahPeserta = ($jenis === 'penelitian') ? 1 : ($request->jumlah_peserta ?? 1);

        // 5. Simpan data lengkap ke database
        Pengajuan::create([
            'kode_pengajuan' => $kodePengajuan,
            'user_id' => Auth::id(),
            'jenis_layanan' => $jenis,
            'nama' => $request->nama,
            'nomor_telepon' => $request->nomor_telepon,
            'asal_instansi' => $request->asal_instansi,
            'program_studi' => $request->program_studi,
            'jumlah_peserta' => $jumlahPeserta,
            'jenjang_penelitian' => $request->jenjang_penelitian,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'file_ktp' => $ktpPath,
            'file_foto' => $fotoPath,
            'file_surat' => $suratPath,
            'status' => 'menunggu',
        ]);

        // 6. Arahkan kembali ke dashboard dengan pesan sukses
        return redirect()->route('dashboard')->with('success', 'Permohonan berhasil dikirim ke Bagian Umum & Keuangan!');
    }

    // Membatalkan dan menghapus pengajuan (hanya jika belum diproses oleh UMKU)
    public function destroy($id)
    {
        $pengajuan = Pengajuan::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        // Hapus file fisik dari storage jika ada
        if ($pengajuan->file_surat && \Storage::disk('public')->exists($pengajuan->file_surat)) {
            \Storage::disk('public')->delete($pengajuan->file_surat);
        }
        if ($pengajuan->file_ktp && \Storage::disk('public')->exists($pengajuan->file_ktp)) {
            \Storage::disk('public')->delete($pengajuan->file_ktp);
        }
        if ($pengajuan->file_foto && \Storage::disk('public')->exists($pengajuan->file_foto)) {
            \Storage::disk('public')->delete($pengajuan->file_foto);
        }
        if ($pengajuan->surat_balasan && \Storage::disk('public')->exists($pengajuan->surat_balasan)) {
            \Storage::disk('public')->delete($pengajuan->surat_balasan);
        }

        $pengajuan->delete();

        return redirect()->route('pemohon.riwayat')->with('success', 'Pengajuan berhasil dibatalkan dan dihapus.');
    }

    public function perbaruiBerkas(Request $request, $id)
    {
        $pengajuan = Pengajuan::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'file_surat' => 'nullable|file|mimes:pdf|max:2048',
            'file_ktp'   => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'file_foto'  => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
        ]);

        // BLOKIR JIKA KOSONG: Cek apakah pemohon benar-benar mengunggah file
        if (!$request->hasFile('file_surat') && !$request->hasFile('file_ktp') && !$request->hasFile('file_foto')) {
            return redirect()->back()->with('error', 'Gagal: Anda belum mengunggah dokumen apapun untuk diperbaiki.');
        }

        $dataUpdate = [];

        // Update Surat Pengantar
        if ($request->hasFile('file_surat')) {
            if ($pengajuan->file_surat && \Storage::disk('public')->exists($pengajuan->file_surat)) {
                \Storage::disk('public')->delete($pengajuan->file_surat);
            }
            $dataUpdate['file_surat'] = $request->file('file_surat')->store('pengajuan/surat', 'public');
        }

        // Update KTP
        if ($request->hasFile('file_ktp')) {
            if ($pengajuan->file_ktp && \Storage::disk('public')->exists($pengajuan->file_ktp)) {
                \Storage::disk('public')->delete($pengajuan->file_ktp);
            }
            $dataUpdate['file_ktp'] = $request->file('file_ktp')->store('pengajuan/ktp', 'public');
        }

        // Update Foto
        if ($request->hasFile('file_foto')) {
            if ($pengajuan->file_foto && \Storage::disk('public')->exists($pengajuan->file_foto)) {
                \Storage::disk('public')->delete($pengajuan->file_foto);
            }
            $dataUpdate['file_foto'] = $request->file('file_foto')->store('pengajuan/foto', 'public');
        }

        // Eksekusi update jika ada data yang masuk
        if (!empty($dataUpdate)) {
            $dataUpdate['status'] = 'menunggu'; // Kembalikan ke antrean UMKU
            $dataUpdate['catatan'] = null;      // Bersihkan catatan

            $pengajuan->update($dataUpdate);
            
            return redirect()->back()->with('success', 'Berkas persyaratan berhasil diperbarui dan dikirim ulang ke petugas UMKU.');
        }

        return redirect()->back()->with('error', 'Terjadi kesalahan, berkas gagal diperbarui.');
    }
    
    public function notifikasi()
    {
        $userId = Auth::id();

        // Ambil semua notifikasi milik pemohon ini
        $notifikasis = Notification::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        // Tandai semuanya sudah dibaca (menghilangkan titik merah)
        Notification::where('user_id', $userId)->whereNull('read_at')->update(['read_at' => now()]);

        return view('pemohon.notifikasi', compact('notifikasis'));
    }
}