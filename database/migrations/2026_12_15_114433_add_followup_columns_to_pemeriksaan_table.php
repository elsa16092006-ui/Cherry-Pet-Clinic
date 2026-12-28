<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemeriksaan', function (Blueprint $table) {
            
            if (!Schema::hasColumn('pemeriksaan', 'nomor_rekam_medis')) {
                $table->string('nomor_rekam_medis')->nullable()->unique()->after('id_antrean');
            }
            if (!Schema::hasColumn('pemeriksaan', 'status')) {
                $table->enum('status', ['berlangsung','selesai','dibatalkan'])
                      ->default('berlangsung')->after('waktu_selesai');
            }
            if (!Schema::hasColumn('pemeriksaan', 'interval_kontrol_hari')) {
                $table->integer('interval_kontrol_hari')->nullable()->after('perlu_kontrol');
            }
            if (!Schema::hasColumn('pemeriksaan', 'deleted_at')) {
                $table->softDeletes(); 
            }
        });
    }

    public function down(): void
    {
        Schema::table('pemeriksaan', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropUnique(['nomor_rekam_medis']);
            $table->dropColumn(['nomor_rekam_medis','status','interval_kontrol_hari']);
        });
    }
};