<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('log_tindak_lanjut', function (Blueprint $table) {
            // Kolom waktu (dari standar, belum ada di M2)
            if (!Schema::hasColumn('log_tindak_lanjut', 'waktu')) {
                $table->dateTime('waktu')->after('catatan');
            }

            // Kolom jenis_tindakan (dari M2, belum ada di standar)
            if (!Schema::hasColumn('log_tindak_lanjut', 'jenis_tindakan')) {
                $table->string('jenis_tindakan', 50)->nullable()->after('waktu');
            }

            // Kolom petugas (dari M2, belum ada di standar)
            if (!Schema::hasColumn('log_tindak_lanjut', 'petugas')) {
                $table->string('petugas', 100)->nullable()->after('jenis_tindakan');
            }

            // Kolom data_tambahan (dari M2, belum ada di standar)
            if (!Schema::hasColumn('log_tindak_lanjut', 'data_tambahan')) {
                $table->text('data_tambahan')->nullable()->after('petugas');
            }
        });
    }

    public function down(): void
    {
        Schema::table('log_tindak_lanjut', function (Blueprint $table) {
            $table->dropColumn([
                'waktu',
                'jenis_tindakan',
                'petugas',
                'data_tambahan',
            ]);
        });
    }
};