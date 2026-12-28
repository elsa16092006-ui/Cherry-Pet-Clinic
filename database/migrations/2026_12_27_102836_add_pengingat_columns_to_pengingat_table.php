<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengingat', function (Blueprint $table) {
            // Konten pesan
            if (!Schema::hasColumn('pengingat', 'isi_pesan')) {
                $table->text('isi_pesan')->nullable()->after('status_kirim');
            }

            // Waktu terkirim
            if (!Schema::hasColumn('pengingat', 'waktu_terkirim')) {
                $table->dateTime('waktu_terkirim')->nullable()->after('isi_pesan');
            }

            // Jumlah retry
            if (!Schema::hasColumn('pengingat', 'jumlah_retry')) {
                $table->integer('jumlah_retry')->default(0)->after('waktu_terkirim');
            }

            // Pesan error
            if (!Schema::hasColumn('pengingat', 'pesan_error')) {
                $table->text('pesan_error')->nullable()->after('jumlah_retry');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pengingat', function (Blueprint $table) {
            $table->dropColumn([
                'isi_pesan',
                'waktu_terkirim',
                'jumlah_retry',
                'pesan_error',
            ]);
        });
    }
};