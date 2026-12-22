<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('staff')->insertOrIgnore([
            'id_staff' => 1,
            'nama_staff' => 'Admin Cherry',
            'email' => 'admin@cherrypetclinic.com',
            'password_hash' => Hash::make('password123'),
            'role' => 'admin',
            'email_terverifikasi' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('dokter')->insertOrIgnore([
            [
                'id_dokter' => 1,
                'nama_dokter' => 'drh. Nadia',
                'spesialisasi' => 'Dokter Hewan Umum',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_dokter' => 2,
                'nama_dokter' => 'drh. Rina',
                'spesialisasi' => 'Bedah & Penyakit Dalam',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_dokter' => 3,
                'nama_dokter' => 'drh. Andi',
                'spesialisasi' => 'Vaksinasi & Nutrisi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        DB::table('layanan')->insertOrIgnore([
            [
                'id_layanan' => 1,
                'nama_layanan' => 'Pemeriksaan umum',
                'deskripsi' => 'Pemeriksaan kesehatan rutin hewan peliharaan',
                'harga' => 75000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_layanan' => 2,
                'nama_layanan' => 'Vaksinasi',
                'deskripsi' => 'Pemberian vaksin lengkap untuk kucing dan anjing',
                'harga' => 150000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_layanan' => 3,
                'nama_layanan' => 'Konsultasi',
                'deskripsi' => 'Konsultasi gizi, perawatan, dan perilaku hewan',
                'harga' => 50000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $this->call([
            LandingSeeder::class,
        ]);
    }
}
