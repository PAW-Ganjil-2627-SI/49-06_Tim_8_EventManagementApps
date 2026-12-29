<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        Event::insert([
            [
                'judul'      => 'Workshop Laravel Fullstack',
                'kategori'   => 'Workshop',
                'durasi'     => '180 Menit',
                'deskripsi'  => 'Pelatihan membangun aplikasi web terintegrasi menggunakan Laravel.',
                'materi'     => "1. Routing & Middleware\n2. Eloquent Relasi Tabel\n3. Blade & Validasi",
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul'      => 'Seminar Nasional UI/UX Design',
                'kategori'   => 'Seminar',
                'durasi'     => '120 Menit',
                'deskripsi'  => 'Membahas prinsip desain antarmuka modern untuk aplikasi web.',
                'materi'     => "1. Design Thinking\n2. Wireframing\n3. Usability Testing",
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}