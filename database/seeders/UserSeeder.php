<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Kampus',
            'email' => 'admin@ruangkita.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $mahasiswa = [
            ['Mahasiswa', 'mahasiswa@ruangkita.test'],
            ['Budi', 'budi@ruangkita.test'],
            ['Sari', 'sari@ruangkita.test'],
            ['Dewi', 'dewi@ruangkita.test'],
            ['Andi', 'andi@ruangkita.test'],
        ];

        foreach ($mahasiswa as [$nama, $email]) {
            User::create([
                'name' => $nama,
                'email' => $email,
                'password' => Hash::make('password'),
                'role' => 'user',
            ]);
        }
    }
}
