<?php

namespace Database\Seeders;

use App\Models\Peserta;
use Illuminate\Database\Seeder;

class PesertaSeeder extends Seeder
{
    public function run(): void
    {
        Peserta::insert([
            [
                'nama_lengkap' => 'Andi Pratama',
                'instansi'     => 'Universitas Telkom',
                'nomor_kontak' => '081234567890',
                'email'        => 'andi.pratama@example.com',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'nama_lengkap' => 'Dewi Lestari',
                'instansi'     => 'Institut Teknologi Bandung',
                'nomor_kontak' => '082345678901',
                'email'        => 'dewi.lestari@example.com',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
        ]);
    }
}