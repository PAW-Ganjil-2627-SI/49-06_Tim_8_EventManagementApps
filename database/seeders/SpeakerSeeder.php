<?php

namespace Database\Seeders;

use App\Models\Speaker;
use Illuminate\Database\Seeder;

class SpeakerSeeder extends Seeder
{
    public function run(): void
    {
        Speaker::insert([
            [
                'name'           => 'Dr. Budi Santoso, M.Kom',
                'expertise'      => 'Backend Architecture & Laravel',
                'institution'    => 'Universitas Telkom',
                'portfolio_link' => 'https://example.com/budi-santoso',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
            [
                'name'           => 'Siti Rahmawati, S.Ds',
                'expertise'      => 'UI/UX Design & Product Research',
                'institution'    => 'Studio Kreatif Nusantara',
                'portfolio_link' => '[suspicious link removed]',
                'created_at'     => now(),
                'updated_at'     => now(),
            ],
        ]);
    }
}