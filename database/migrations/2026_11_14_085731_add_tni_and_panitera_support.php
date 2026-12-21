<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Perluas pilihan enum role pada tabel users
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('pemohon', 'pemohon_tni', 'panitera', 'umum_keuangan', 'admin_ptip') NOT NULL DEFAULT 'pemohon'");

        // 2. Tambahkan kolom identitas militer pada tabel users
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'nrp')) {
                $table->string('nrp')->nullable()->after('nomor_identitas');
            }
            if (!Schema::hasColumn('users', 'pangkat_korps')) {
                $table->string('pangkat_korps')->nullable()->after('nrp');
            }
            if (!Schema::hasColumn('users', 'kesatuan')) {
                $table->string('kesatuan')->nullable()->after('pangkat_korps');
            }
        });

        // 3. Terapkan perubahan kolom ke tabel 'pengajuan' maupun 'pengajuans'
        foreach (['pengajuan', 'pengajuans'] as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    if (Schema::hasColumn($tableName, 'asal_instansi')) {
                        $table->string('asal_instansi')->nullable()->change();
                    }
                    if (Schema::hasColumn($tableName, 'program_studi')) {
                        $table->string('program_studi')->nullable()->change();
                    }
                    if (Schema::hasColumn($tableName, 'tanggal_mulai')) {
                        $table->date('tanggal_mulai')->nullable()->change();
                    }
                    if (Schema::hasColumn($tableName, 'file_ktp')) {
                        $table->string('file_ktp')->nullable()->change();
                    }

                    if (!Schema::hasColumn($tableName, 'nrp')) {
                        $table->string('nrp')->nullable()->after('nomor_telepon');
                    }
                    if (!Schema::hasColumn($tableName, 'pangkat_korps')) {
                        $table->string('pangkat_korps')->nullable()->after('nrp');
                    }
                    if (!Schema::hasColumn($tableName, 'jabatan')) {
                        $table->string('jabatan')->nullable()->after('pangkat_korps');
                    }
                    if (!Schema::hasColumn($tableName, 'kesatuan')) {
                        $table->string('kesatuan')->nullable()->after('jabatan');
                    }
                    if (!Schema::hasColumn($tableName, 'keperluan')) {
                        $table->text('keperluan')->nullable()->after('kesatuan');
                    }
                    if (!Schema::hasColumn($tableName, 'file_kta')) {
                        $table->string('file_kta')->nullable()->after('file_surat');
                    }
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['pengajuan', 'pengajuans'] as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    $cols = array_filter([
                        'nrp', 'pangkat_korps', 'jabatan', 'kesatuan', 'keperluan', 'file_kta'
                    ], fn($col) => Schema::hasColumn($tableName, $col));

                    if (!empty($cols)) {
                        $table->dropColumn($cols);
                    }
                });
            }
        }

        Schema::table('users', function (Blueprint $table) {
            $cols = array_filter(['nrp', 'pangkat_korps', 'kesatuan'], fn($col) => Schema::hasColumn('users', $col));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });

        DB::table('users')->whereIn('role', ['pemohon_tni', 'panitera'])->update(['role' => 'pemohon']);

        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('pemohon', 'admin_ptip', 'umum_keuangan') NOT NULL DEFAULT 'pemohon'");
    }
};