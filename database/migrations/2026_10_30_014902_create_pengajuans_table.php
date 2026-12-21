<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengajuans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('jenis_layanan'); // magang, penelitian, studi-banding, izin-sidang
            $table->string('nama');
            $table->string('nomor_telepon');
            $table->string('asal_instansi');
            $table->string('program_studi');
            $table->integer('jumlah_peserta')->nullable();
            $table->string('jenjang_penelitian')->nullable();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            
            // Path File Upload
            $table->string('file_ktp');
            $table->string('file_foto');
            $table->string('file_surat');
            
            // Status alur: pending (menunggu UMKU), diproses_umku, disetujui, ditolak
            $table->string('status')->default('Menunggu Verifikasi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuans');
    }
};
