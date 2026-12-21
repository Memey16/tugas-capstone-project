<?php

namespace App\Http\Controllers\Pemohon;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengajuan;

class DashboardController extends Controller
{
    // Ubah nama fungsi dari dashboard() menjadi index() sesuai permintaan error
    public function index()
    {
        $userId = auth()->id();

        // Hitung statistik khusus untuk pemohon yang sedang login
        $totalPengajuan = Pengajuan::where('user_id', $userId)->count();
        $menunggu = Pengajuan::where('user_id', $userId)->where('status', 'menunggu')->count();
        $diproses = Pengajuan::where('user_id', $userId)->where('status', 'diproses')->count();
        $selesai = Pengajuan::where('user_id', $userId)->where('status', 'selesai')->count();

        // Ambil 5 riwayat pengajuan terakhir milik pemohon
        $pengajuanTerbaru = Pengajuan::where('user_id', $userId)->latest()->take(5)->get();

        return view('pemohon.dashboard', compact(
            'totalPengajuan', 'menunggu', 'diproses', 'selesai', 'pengajuanTerbaru'
        ));
    }
}