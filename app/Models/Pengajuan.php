<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    use HasFactory;

    protected $table = 'pengajuan';

    protected $fillable = [
        'kode_pengajuan',
        'user_id',
        'jenis_layanan',
        'nama',
        'nomor_telepon',
        'nrp',
        'pangkat_korps',
        'jabatan',
        'kesatuan',
        'keperluan',
        'asal_instansi',
        'program_studi',
        'jumlah_peserta',
        'jenjang_penelitian',
        'tanggal_mulai',
        'tanggal_selesai',
        'file_ktp',
        'file_foto',
        'file_surat',
        'file_kta',
        'catatan',
        'surat_balasan',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}