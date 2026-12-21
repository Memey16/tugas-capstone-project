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
        Schema::create('pengajuan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pengajuan')->unique();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            $table->string('jenis_layanan'); // Kolom yang bikin error tadi
            $table->string('nama');
            $table->string('nomor_telepon');
            $table->string('asal_instansi');
            $table->string('program_studi');
            $table->integer('jumlah_peserta')->default(1);
            $table->string('jenjang_penelitian')->nullable(); // Boleh kosong jika bukan penelitian
            
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable(); // Boleh kosong jika izin sidang/penelitian
            
            $table->string('file_ktp');
            $table->string('file_foto');
            $table->string('file_surat');
            
            $table->text('catatan')->nullable(); // Untuk balasan UMKU
            $table->string('surat_balasan')->nullable(); // Untuk file balasan UMKU
            $table->string('status')->default('menunggu');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokumen_pengajuans');
    }
};
