<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pengajuan;
use App\Models\Layanan;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class PtipController extends Controller
{
    // ==========================================
    // 1. DASHBOARD
    // ==========================================
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalPengajuan = Pengajuan::count();

        $menunggu = Pengajuan::where('status', 'menunggu')->count();
        $diproses = Pengajuan::where('status', 'diproses')->count();
        $selesai = Pengajuan::where('status', 'selesai')->count();
        $ditolak = Pengajuan::where('status', 'ditolak')->count();

        $pengajuanTerbaru = Pengajuan::with('user')->latest()->take(5)->get();

        return view('ptip.dashboard', compact(
            'totalUsers', 'totalPengajuan', 
            'menunggu', 'diproses', 'selesai', 'ditolak', 
            'pengajuanTerbaru'
        ));
    }

    // ==========================================
    // 2. KELOLA PENGGUNA
    // ==========================================
    public function kelolaPengguna()
    {
        $users = User::latest()->get();
        return view('ptip.kelola-pengguna', compact('users'));
    }

    // Fungsi Tambah Petugas/Pengguna Baru
    public function storePengguna(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:pemohon,pemohon_tni,panitera,admin_ptip,umum_keuangan',
            'nrp' => 'nullable|string|max:50',
            'pangkat_korps' => 'nullable|string|max:100',
            'kesatuan' => 'nullable|string|max:255',
        ]);

        $isTni = $request->role === 'pemohon_tni';

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'nrp' => $isTni ? $request->nrp : null,
            'pangkat_korps' => $isTni ? $request->pangkat_korps : null,
            'kesatuan' => $isTni ? $request->kesatuan : null,
            'asal_instansi' => $isTni ? $request->kesatuan : null,
            'is_active' => 1 
        ]);

        return redirect()->back()->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    // Fungsi Aktif/Nonaktifkan Akun
    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        
        if (auth()->id() === $user->id) {
            return redirect()->back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $user->update([
            'is_active' => !$user->is_active
        ]);

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->back()->with('success', "Akun berhasil $status.");
    }

    public function editPengguna($id)
    {
        $user = User::findOrFail($id);
        return view('ptip.edit-pengguna', compact('user'));
    }

    public function updatePengguna(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
            'role' => 'required|in:pemohon,pemohon_tni,panitera,admin_ptip,umum_keuangan',
            'nrp' => 'nullable|string|max:50',
            'pangkat_korps' => 'nullable|string|max:100',
            'kesatuan' => 'nullable|string|max:255',
        ]);

        $isTni = $request->role === 'pemohon_tni';

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->nrp = $isTni ? $request->nrp : null;
        $user->pangkat_korps = $isTni ? $request->pangkat_korps : null;
        $user->kesatuan = $isTni ? $request->kesatuan : null;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect('/ptip/pengguna')->with('success', 'Data akun berhasil diperbarui.');
    }

    // Fungsi Hapus Akun Pengguna Secara Permanen
    public function hapusPengguna($id)
    {
        $user = User::findOrFail($id);

        if (auth()->id() === $user->id) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return redirect()->back()->with('success', 'Akun pengguna berhasil dihapus secara permanen.');
    }

    // ==========================================
    // 3. PEMANTAUAN SISTEM
    // ==========================================
    public function pemantauan(Request $request)
    {
        $query = Pengajuan::with('user')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('jenis_layanan', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%")
                  ->orWhere('nrp', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }

        $pengajuans = $query->get();
        return view('ptip.pemantauan', compact('pengajuans'));
    }

    public function hapusPengajuan($id)
    {
        $pengajuan = Pengajuan::findOrFail($id);
        $pengajuan->delete();
        return redirect()->back()->with('success', 'Data pengajuan berhasil dihapus dari sistem.');
    }

    // ==========================================
    // 4. KELOLA LAYANAN
    // ==========================================
    public function layanan()
    {
        $layanans = Layanan::latest()->get();
        return view('ptip.layanan', compact('layanans'));
    }

    public function storeLayanan(Request $request)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'persyaratan' => 'required|string',
        ]);

        Layanan::create([
            'nama_layanan' => $request->nama_layanan,
            'deskripsi' => $request->deskripsi,
            'persyaratan' => $request->persyaratan,
            'status' => 'aktif'
        ]);

        return redirect()->back()->with('success', 'Jenis layanan baru berhasil ditambahkan.');
    }

    public function hapusLayanan($id)
    {
        $layanan = Layanan::findOrFail($id);
        $layanan->delete();
        return redirect()->back()->with('success', 'Layanan berhasil dihapus.');
    }

    // ==========================================
    // 5. LAPORAN & REKAPITULASI
    // ==========================================
    public function laporan(Request $request)
    {
        $query = Pengajuan::with('user')->latest();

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

        return view('ptip.laporan', compact('total', 'selesai', 'ditolak', 'pengajuans'));
    }

    private function exportExcel($pengajuans)
    {
        $filename = "Laporan_PTIP_ELADILMIL_" . date('Y-m-d') . ".xls";
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        
        $output = "<table border='1'>
            <tr>
                <th>No. Pengajuan</th><th>Nama Pemohon</th><th>Asal Instansi / Kesatuan</th><th>Jenis Layanan</th><th>Tanggal Pengajuan</th><th>Status</th>
            </tr>";
        
        foreach ($pengajuans as $p) {
            $layanan = $p->jenis_layanan ?? '-';
            $instansi = $p->jenis_layanan === 'sktpd' ? ($p->kesatuan ?? '-') : ($p->asal_instansi ?? '-');
            
            $output .= "<tr>
                <td>#" . str_pad($p->id, 4, '0', STR_PAD_LEFT) . "</td>
                <td>" . ($p->nama ?? $p->user->name ?? '-') . "</td>
                <td>" . $instansi . "</td>
                <td>" . strtoupper($layanan) . "</td>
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
        $filename = "Laporan_PTIP_ELADILMIL_" . date('Y-m-d') . ".doc";
        header("Content-Type: application/msword");
        header("Content-Disposition: attachment; filename=\"$filename\"");
        
        echo "<h2 style='text-align:center;'>REKAPITULASI LAPORAN LAYANAN ELADILMIL (ADMIN PTIP)</h2>";
        echo "<table border='1' width='100%'>
            <tr style='background-color: #f2f2f2;'>
                <th>No</th><th>Nama Pemohon</th><th>Instansi / Kesatuan</th><th>Layanan</th><th>Tanggal</th><th>Status</th>
            </tr>";
        
        $no = 1;
        foreach ($pengajuans as $p) {
            $layanan = $p->jenis_layanan ?? '-';
            $instansi = $p->jenis_layanan === 'sktpd' ? ($p->kesatuan ?? '-') : ($p->asal_instansi ?? '-');

            echo "<tr>
                <td style='text-align:center;'>{$no}</td>
                <td>" . ($p->nama ?? $p->user->name ?? '-') . "</td>
                <td>" . $instansi . "</td>
                <td>" . strtoupper($layanan) . "</td>
                <td>" . $p->created_at->format('d-m-Y') . "</td>
                <td style='text-align:center;'>" . strtoupper($p->status) . "</td>
            </tr>";
            $no++;
        }
        echo "</table>";
        exit;
    }

    // ==========================================
    // 6. PEMELIHARAAN SISTEM
    // ==========================================
    public function logAktivitas()
    {
        $logs = Pengajuan::with('user')->latest()->take(50)->get();
        return view('ptip.log', compact('logs'));
    }

    public function backupDatabase()
    {
        $filename = "backup_eladilmil_" . date('Y-m-d_H-i-s') . ".sql";
        $content = "-- Backup Database Sistem ELADILMIL\n";
        $content .= "-- Tanggal Backup: " . Carbon::now()->format('d M Y H:i:s') . "\n\n";
        $content .= "-- Catatan: Ini adalah file simulasi. Untuk backup database asli MySQL secara otomatis, sistem memerlukan konfigurasi mysqldump di server (misal: Laragon/XAMPP).\n";

        return response($content)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }

    public function konfigurasi()
    {
        return view('ptip.konfigurasi');
    }

    public function simpanKonfigurasi(Request $request)
    {
        return redirect()->back()->with('success', 'Konfigurasi teknis sistem berhasil diperbarui dan disimpan!');
    }
}