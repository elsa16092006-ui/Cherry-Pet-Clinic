<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kontrol_ulang', function (Blueprint $table) {
            $table->id();
            $table->string('kode_reservasi')->unique();

            $table->unsignedBigInteger('hewan_id');
            $table->foreign('hewan_id')
                  ->references('id_hewan')          
                  ->on('hewan')
                  ->cascadeOnDelete();

            $table->unsignedBigInteger('pemilik_id');
            $table->foreign('pemilik_id')
                  ->references('id_pemilik')        
                  ->on('pemilik')
                  ->cascadeOnDelete();

            $table->unsignedBigInteger('dokter_id');
            $table->foreign('dokter_id')
                  ->references('id_dokter')         
                  ->on('dokter')
                  ->cascadeOnDelete();

            $table->unsignedBigInteger('pemeriksaan_id')->nullable();
            $table->foreign('pemeriksaan_id')
                  ->references('id_pemeriksaan')    
                  ->on('pemeriksaan')
                  ->nullOnDelete();

            $table->date('tanggal_kontrol');
            $table->time('jam_kontrol');
            $table->text('alasan_kontrol');

            $table->enum('status', [
                'terjadwal', 'belum_datang', 'terlambat', 'selesai', 'dibatalkan'
            ])->default('terjadwal');

            $table->enum('sumber', ['admin', 'pet_owner'])->default('admin');

            $table->string('no_hp_pemilik', 20)->nullable();
            $table->integer('jumlah_reschedule')->default(0);
            $table->timestamp('terakhir_dihubungi')->nullable();

            
            $table->timestamp('konfirmasi_hadir_at')->nullable();

            $table->softDeletes();
            $table->timestamps();

            $table->index(['kode_reservasi', 'no_hp_pemilik']);
            $table->index('tanggal_kontrol');
            $table->index('status');
            $table->index(['pemilik_id', 'status']);
            $table->index(['hewan_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kontrol_ulang');
    }
};