<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permintaan_jadwal_ulang', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('kontrol_ulang_id');
            $table->foreign('kontrol_ulang_id')
                  ->references('id')
                  ->on('kontrol_ulang')
                  ->cascadeOnDelete();

            $table->date('jadwal_lama_tanggal');
            $table->time('jadwal_lama_jam');
            $table->date('jadwal_baru_tanggal');
            $table->time('jadwal_baru_jam');

            $table->text('alasan_perubahan');
            $table->enum('pengubah', ['admin', 'pet_owner'])->default('pet_owner');

            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');

            $table->text('catatan_admin')->nullable();
            $table->timestamp('diproses_pada')->nullable();

            $table->unsignedBigInteger('diproses_oleh')->nullable();
            $table->foreign('diproses_oleh')
                  ->references('id')
                  ->on('users')
                  ->nullOnDelete();

            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('kontrol_ulang_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permintaan_jadwal_ulang');
    }
};