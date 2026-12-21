<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            
            // Gunakan unsignedBigInteger biasa tanpa aturan constrained() yang bikin error
            $table->unsignedBigInteger('user_id'); 
            $table->unsignedBigInteger('pengajuan_id')->nullable();
            
            $table->string('judul');
            $table->text('pesan');
            $table->string('status_tipe')->default('info');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};