<?php

namespace Database\Seeders;

use App\Models\WorkSetting;
use Illuminate\Database\Seeder;

class WorkSettingSeeder extends Seeder
{
    public function run(): void
    {
        // Cek apakah sudah ada data, jika belum buat
        if (WorkSetting::count() === 0) {
            WorkSetting::create([
                'check_in_time' => '08:00:00',
                'check_out_time' => '17:00:00',
                'late_threshold' => 15,
                'work_days' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'],
                'holidays' => [],
                'office_latitude' => -6.200000,
                'office_longitude' => 106.816666,
                'office_address' => 'Jl. Sudirman No. 1, Jakarta',
                'radius' => 100,
            ]);
        }
    }
}