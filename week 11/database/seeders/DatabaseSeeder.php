<?php

namespace Database\Seeders;

use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat user default untuk testing JWT
        User::query()->updateOrCreate(
            ['email' => 'admin@tokomadura.com'],
            [
                'name'     => 'Admin Toko Madura',
                'email'    => 'admin@tokomadura.com',
                'password' => Hash::make('password123'),
            ],
        );

        // Buat contoh data programs
        $programs = [
            ['name' => 'Program Sembako Murah',    'description' => 'Program diskon untuk produk sembako setiap hari Senin.'],
            ['name' => 'Program Loyalitas',         'description' => 'Program poin reward untuk pelanggan setia.'],
            ['name' => 'Program Grosir Mingguan',   'description' => 'Program khusus pembelian grosir setiap Sabtu.'],
        ];

        foreach ($programs as $program) {
            Program::query()->updateOrCreate(
                ['name' => $program['name']],
                $program,
            );
        }
    }
}
