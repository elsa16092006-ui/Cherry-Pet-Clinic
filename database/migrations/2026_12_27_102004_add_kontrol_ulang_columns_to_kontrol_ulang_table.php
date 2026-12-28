<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kontrol_ulang', function (Blueprint $table) {
            // Kolom untuk verifikasi publik
            if (!Schema::hasColumn('kontrol_ulang', 'kode_reservasi')) {
                $table->string('kode_reservasi', 20)->unique()->after('id_kontrol');
            }

            // Kolom untuk WhatsApp
            if (!Schema::hasColumn('kontrol_ulang', 'no_hp_pemilik')) {
                $table->string('no_hp_pemilik', 20)->nullable()->after('id_staff');
            }

            // Kolom tracking
            if (!Schema::hasColumn('kontrol_ulang', 'jumlah_reschedule')) {
                $table->integer('jumlah_reschedule')->default(0)->after('status_kontrol');
            }

            if (!Schema::hasColumn('kontrol_ulang', 'terakhir_dihubungi')) {
                $table->dateTime('terakhir_dihubungi')->nullable()->after('jumlah_reschedule');
            }

            if (!Schema::hasColumn('kontrol_ulang', 'konfirmasi_hadir_at')) {
                $table->dateTime('konfirmasi_hadir_at')->nullable()->after('terakhir_dihubungi');
            }

            // Kolom sumber
            if (!Schema::hasColumn('kontrol_ulang', 'sumber')) {
                $table->string('sumber', 20)->default('admin')->after('konfirmasi_hadir_at');
            }

            // Soft delete
            if (!Schema::hasColumn('kontrol_ulang', 'deleted_at')) {
                $table->softDeletes()->after('sumber');
            }
        });
    }

    public function down(): void
    {
        Schema::table('kontrol_ulang', function (Blueprint $table) {
            $table->dropColumn([
                'kode_reservasi',
                'no_hp_pemilik',
                'jumlah_reschedule',
                'terakhir_dihubungi',
                'konfirmasi_hadir_at',
                'sumber',
                'deleted_at',
            ]);
        });
    }
};