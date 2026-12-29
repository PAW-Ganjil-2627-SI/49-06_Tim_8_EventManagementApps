<?php

namespace Database\Seeders;

use App\Models\TransaksiTiket;
use Illuminate\Database\Seeder;

class TransaksiTiketSeeder extends Seeder
{
    public function run(): void
    {
        TransaksiTiket::insert([
            [
                'tipe_tiket'     => 'Early Bird',
                'harga'          => 150000,
                'kuota_tersedia' => '50 Kursi',
                'nama_lengkap'   => 'Andi Pratama',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'tipe_tiket'     => 'Regular',
                'harga'          => 250000,
                'kuota_tersedia' => '200 Kursi',
                'nama_lengkap'   => 'Dewi Lestari',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ]);
    }
}