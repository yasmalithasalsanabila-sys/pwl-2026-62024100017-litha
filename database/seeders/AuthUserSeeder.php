<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@klinik.test'],
            [
                'name' => 'Admin Klinik',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'petugas@klinik.test'],
            [
                'name' => 'Petugas Pendaftaran',
                'password' => Hash::make('petugas12345'),
                'role' => 'registration',
            ]
        );

        User::updateOrCreate(
            ['email' => 'dokter@klinik.test'],
            [
                'name' => 'Dokter Klinik',
                'password' => Hash::make('dokter12345'),
                'role' => 'doctor',
            ]
        );
    }
}