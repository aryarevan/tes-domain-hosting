<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@absensi.com',
            'password' => Hash::make('password123'),
            'phone' => '081234567890',
            'position' => 'Manager',
            'division' => 'IT',
            'address' => 'Jl. Contoh No. 123, Jakarta',
            'role' => 'admin',
        ]);

        // Karyawan
        $karyawans = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@absensi.com',
                'phone' => '081234567891',
                'position' => 'Staff',
                'division' => 'Marketing',
                'address' => 'Jl. Contoh No. 124, Jakarta',
            ],
            [
                'name' => 'Siti Rahayu',
                'email' => 'siti@absensi.com',
                'phone' => '081234567892',
                'position' => 'Staff',
                'division' => 'Keuangan',
                'address' => 'Jl. Contoh No. 125, Jakarta',
            ],
            [
                'name' => 'Ahmad Hidayat',
                'email' => 'ahmad@absensi.com',
                'phone' => '081234567893',
                'position' => 'Supervisor',
                'division' => 'Operasional',
                'address' => 'Jl. Contoh No. 126, Jakarta',
            ],
        ];

        foreach ($karyawans as $karyawan) {
            User::create(array_merge($karyawan, [
                'password' => Hash::make('password123'),
                'role' => 'karyawan',
            ]));
        }
    }
}