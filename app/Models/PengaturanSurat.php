<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengaturanSurat extends Model
{
    use HasFactory;

    protected $table = 'pengaturan_surats';

    protected $fillable = [
        'nama_dilmilti',
        'nama_satker',
        'nama_satker_surat',
        'kode_surat_satker',
        'kota_surat',
        'alamat_satker',
        'telepon_satker',
        'email_satker',
        'website_satker',
        'file_logo',
        'jabatan',
        'pangkat_korps',
        'nama_pejabat',
        'nrp',
        'file_ttd',
        'file_cap',
    ];

    public static function aktif(): self
    {
        return self::firstOrCreate(
            ['id' => 1],
            [
                'nama_dilmilti'     => 'PENGADILAN MILITER TINGGI I MEDAN',
                'nama_satker'       => 'PENGADILAN MILITER I-05 PALEMBANG',
                'nama_satker_surat' => 'Pengadilan Militer I-05 Palembang',
                'kode_surat_satker' => 'KPM.W1-Mil 05',
                'kota_surat'        => 'Palembang',
                'alamat_satker'     => 'Jl. H. Bastari Komplek Ogan Permata Indah (OPI) Jakabaring Palembang',
                'telepon_satker'    => 'Telp/Fax. (0711) - 5620579',
                'email_satker'      => 'palembang.dilmil05@gmail.com',
                'website_satker'    => 'www.dilmil.palembang.go.id',
                'jabatan'           => 'Kepala Pengadilan Militer I-05 Palembang',
                'pangkat_korps'     => 'Mayor Laut (H)',
                'nama_pejabat'      => 'Hendi Rosadi',
                'nrp'               => null,
            ]
        );
    }
}