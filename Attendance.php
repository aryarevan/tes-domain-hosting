<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date',
        'check_in_time',
        'check_out_time',
        'status',
        'latitude',
        'longitude',
        'location_address',
        'selfie_photo',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isLate()
    {
        $setting = WorkSetting::first();
        if (!$setting || !$this->check_in_time) return false;
        
        $checkInTime = Carbon::parse($this->check_in_time);
        $officeCheckIn = Carbon::parse($setting->check_in_time);
        $lateThreshold = $setting->late_threshold;
        
        return $checkInTime->diffInMinutes($officeCheckIn) > $lateThreshold;
    }

    public function getStatusText()
    {
        $statuses = [
            'hadir' => 'Hadir',
            'terlambat' => 'Terlambat',
            'izin' => 'Izin',
            'sakit' => 'Sakit',
            'cuti' => 'Cuti',
            'tidak_hadir' => 'Tidak Hadir',
        ];
        return $statuses[$this->status] ?? $this->status;
    }

    public function getStatusBadgeColor()
    {
        $colors = [
            'hadir' => 'success',
            'terlambat' => 'warning',
            'izin' => 'info',
            'sakit' => 'danger',
            'cuti' => 'primary',
            'tidak_hadir' => 'secondary',
        ];
        return $colors[$this->status] ?? 'secondary';
    }
}