<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class WorkSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'check_in_time',
        'check_out_time',
        'late_threshold',
        'work_days',
        'holidays',
        'office_latitude',
        'office_longitude',
        'office_address',
        'radius',
    ];

    protected $casts = [
        'work_days' => 'array',
        'holidays' => 'array',
    ];

    // Default attributes untuk mengatasi null di database
    protected $attributes = [
        'work_days' => '["Senin","Selasa","Rabu","Kamis","Jumat"]',
        'holidays' => '[]',
    ];

    public static function getSettings()
    {
        $setting = self::first();
        if (!$setting) {
            $setting = self::create([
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
        return $setting;
    }

    public function getCheckInTimeFormatted()
    {
        return Carbon::parse($this->check_in_time)->format('H:i');
    }

    public function getCheckOutTimeFormatted()
    {
        return Carbon::parse($this->check_out_time)->format('H:i');
    }

    public function isWorkDay($date)
    {
        $dayName = Carbon::parse($date)->locale('id')->dayName;
        return in_array($dayName, $this->work_days ?? []);
    }

    public function isHoliday($date)
    {
        if (!$this->holidays) return false;
        return in_array($date->format('Y-m-d'), $this->holidays);
    }
}