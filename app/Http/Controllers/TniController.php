<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Pengajuan;
use App\Models\Notification;

class TniController extends Controller
{
    // 1. Dashboard Pemohon TNI
    public function dashboard()
    {
        $userId = Auth::id();

        $totalPengajuan = Pengajuan::where('user_id', $userId)
            ->where('jenis_layanan', 'sktpd')
            ->count();

        $menunggu = Pengajuan::where('user_id', $userId)
            ->where('jenis_layanan', 'sktpd')
            ->where('status', 'menunggu')
            ->count();

        $diproses = Pengajuan::where('user_id', $userId)
            ->where('jenis_layanan', 'sktpd')
            ->whereIn('status', ['diproses', 'perbaikan'])
            ->count();

        $selesai = Pengajuan::where('user_id', $userId)
            ->where('jenis_layanan', 'sktpd')
            ->where('status', 'selesai')
            ->count();

        $pengajuanTerbaru = Pengajuan::where('user_id', $userId)
            ->where('jenis_layanan', 'sktpd')
            ->latest()
            ->take(5)
            ->get();

        return view('tni.dashboard', compact(
            'totalPengajuan',
            'menunggu',
            'diproses',
            'selesai',
            'pengajuanTerbaru'
        ));
    }

    // 2. Halaman Form Pengajuan SKTPD
    public function formSktpd()
    {
        $user = Auth::user();
        return view('tni.form-sktpd', compact('user'));
    }

    // 3. Proses Simpan Pengajuan SKTPD (TNI Aktif: KTA / TNI Purnawirawan: KTP)
    public function simpanSktpd(Request $request)
    {
        $request->validate([
            'nama'          => ['required', 'string', 'max:255'],
            'nrp'           => ['required', 'string', 'max:50'],
            'pangkat_korps' => ['required', 'string', 'max:100'],
            'jabatan'       => ['required', 'string', 'max:150'],
            'kesatuan'      => ['required', 'string', 'max:255'],
            'nomor_telepon' => ['required', 'string', 'max:20'],
            'keperluan'     => ['required', 'string', 'max:500'],

            // Berkas Persyaratan SKTPD
            'file_surat'    => ['required', 'file', 'mimes:pdf', 'max:2048'],
            'file_kta'      => ['required_without:file_ktp', 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'file_ktp'      => ['required_without:file_kta', 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'file_foto'     => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'file_surat.required'       => 'Surat Permohonan / Surat Pengantar Resmi wajib diunggah (PDF).',
            'file_kta.required_without' => 'KTA (TNI Aktif) wajib diunggah jika KTP tidak dilampirkan.',
            'file_ktp.required_without' => 'KTP (TNI Purnawirawan) wajib diunggah jika KTA tidak dilampirkan.',
            'file_kta.mimes'            => 'Format KTA harus PDF, JPG, JPEG, atau PNG.',
            'file_kta.max'              => 'Ukuran file KTA maksimal 2 MB.',
            'file_ktp.mimes'            => 'Format KTP harus PDF, JPG, JPEG, atau PNG.',
            'file_ktp.max'              => 'Ukuran file KTP maksimal 2 MB.',
            'file_foto.required'        => 'Pas foto wajib diunggah.',
        ]);

        $pathSurat = $request->file('file_surat')->store('pengajuan/sktpd/surat', 'public');
        $pathKta   = $request->hasFile('file_kta')
            ? $request->file('file_kta')->store('pengajuan/sktpd/kta', 'public')
            : null;
        $pathKtp   = $request->hasFile('file_ktp')
            ? $request->file('file_ktp')->store('pengajuan/sktpd/ktp', 'public')
            : null;
        $pathFoto  = $request->file('file_foto')->store('pengajuan/sktpd/foto', 'public');

        $kode = 'SKTPD-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        $pengajuan = Pengajuan::create([
            'kode_pengajuan' => $kode,
            'user_id'        => Auth::id(),
            'jenis_layanan'  => 'sktpd',
            'nama'           => $request->nama,
            'nomor_telepon'  => $request->nomor_telepon,
            'nrp'            => $request->nrp,
            'pangkat_korps'  => $request->pangkat_korps,
            'jabatan'        => $request->jabatan,
            'kesatuan'       => $request->kesatuan,
            'asal_instansi'  => $request->kesatuan,
            'keperluan'      => $request->keperluan,
            'file_surat'     => $pathSurat,
            'file_kta'       => $pathKta,
            'file_ktp'       => $pathKtp,
            'file_foto'      => $pathFoto,
            'status'         => 'menunggu',
        ]);

        Notification::create([
            'user_id'      => Auth::id(),
            'pengajuan_id' => $pengajuan->id,
            'judul'        => 'Permohonan SKTPD Terkirim',
            'pesan'        => 'Permohonan SKTPD (' . $kode . ') berhasil diajukan dan sedang menunggu verifikasi berkas oleh Bagian Kepaniteraan.',
            'status_tipe'  => 'info',
        ]);

        return redirect()->route('tni.riwayat')->with('success', 'Permohonan SKTPD berhasil dikirim! Menunggu pemeriksaan Bagian Kepaniteraan.');
    }

    // 4. Riwayat Pengajuan SKTPD
    public function riwayat()
    {
        $pengajuans = Pengajuan::where('user_id', Auth::id())
            ->where('jenis_layanan', 'sktpd')
            ->latest()
            ->get();

        return view('tni.riwayat', compact('pengajuans'));
    }

    // 5. Detail Pengajuan SKTPD
    public function detail($id)
    {
        $pengajuan = Pengajuan::where('user_id', Auth::id())
            ->where('jenis_layanan', 'sktpd')
            ->findOrFail($id);

        return view('tni.detail', compact('pengajuan'));
    }

    // 6. Unggah Ulang Berkas (Jika status 'perbaikan')
    public function perbaruiBerkas(Request $request, $id)
    {
        $pengajuan = Pengajuan::where('user_id', Auth::id())
            ->where('jenis_layanan', 'sktpd')
            ->findOrFail($id);

        if ($pengajuan->status !== 'perbaikan') {
            return redirect()->back()->with('error', 'Berkas hanya dapat diperbarui jika status pengajuan memerlukan perbaikan.');
        }

        $request->validate([
            'file_surat' => ['nullable', 'file', 'mimes:pdf', 'max:2048'],
            'file_kta'   => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'file_ktp'   => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'file_foto'  => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $fileFields = [
            'file_surat' => 'pengajuan/sktpd/surat',
            'file_kta'   => 'pengajuan/sktpd/kta',
            'file_ktp'   => 'pengajuan/sktpd/ktp',
            'file_foto'  => 'pengajuan/sktpd/foto',
        ];

        $hasUploaded = false;

        foreach ($fileFields as $field => $folder) {
            if ($request->hasFile($field)) {
                if ($pengajuan->$field && Storage::disk('public')->exists($pengajuan->$field)) {
                    Storage::disk('public')->delete($pengajuan->$field);
                }
                $pengajuan->$field = $request->file($field)->store($folder, 'public');
                $hasUploaded = true;
            }
        }

        if (!$hasUploaded) {
            return redirect()->back()->with('error', 'Pilih minimal satu berkas yang ingin diperbaiki sebelum mengirim.');
        }

        $pengajuan->status = 'menunggu';
        $pengajuan->save();

        Notification::create([
            'user_id'      => Auth::id(),
            'pengajuan_id' => $pengajuan->id,
            'judul'        => 'Perbaikan Berkas SKTPD Dikirim',
            'pesan'        => 'Dokumen perbaikan SKTPD telah berhasil diunggah ulang dan menunggu verifikasi ulang Kepaniteraan.',
            'status_tipe'  => 'info',
        ]);

        return redirect()->route('tni.detail', $pengajuan->id)->with('success', 'Berkas perbaikan berhasil dikirim ke Bagian Kepaniteraan.');
    }

    // 7. Batalkan Pengajuan (Hanya jika masih 'menunggu')
    public function destroy($id)
    {
        $pengajuan = Pengajuan::where('user_id', Auth::id())
            ->where('jenis_layanan', 'sktpd')
            ->findOrFail($id);

        if ($pengajuan->status !== 'menunggu') {
            return redirect()->back()->with('error', 'Pengajuan yang sudah diproses tidak dapat dibatalkan.');
        }

        foreach (['file_surat', 'file_kta', 'file_ktp', 'file_foto'] as $field) {
            if ($pengajuan->$field && Storage::disk('public')->exists($pengajuan->$field)) {
                Storage::disk('public')->delete($pengajuan->$field);
            }
        }

        $pengajuan->delete();

        return redirect()->route('tni.riwayat')->with('success', 'Permohonan SKTPD berhasil dibatalkan.');
    }

    // 8. Profil Prajurit TNI
    public function profil()
    {
        $user = Auth::user();
        return view('tni.profile', compact('user'));
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'nrp'           => ['required', 'string', 'max:50'],
            'pangkat_korps' => ['required', 'string', 'max:100'],
            'kesatuan'      => ['required', 'string', 'max:255'],
            'nomor_telepon' => ['required', 'string', 'max:20'],
        ]);

        $user->update([
            'name'          => $request->name,
            'nrp'           => $request->nrp,
            'pangkat_korps' => $request->pangkat_korps,
            'kesatuan'      => $request->kesatuan,
            'asal_instansi' => $request->kesatuan,
            'nomor_telepon' => $request->nomor_telepon,
        ]);

        return redirect()->back()->with('success', 'Profil identitas prajurit berhasil diperbarui.');
    }

    // 9. Notifikasi Pemohon TNI
    public function notifikasi()
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->latest()
            ->get();

        Notification::where('user_id', Auth::id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('tni.notifikasi', compact('notifications'));
    }
}