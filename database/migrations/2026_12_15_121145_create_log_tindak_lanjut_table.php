<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_tindak_lanjut', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('kontrol_ulang_id');
            $table->foreign('kontrol_ulang_id')
                  ->references('id')
                  ->on('kontrol_ulang')
                  ->cascadeOnDelete();

            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->nullOnDelete();

            $table->enum('jenis_tindakan', [
                'hubungi_whatsapp', 'hubungi_telepon', 'ubah_jadwal',
                'konfirmasi_hadir', 'batalkan', 'kirim_pengingat'
            ]);

            $table->enum('hasil_kontak', [
                'diangkat', 'tidak_diangkat', 'bersedia_datang',
                'tidak_bersedia', 'belum_dihubungi'
            ])->default('belum_dihubungi');

            $table->text('catatan')->nullable();
            $table->string('petugas')->nullable();
            $table->json('data_tambahan')->nullable();

            $table->timestamps();

            $table->index(['kontrol_ulang_id', 'created_at']);
            $table->index('jenis_tindakan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_tindak_lanjut');
    }
};