<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengingat', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('kontrol_ulang_id');
            $table->foreign('kontrol_ulang_id')
                  ->references('id')
                  ->on('kontrol_ulang')
                  ->cascadeOnDelete();

            $table->enum('jenis', ['h_minus_1', 'hari_h_pagi', 'custom']);

            $table->enum('status', ['terjadwal', 'terkirim', 'gagal', 'dibatalkan'])->default('terjadwal');

            $table->timestamp('waktu_terjadwal')->nullable();
            $table->timestamp('waktu_terkirim')->nullable();

            $table->text('isi_pesan')->nullable();

            $table->integer('jumlah_retry')->default(0);
            $table->text('pesan_error')->nullable();

            $table->timestamps();

            $table->index(['status', 'waktu_terjadwal']);
            $table->index('kontrol_ulang_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengingat');
    }
};