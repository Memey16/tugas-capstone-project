<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Pengajuan;
use App\Models\Notification;

class PaniteraController extends Controller
{
    // 1. Dashboard Utama Kepaniteraan (Khusus SKTPD)
    public function index()
    {
        $pengajuans = Pengajuan::with('user')
            ->where('jenis_layanan', 'sktpd')
            ->latest()
            ->get();

        return view('panitera.dashboard', compact('pengajuans'));
    }

    // 2. Daftar Seluruh Permohonan SKTPD (Pencarian Nama/NRP/Kesatuan/Kode & Filter Status)
    public function daftarPengajuan(Request $request)
    {
        $query = Pengajuan::with('user')
            ->where('jenis_layanan', 'sktpd')
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $cleanId = (int) ltrim(str_replace('#', '', $search), '0');

            $query->where(function ($q) use ($search, $cleanId) {
                if ($cleanId > 0) {
                    $q->where('id', $cleanId);
                }
                $q->orWhere('kode_pengajuan', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%")
                  ->orWhere('nrp', 'like', "%{$search}%")
                  ->orWhere('kesatuan', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengajuans = $query->get();
        return view('panitera.pengajuan', compact('pengajuans'));
    }

    // 3. Pemeriksaan Berkas Awal (Status: menunggu)
    public function pemeriksaanDokumen()
    {
        $pengajuans = Pengajuan::with('user')
            ->where('jenis_layanan', 'sktpd')
            ->where('status', 'menunggu')
            ->latest()
            ->get();

        return view('panitera.pemeriksaan', compact('pengajuans'));
    }

    // 4. Tindak Lanjut & Penerbitan SKTPD (Status: diproses / perbaikan)
    public function tindakLanjut()
    {
        $pengajuans = Pengajuan::with('user')
            ->where('jenis_layanan', 'sktpd')
            ->whereIn('status', ['diproses', 'perbaikan'])
            ->latest()
            ->get();

        return view('panitera.tindak-lanjut', compact('pengajuans'));
    }

    // 5. Arsip SKTPD Terbit (Status: selesai)
    public function suratBalasan()
    {
        $pengajuans = Pengajuan::with('user')
            ->where('jenis_layanan', 'sktpd')
            ->where('status', 'selesai')
            ->latest()
            ->get();

        return view('panitera.surat-balasan', compact('pengajuans'));
    }

    // 6. Laporan Rekapitulasi SKTPD & Ekspor Excel / Word
    public function laporan(Request $request)
    {
        $query = Pengajuan::with('user')
            ->where('jenis_layanan', 'sktpd')
            ->latest();

        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query->whereBetween('created_at', [
                $request->tanggal_mulai . ' 00:00:00',
                $request->tanggal_selesai . ' 23:59:59'
            ]);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengajuans = $query->get();
        $total = $pengajuans->count();
        $selesai = $pengajuans->where('status', 'selesai')->count();
        $ditolak = $pengajuans->where('status', 'ditolak')->count();

        if ($request->has('export')) {
            if ($request->export === 'excel') {
                return $this->exportExcel($pengajuans);
            } elseif ($request->export === 'word') {
                return $this->exportWord($pengajuans);
            }
        }

        return view('panitera.laporan', compact('total', 'selesai', 'ditolak', 'pengajuans'));
    }

    private function exportExcel($pengajuans)
    {
        $filename = "Laporan_SKTPD_Kepaniteraan_" . date('Y-m-d') . ".xls";
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$filename\"");

        $output = "<table border='1'>
            <tr>
                <th>No. Registrasi</th>
                <th>Pangkat / Korps & Nama</th>
                <th>NRP</th>
                <th>Kesatuan</th>
                <th>Keperluan</th>
                <th>Tanggal Pengajuan</th>
                <th>Status</th>
            </tr>";

        foreach ($pengajuans as $p) {
            $kode = $p->kode_pengajuan ?? '#' . str_pad($p->id, 4, '0', STR_PAD_LEFT);
            $namaLengkap = trim(($p->pangkat_korps ?? '') . ' ' . ($p->nama ?? $p->user->name ?? '-'));

            $output .= "<tr>
                <td>{$kode}</td>
                <td>{$namaLengkap}</td>
                <td>'" . ($p->nrp ?? '-') . "</td>
                <td>" . ($p->kesatuan ?? '-') . "</td>
                <td>" . ($p->keperluan ?? '-') . "</td>
                <td>" . $p->created_at->format('d-m-Y') . "</td>
                <td>" . strtoupper($p->status) . "</td>
            </tr>";
        }
        $output .= "</table>";

        echo $output;
        exit;
    }

    private function exportWord($pengajuans)
    {
        $filename = "Laporan_SKTPD_Kepaniteraan_" . date('Y-m-d') . ".doc";
        header("Content-Type: application/msword");
        header("Content-Disposition: attachment; filename=\"$filename\"");

        echo "<h2 style='text-align:center;'>REKAPITULASI PENERBITAN SKTPD KEPANITERAAN<br>PENGADILAN MILITER I-05 PALEMBANG</h2>";
        echo "<table border='1' width='100%'>
            <tr style='background-color: #f2f2f2;'>
                <th>No</th>
                <th>No. Registrasi</th>
                <th>Pangkat / Nama</th>
                <th>NRP</th>
                <th>Kesatuan</th>
                <th>Keperluan</th>
                <th>Tanggal</th>
                <th>Status</th>
            </tr>";

        $no = 1;
        foreach ($pengajuans as $p) {
            $kode = $p->kode_pengajuan ?? '#' . str_pad($p->id, 4, '0', STR_PAD_LEFT);
            $namaLengkap = trim(($p->pangkat_korps ?? '') . ' ' . ($p->nama ?? $p->user->name ?? '-'));

            echo "<tr>
                <td style='text-align:center;'>{$no}</td>
                <td>{$kode}</td>
                <td>{$namaLengkap}</td>
                <td>" . ($p->nrp ?? '-') . "</td>
                <td>" . ($p->kesatuan ?? '-') . "</td>
                <td>" . ($p->keperluan ?? '-') . "</td>
                <td>" . $p->created_at->format('d-m-Y') . "</td>
                <td style='text-align:center;'>" . strtoupper($p->status) . "</td>
            </tr>";
            $no++;
        }
        echo "</table>";
        exit;
    }

    // 7. Detail Pemeriksaan Permohonan SKTPD
    public function detail($id)
    {
        $pengajuan = Pengajuan::with('user')
            ->where('jenis_layanan', 'sktpd')
            ->findOrFail($id);

        return view('panitera.detail', compact('pengajuan'));
    }

    // 8. Aksi: Berkas Valid -> Lanjut Proses Penerbitan SKTPD
    public function proses($id)
    {
        $pengajuan = Pengajuan::where('jenis_layanan', 'sktpd')->findOrFail($id);
        $pengajuan->update(['status' => 'diproses']);

        Notification::create([
            'user_id'      => $pengajuan->user_id,
            'pengajuan_id' => $pengajuan->id,
            'judul'        => 'Berkas SKTPD Valid & Sedang Diproses',
            'pesan'        => 'Berkas permohonan SKTPD Anda dinyatakan lengkap oleh Bagian Kepaniteraan dan sedang dalam tahap pemeriksaan register perkara serta penandatanganan.',
            'status_tipe'  => 'diproses',
        ]);

        return redirect()->back()->with('success', 'Berkas dinyatakan valid. Status diubah menjadi Sedang Diproses.');
    }

    // 9. Aksi: Minta Perbaikan Berkas ke Prajurit TNI
    public function mintaPerbaikan(Request $request, $id)
    {
        $request->validate([
            'catatan' => 'required|string'
        ]);

        $pengajuan = Pengajuan::where('jenis_layanan', 'sktpd')->findOrFail($id);
        $pengajuan->update([
            'status'  => 'perbaikan',
            'catatan' => $request->catatan
        ]);

        Notification::create([
            'user_id'      => $pengajuan->user_id,
            'pengajuan_id' => $pengajuan->id,
            'judul'        => 'Permintaan Perbaikan Berkas SKTPD',
            'pesan'        => 'Bagian Kepaniteraan meminta perbaikan berkas dengan catatan: "' . $request->catatan . '". Silakan unggah ulang dokumen melalui menu detail.',
            'status_tipe'  => 'perbaikan',
        ]);

        return redirect()->back()->with('success', 'Permintaan perbaikan berkas telah dikirim ke pemohon TNI.');
    }

    // 10. Aksi: Tolak Permohonan SKTPD
    public function tolak(Request $request, $id)
    {
        $request->validate([
            'catatan' => 'required|string'
        ]);

        $pengajuan = Pengajuan::where('jenis_layanan', 'sktpd')->findOrFail($id);
        $pengajuan->update([
            'status'  => 'ditolak',
            'catatan' => $request->catatan
        ]);

        Notification::create([
            'user_id'      => $pengajuan->user_id,
            'pengajuan_id' => $pengajuan->id,
            'judul'        => 'Permohonan SKTPD Ditolak',
            'pesan'        => 'Permohonan SKTPD Anda tidak dapat diproses dengan keterangan: "' . $request->catatan . '".',
            'status_tipe'  => 'ditolak',
        ]);

        return redirect()->back()->with('success', 'Permohonan SKTPD telah ditolak.');
    }

    // 11. Aksi: Unggah Dokumen SKTPD Resmi (PDF) -> Status Selesai
    public function uploadSurat(Request $request, $id)
    {
        $request->validate([
            'surat_balasan' => 'required|file|mimes:pdf|max:4096',
            'catatan'       => 'nullable|string',
        ]);

        $pengajuan = Pengajuan::where('jenis_layanan', 'sktpd')->findOrFail($id);

        if ($pengajuan->surat_balasan && Storage::disk('public')->exists($pengajuan->surat_balasan)) {
            Storage::disk('public')->delete($pengajuan->surat_balasan);
        }

        $path = $request->file('surat_balasan')->store('pengajuan/sktpd/terbit', 'public');

        $dataUpdate = [
            'surat_balasan' => $path,
            'status'        => 'selesai',
        ];

        if ($request->filled('catatan')) {
            $dataUpdate['catatan'] = $request->catatan;
        }

        $pengajuan->update($dataUpdate);

        Notification::create([
            'user_id'      => $pengajuan->user_id,
            'pengajuan_id' => $pengajuan->id,
            'judul'        => 'SKTPD Resmi Telah Terbit',
            'pesan'        => 'Surat Keterangan Tidak Pernah Dipidana (SKTPD) Anda telah diterbitkan oleh Kepaniteraan Pengadilan Militer I-05 Palembang. Silakan unduh pada halaman detail pengajuan.',
            'status_tipe'  => 'selesai',
        ]);

        return redirect()->back()->with('success', 'Dokumen SKTPD resmi berhasil diunggah dan diterbitkan ke pemohon.');
    }

    // 12. Aksi: Hapus / Batalkan Dokumen SKTPD yang Salah Unggah
    public function hapusSurat($id)
    {
        $pengajuan = Pengajuan::where('jenis_layanan', 'sktpd')->findOrFail($id);

        if ($pengajuan->surat_balasan && Storage::disk('public')->exists($pengajuan->surat_balasan)) {
            Storage::disk('public')->delete($pengajuan->surat_balasan);
        }

        $pengajuan->update([
            'surat_balasan' => null,
            'status'        => 'diproses',
            'catatan'       => 'Dokumen SKTPD ditarik sementara oleh petugas Kepaniteraan untuk pembaruan.'
        ]);

        return redirect()->back()->with('success', 'Dokumen SKTPD berhasil dihapus. Status dikembalikan ke proses penerbitan.');
    }
}