<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengajuan;
use App\Models\Notification;
use App\Models\PengaturanSurat;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class UmkuController extends Controller
{
    // Dashboard Utama UMKU (Khusus layanan non-SKTPD: Magang & Penelitian)
    public function index()
    {
        $pengajuans = Pengajuan::with('user')
            ->where('jenis_layanan', '!=', 'sktpd')
            ->latest()
            ->get();

        return view('umku.dashboard', compact('pengajuans'));
    }

    // 1. Menu Sidebar: Daftar Pengajuan (Dengan Filter & Pencarian)
    public function daftarPengajuan(Request $request)
    {
        $query = Pengajuan::with('user')
            ->where('jenis_layanan', '!=', 'sktpd')
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $cleanId = (int) ltrim(str_replace('#', '', $search), '0');

            $query->where(function ($q) use ($search, $cleanId) {
                if ($cleanId > 0) {
                    $q->where('id', $cleanId);
                }
                $q->orWhere('nama', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('jenis_layanan')) {
            $query->where('jenis_layanan', $request->jenis_layanan);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengajuans = $query->get();
        return view('umku.pengajuan', compact('pengajuans'));
    }

    // 2. Menu Sidebar: Pemeriksaan Dokumen (Khusus status 'menunggu')
    public function pemeriksaanDokumen(Request $request)
    {
        $query = Pengajuan::with('user')
            ->where('jenis_layanan', '!=', 'sktpd')
            ->where('status', 'menunggu')
            ->latest();

        if ($request->filled('jenis_layanan')) {
            $query->where('jenis_layanan', $request->jenis_layanan);
        }

        $pengajuans = $query->get();
        return view('umku.pemeriksaan', compact('pengajuans'));
    }

    // 3. Menu Sidebar: Tindak Lanjut Layanan (Khusus 'diproses' atau 'perbaikan', dengan Filter)
    public function tindakLanjut(Request $request)
    {
        $query = Pengajuan::with('user')
            ->where('jenis_layanan', '!=', 'sktpd')
            ->whereIn('status', ['diproses', 'perbaikan'])
            ->latest();

        if ($request->filled('jenis_layanan')) {
            $query->where('jenis_layanan', $request->jenis_layanan);
        }

        $pengajuans = $query->get();
        return view('umku.tindak-lanjut', compact('pengajuans'));
    }

    // 4. Menu Sidebar: Surat Balasan (Khusus yang sudah 'selesai', dengan Filter)
    public function suratBalasan(Request $request)
    {
        $query = Pengajuan::with('user')
            ->where('jenis_layanan', '!=', 'sktpd')
            ->where('status', 'selesai')
            ->latest();

        if ($request->filled('jenis_layanan')) {
            $query->where('jenis_layanan', $request->jenis_layanan);
        }

        $pengajuans = $query->get();
        return view('umku.surat-balasan', compact('pengajuans'));
    }

    // 5. Menu Sidebar: Laporan Rekapitulasi (Dengan Filter & Tombol Ekspor Excel/Word)
    public function laporan(Request $request)
    {
        $query = Pengajuan::with('user')
            ->where('jenis_layanan', '!=', 'sktpd')
            ->latest();

        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $query->whereBetween('created_at', [$request->tanggal_mulai . ' 00:00:00', $request->tanggal_selesai . ' 23:59:59']);
        }
        if ($request->filled('jenis_layanan')) {
            $query->where('jenis_layanan', $request->jenis_layanan);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengajuans = $query->get();
        $total = $pengajuans->count();
        $selesai = $pengajuans->where('status', 'selesai')->count();
        $ditolak = $pengajuans->where('status', 'ditolak')->count();

        if ($request->has('export')) {
            $format = $request->export;
            if ($format === 'excel') {
                return $this->exportExcel($pengajuans);
            } elseif ($format === 'word') {
                return $this->exportWord($pengajuans);
            }
        }

        return view('umku.laporan', compact('total', 'selesai', 'ditolak', 'pengajuans'));
    }

    private function exportExcel($pengajuans)
    {
        $filename = "Laporan_UMKU_ELADILMIL_" . date('Y-m-d') . ".xls";
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$filename\"");

        $output = "<table border='1'>
            <tr>
                <th>No. Pengajuan</th><th>Nama Pemohon</th><th>Asal Instansi</th><th>Jenis Layanan</th><th>Tanggal Pengajuan</th><th>Status</th>
            </tr>";

        foreach ($pengajuans as $p) {
            $output .= "<tr>
                <td>#" . str_pad($p->id, 4, '0', STR_PAD_LEFT) . "</td>
                <td>" . ($p->nama ?? $p->user->name ?? '-') . "</td>
                <td>" . ($p->asal_instansi ?? '-') . "</td>
                <td>" . ucfirst($p->jenis_layanan) . "</td>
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
        $filename = "Laporan_UMKU_ELADILMIL_" . date('Y-m-d') . ".doc";
        header("Content-Type: application/msword");
        header("Content-Disposition: attachment; filename=\"$filename\"");

        echo "<h2 style='text-align:center;'>REKAPITULASI LAPORAN LAYANAN UMKU ELADILMIL</h2>";
        echo "<table border='1'>
            <tr style='background-color: #f2f2f2;'>
                <th>No</th><th>Nama Pemohon</th><th>Instansi</th><th>Layanan</th><th>Tanggal</th><th>Status</th>
            </tr>";

        $no = 1;
        foreach ($pengajuans as $p) {
            echo "<tr>
                <td>{$no}</td>
                <td>" . ($p->nama ?? $p->user->name ?? '-') . "</td>
                <td>" . ($p->asal_instansi ?? '-') . "</td>
                <td>" . ucfirst($p->jenis_layanan) . "</td>
                <td>" . $p->created_at->format('d-m-Y') . "</td>
                <td>" . strtoupper($p->status) . "</td>
            </tr>";
            $no++;
        }
        echo "</table>";
        exit;
    }

    // Detail Pengajuan + Data Pengaturan Kop/Pejabat Surat
    public function detail($id)
    {
        $pengajuan = Pengajuan::with('user')
            ->where('jenis_layanan', '!=', 'sktpd')
            ->findOrFail($id);

        $pengaturanSurat = PengaturanSurat::aktif();

        return view('umku.detail', compact('pengajuan', 'pengaturanSurat'));
    }

    // Fungsi Lanjut Proses Internal + Notifikasi
    public function proses($id)
    {
        $pengajuan = Pengajuan::where('jenis_layanan', '!=', 'sktpd')->findOrFail($id);
        $pengajuan->update(['status' => 'diproses']);

        Notification::create([
            'user_id' => $pengajuan->user_id,
            'pengajuan_id' => $pengajuan->id,
            'judul' => 'Pengajuan Sedang Diproses',
            'pesan' => 'Permohonan layanan ' . $pengajuan->jenis_layanan . ' Anda telah diverifikasi valid dan kini sedang dalam proses internal.',
            'status_tipe' => 'diproses',
        ]);

        return redirect()->back()->with('success', 'Status berhasil diubah ke proses internal.');
    }

    // Fungsi Minta Perbaikan + Notifikasi
    public function mintaPerbaikan(Request $request, $id)
    {
        $request->validate([
            'catatan' => 'required|string'
        ]);

        $pengajuan = Pengajuan::where('jenis_layanan', '!=', 'sktpd')->findOrFail($id);
        $pengajuan->update([
            'status' => 'perbaikan',
            'catatan' => $request->catatan
        ]);

        Notification::create([
            'user_id' => $pengajuan->user_id,
            'pengajuan_id' => $pengajuan->id,
            'judul' => 'Permintaan Perbaikan Berkas',
            'pesan' => 'Petugas meminta perbaikan berkas dengan catatan: "' . $request->catatan . '". Silakan periksa detail dan unggah ulang.',
            'status_tipe' => 'perbaikan',
        ]);

        return redirect()->back()->with('success', 'Peringatan perbaikan berkas telah dikirim ke pemohon.');
    }

    // Fungsi Penolakan + Notifikasi
    public function tolak(Request $request, $id)
    {
        $request->validate([
            'catatan' => 'required|string'
        ]);

        $pengajuan = Pengajuan::where('jenis_layanan', '!=', 'sktpd')->findOrFail($id);
        $pengajuan->update([
            'status' => 'ditolak',
            'catatan' => $request->catatan
        ]);

        Notification::create([
            'user_id' => $pengajuan->user_id,
            'pengajuan_id' => $pengajuan->id,
            'judul' => 'Pengajuan Ditolak',
            'pesan' => 'Mohon maaf, pengajuan Anda ditolak dengan alasan: "' . $request->catatan . '".',
            'status_tipe' => 'ditolak',
        ]);

        return redirect()->back()->with('success', 'Pengajuan ditolak secara permanen.');
    }

    // Fungsi Penyesuaian Jadwal + Notifikasi
    public function ubahJadwal(Request $request, $id)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'catatan' => 'nullable|string',
        ]);

        $pengajuan = Pengajuan::where('jenis_layanan', '!=', 'sktpd')->findOrFail($id);

        $dataUpdate = [
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
        ];

        if ($request->filled('catatan')) {
            $dataUpdate['catatan'] = $request->catatan;
        }

        $pengajuan->update($dataUpdate);

        Notification::create([
            'user_id' => $pengajuan->user_id,
            'pengajuan_id' => $pengajuan->id,
            'judul' => 'Penyesuaian Jadwal Pelaksanaan',
            'pesan' => 'Jadwal kegiatan Anda telah disesuaikan oleh instansi menjadi tanggal ' . $request->tanggal_mulai . '.',
            'status_tipe' => 'info',
        ]);

        return redirect()->back()->with('success', 'Jadwal pelaksanaan berhasil diperbarui.');
    }

    // Fungsi Upload Surat Balasan Manual + Notifikasi
    public function uploadSurat(Request $request, $id)
    {
        $request->validate([
            'surat_balasan' => 'required|file|mimes:pdf|max:2048',
            'catatan' => 'nullable|string',
        ]);

        $pengajuan = Pengajuan::where('jenis_layanan', '!=', 'sktpd')->findOrFail($id);

        if ($pengajuan->surat_balasan && Storage::disk('public')->exists($pengajuan->surat_balasan)) {
            Storage::disk('public')->delete($pengajuan->surat_balasan);
        }

        $path = $request->file('surat_balasan')->store('pengajuan/surat_balasan', 'public');

        $dataUpdate = [
            'surat_balasan' => $path,
            'status' => 'selesai',
        ];

        if ($request->filled('catatan')) {
            $dataUpdate['catatan'] = $request->catatan;
        }

        $pengajuan->update($dataUpdate);

        Notification::create([
            'user_id' => $pengajuan->user_id,
            'pengajuan_id' => $pengajuan->id,
            'judul' => 'Pengajuan Selesai & Disetujui',
            'pesan' => 'Permohonan Anda telah disetujui! Surat balasan resmi sudah diterbitkan, silahkan unduh melalui detail pengajuan.',
            'status_tipe' => 'selesai',
        ]);

        return redirect()->back()->with('success', 'Surat balasan berhasil diunggah.');
    }

    // Menghapus surat balasan
    public function hapusSurat($id)
    {
        $pengajuan = Pengajuan::where('jenis_layanan', '!=', 'sktpd')->findOrFail($id);

        if ($pengajuan->surat_balasan && Storage::disk('public')->exists($pengajuan->surat_balasan)) {
            Storage::disk('public')->delete($pengajuan->surat_balasan);
        }

        $pengajuan->update([
            'surat_balasan' => null,
            'status' => 'diproses',
            'catatan' => 'Surat balasan dibatalkan/dihapus oleh petugas untuk diperbaiki.'
        ]);

        return redirect()->back()->with('success', 'Surat balasan berhasil dihapus. Status dikembalikan ke proses internal.');
    }

    // =========================================================================
    // PENGATURAN KOP, NAMA PENGADILAN, PEJABAT TTD, CAP & GENERATOR SURAT PDF
    // =========================================================================

    public function pengaturanSurat()
    {
        $pengaturan = PengaturanSurat::aktif();
        return view('umku.pengaturan-surat', compact('pengaturan'));
    }

    public function simpanPengaturanSurat(Request $request)
    {
        $request->validate([
            'nama_dilmilti'     => ['required', 'string', 'max:255'],
            'nama_satker'       => ['required', 'string', 'max:255'],
            'nama_satker_surat' => ['required', 'string', 'max:255'],
            'kode_surat_satker' => ['required', 'string', 'max:100'],
            'kota_surat'        => ['required', 'string', 'max:100'],
            'alamat_satker'     => ['required', 'string', 'max:255'],
            'telepon_satker'    => ['nullable', 'string', 'max:100'],
            'email_satker'      => ['nullable', 'string', 'max:150'],
            'website_satker'    => ['nullable', 'string', 'max:150'],
            'jabatan'           => ['required', 'string', 'max:255'],
            'pangkat_korps'     => ['nullable', 'string', 'max:100'],
            'nama_pejabat'      => ['required', 'string', 'max:255'],
            'nrp'               => ['nullable', 'string', 'max:50'],
            'file_logo'         => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
            'file_ttd'          => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
            'file_cap'          => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
        ]);

        $pengaturan = PengaturanSurat::aktif();

        foreach ([
            'file_logo' => 'hapus_logo',
            'file_ttd'  => 'hapus_ttd',
            'file_cap'  => 'hapus_cap',
        ] as $field => $hapusFlag) {
            if ($request->boolean($hapusFlag) && $pengaturan->$field) {
                Storage::disk('public')->delete($pengaturan->$field);
                $pengaturan->$field = null;
            }
            if ($request->hasFile($field)) {
                if ($pengaturan->$field) {
                    Storage::disk('public')->delete($pengaturan->$field);
                }
                $pengaturan->$field = $request->file($field)->store('pengaturan-surat', 'public');
            }
        }

        $pengaturan->fill($request->only([
            'nama_dilmilti',
            'nama_satker',
            'nama_satker_surat',
            'kode_surat_satker',
            'kota_surat',
            'alamat_satker',
            'telepon_satker',
            'email_satker',
            'website_satker',
            'jabatan',
            'pangkat_korps',
            'nama_pejabat',
            'nrp',
        ]));
        $pengaturan->save();

        return redirect()->route('umku.pengaturan-surat')
            ->with('success', 'Pengaturan kop surat, nama pengadilan, pejabat penandatangan, TTD, dan cap dinas berhasil disimpan.');
    }

    private function formatTanggalIndonesia(?string $tanggal): string
    {
        if (!$tanggal) {
            return '-';
        }

        $bulanIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $dt = Carbon::parse($tanggal);
        return $dt->day . ' ' . $bulanIndo[$dt->month] . ' ' . $dt->year;
    }

    private function buatPdfSuratBalasan(Pengajuan $pengajuan, array $input)
    {
        $pengaturan = PengaturanSurat::aktif();

        $toBase64 = function (?string $relativePath) {
            if (!$relativePath || !Storage::disk('public')->exists($relativePath)) {
                return null;
            }
            $fullPath = Storage::disk('public')->path($relativePath);
            $mime = mime_content_type($fullPath) ?: 'image/png';
            return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($fullPath));
        };

        $logoBase64 = $toBase64($pengaturan->file_logo);
        if (!$logoBase64) {
            foreach (['images/logo.png', 'images/logo-dilmil.png', 'images/logo.jpg'] as $fallback) {
                if (file_exists(public_path($fallback))) {
                    $fullPath = public_path($fallback);
                    $mime = mime_content_type($fullPath) ?: 'image/png';
                    $logoBase64 = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($fullPath));
                    break;
                }
            }
        }

        $pesertaList = [];
        $namaArr    = $input['peserta_nama'] ?? [];
        $jenisIdArr = $input['peserta_jenis_id'] ?? [];
        $nomorArr   = $input['peserta_nomor'] ?? ($input['peserta_nim'] ?? []);

        foreach ($namaArr as $idx => $namaItem) {
            $namaClean    = trim((string) $namaItem);
            $jenisIdClean = trim((string) ($jenisIdArr[$idx] ?? 'NIM'));
            $nomorClean   = trim((string) ($nomorArr[$idx] ?? ''));

            if ($namaClean !== '') {
                $tampilNomor = ($jenisIdClean !== '' && strtolower($jenisIdClean) !== 'tanpa' && $nomorClean !== '' && $nomorClean !== '-');
                $pesertaList[] = [
                    'nama'     => $namaClean,
                    'jenis_id' => $tampilNomor ? $jenisIdClean : null,
                    'nomor'    => $tampilNomor ? $nomorClean : null,
                ];
            }
        }

        if (empty($pesertaList)) {
            $pesertaList[] = [
                'nama'     => $pengajuan->nama,
                'jenis_id' => null,
                'nomor'    => null,
            ];
        }

        $instansiSurat = trim((string) ($input['instansi_surat'] ?? '')) ?: $pengajuan->asal_instansi;
        $sebutanPeserta = trim((string) ($input['sebutan_peserta'] ?? ''))
            ?: ($pengajuan->jenis_layanan === 'penelitian' ? 'Peneliti / Mahasiswa/i' : 'Mahasiswa/i');
        $jenisKegiatanSurat = trim((string) ($input['jenis_kegiatan_surat'] ?? ''))
            ?: ($pengajuan->jenis_layanan === 'penelitian' ? 'Penelitian / Pengambilan Data' : 'Praktek Kerja Lapangan');

        $tglMulai   = $input['tanggal_mulai_surat'] ?? $pengajuan->tanggal_mulai;
        $tglSelesai = array_key_exists('tanggal_selesai_surat', $input)
            ? $input['tanggal_selesai_surat']
            : $pengajuan->tanggal_selesai;

        return Pdf::loadView('pdf.surat-balasan-umku', [
            'pengajuan'             => $pengajuan,
            'pengaturan'            => $pengaturan,
            'instansiSurat'         => $instansiSurat,
            'sebutanPeserta'        => $sebutanPeserta,
            'jenisKegiatanSurat'    => $jenisKegiatanSurat,
            'nomorSurat'            => $input['nomor_surat'] ?? '   /' . $pengaturan->kode_surat_satker . '/HM2.1.4/' . date('m/Y'),
            'sifatSurat'            => $input['sifat_surat'] ?? 'Biasa.',
            'lampiranSurat'         => $input['lampiran_surat'] ?? '-',
            'halSurat'              => $input['hal_surat'] ?? 'Persetujuan Izin Kerja Praktik.',
            'tanggalSuratFormatted' => $this->formatTanggalIndonesia($input['tanggal_surat'] ?? now()->toDateString()),
            'tujuanYth'             => $input['tujuan_yth'] ?? ('Yth. Pimpinan ' . $instansiSurat),
            'alamatTujuan'          => $input['alamat_tujuan'] ?? $pengaturan->kota_surat,
            'nomorSuratPemohon'     => $input['nomor_surat_pemohon'] ?? '-',
            'tglSuratPemohonFmt'    => $this->formatTanggalIndonesia($input['tanggal_surat_pemohon'] ?? null),
            'perihalSuratPemohon'   => $input['perihal_surat_pemohon'] ?? 'Permohonan Ijin Kerja Praktik',
            'tglMulaiFmt'           => $this->formatTanggalIndonesia($tglMulai),
            'tglSelesaiFmt'         => $tglSelesai ? $this->formatTanggalIndonesia($tglSelesai) : null,
            'pesertaList'           => $pesertaList,
            'logoBase64'            => $logoBase64,
            'ttdBase64'             => $toBase64($pengaturan->file_ttd),
            'capBase64'             => $toBase64($pengaturan->file_cap),
        ])->setPaper('a4', 'portrait');
    }

    public function pratinjauSuratOtomatis(Request $request, $id)
    {
        $pengajuan = Pengajuan::where('jenis_layanan', '!=', 'sktpd')->findOrFail($id);
        $pdf = $this->buatPdfSuratBalasan($pengajuan, $request->all());

        return $pdf->stream('Pratinjau-Surat-Balasan-' . $pengajuan->id . '.pdf');
    }

    public function generateSuratOtomatis(Request $request, $id)
    {
        $request->validate([
            'nomor_surat'           => ['required', 'string', 'max:150'],
            'hal_surat'             => ['required', 'string', 'max:255'],
            'tanggal_surat'         => ['required', 'date'],
            'tujuan_yth'            => ['required', 'string', 'max:255'],
            'alamat_tujuan'         => ['required', 'string', 'max:500'],
            'instansi_surat'        => ['required', 'string', 'max:255'],
            'sebutan_peserta'       => ['required', 'string', 'max:100'],
            'jenis_kegiatan_surat'  => ['required', 'string', 'max:150'],
            'nomor_surat_pemohon'   => ['required', 'string', 'max:150'],
            'tanggal_surat_pemohon' => ['required', 'date'],
            'perihal_surat_pemohon' => ['required', 'string', 'max:255'],
            'tanggal_mulai_surat'   => ['required', 'date'],
            'tanggal_selesai_surat' => ['nullable', 'date'],
            'peserta_nama'          => ['required', 'array', 'min:1'],
            'peserta_nama.*'        => ['required', 'string', 'max:255'],
            'peserta_jenis_id.*'    => ['nullable', 'string', 'max:50'],
            'peserta_nomor.*'       => ['nullable', 'string', 'max:100'],
            'catatan'               => ['nullable', 'string', 'max:1000'],
        ]);

        $pengajuan  = Pengajuan::where('jenis_layanan', '!=', 'sktpd')->findOrFail($id);
        $pengaturan = PengaturanSurat::aktif();
        $pdf        = $this->buatPdfSuratBalasan($pengajuan, $request->all());

        $fileName = 'pengajuan/surat_balasan/surat-balasan-' . $pengajuan->id . '-' . time() . '.pdf';
        Storage::disk('public')->put($fileName, $pdf->output());

        if ($pengajuan->surat_balasan && Storage::disk('public')->exists($pengajuan->surat_balasan)) {
            Storage::disk('public')->delete($pengajuan->surat_balasan);
        }

        $catatanAkhir = $request->filled('catatan')
            ? $request->catatan
            : 'Surat balasan resmi (' . $request->nomor_surat . ') telah diterbitkan oleh ' . $pengaturan->nama_satker_surat . '.';

        $pengajuan->update([
            'surat_balasan' => $fileName,
            'status'        => 'selesai',
            'catatan'       => $catatanAkhir,
        ]);

        Notification::create([
            'user_id'      => $pengajuan->user_id,
            'pengajuan_id' => $pengajuan->id,
            'judul'        => 'Pengajuan Selesai & Disetujui',
            'pesan'        => 'Permohonan Anda telah disetujui! Surat balasan resmi sudah diterbitkan, silahkan unduh melalui detail pengajuan.',
            'status_tipe'  => 'selesai',
        ]);

        return redirect()->route('umku.detail', $pengajuan->id)
            ->with('success', 'Surat balasan resmi berhasil dibuat dan dikirim ke pemohon!');
    }
}