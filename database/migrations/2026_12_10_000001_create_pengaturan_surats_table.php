<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan_surats', function (Blueprint $table) {
            $table->id();
            $table->string('nama_dilmilti')->default('PENGADILAN MILITER TINGGI I MEDAN');
            $table->string('nama_satker')->default('PENGADILAN MILITER I-05 PALEMBANG');
            $table->string('nama_satker_surat')->default('Pengadilan Militer I-05 Palembang');
            $table->string('kode_surat_satker')->default('KPM.W1-Mil 05');
            $table->string('kota_surat')->default('Palembang');
            $table->string('alamat_satker')->default('Jl. H. Bastari Komplek Ogan Permata Indah (OPI) Jakabaring Palembang');
            $table->string('telepon_satker')->default('Telp/Fax. (0711) - 5620579');
            $table->string('email_satker')->default('palembang.dilmil05@gmail.com');
            $table->string('website_satker')->default('www.dilmil.palembang.go.id');
            $table->string('file_logo')->nullable();
            $table->string('jabatan')->default('Kepala Pengadilan Militer I-05 Palembang');
            $table->string('pangkat_korps')->nullable();
            $table->string('nama_pejabat')->default('Nama Pejabat Penandatangan');
            $table->string('nrp')->nullable();
            $table->string('file_ttd')->nullable();
            $table->string('file_cap')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan_surats');
    }
};