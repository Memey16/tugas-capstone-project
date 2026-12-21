<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Layanan;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        $layanans = [
            [
                'nama_layanan' => 'Magang / Praktik Kerja',
                'deskripsi' => 'Pengajuan permohonan kegiatan magang, prakerin, atau kerja praktik bagi siswa sekolah menengah dan mahasiswa.',
                'persyaratan' => "1. Surat Pengantar Instansi/Kampus\n2. Fotokopi KTP/KTM\n3. Pas Foto Terbaru",
                'is_active' => 1,
            ],
            [
                'nama_layanan' => 'Penelitian / Riset Akademik',
                'deskripsi' => 'Pengajuan izin riset atau pengambilan data instansi untuk keperluan penyusunan tugas akhir, skripsi, tesis, maupun jurnal.',
                'persyaratan' => "1. Surat Permohonan Izin Riset\n2. Proposal Penelitian\n3. Surat Pengantar dari Kampus",
                'is_active' => 1,
            ],
        ];

        foreach ($layanans as $item) {
            Layanan::create($item);
        }
    }
}