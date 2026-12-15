<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('staff')->insert([
            'nama_staff' => 'Admin Cherry',
            'email' => 'admin@cherrypetclinic.com',
            'password_hash' => Hash::make('password123'),
            'role' => 'admin',
            'email_terverifikasi' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->call([
            KontrolUlangSeeder::class,
        ]);
    }
}