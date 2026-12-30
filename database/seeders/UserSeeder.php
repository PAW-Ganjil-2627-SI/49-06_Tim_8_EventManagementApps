<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'nama'     => 'Admin Sistem',
                'password' => Hash::make('password123'),
                'role'     => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'staff@gmail.com'],
            [
                'nama'     => 'Staff Event',
                'password' => Hash::make('password123'),
                'role'     => 'staff',
            ]
        );

        User::updateOrCreate(
            ['email' => 'petugas@gmail.com'],
            [
                'nama'     => 'Petugas Event',
                'password' => Hash::make('password123'),
                'role'     => 'petugas',
            ]
        );
    }
}
