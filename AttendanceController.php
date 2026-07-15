<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Notification;
use App\Models\WorkSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AttendanceController extends Controller
{
    public function karyawanIndex()
    {
        $user = Auth::user();
        $today = Carbon::today();
        $setting = WorkSetting::getSettings();
        
        $todayAttendance = $user->getTodayAttendance();
        $hasCheckedIn = $user->hasCheckedInToday();
        $hasCheckedOut = $user->hasCheckedOutToday();
        $canCheckOut = $hasCheckedIn && !$hasCheckedOut;
        
        return view('karyawan.absensi', compact(
            'todayAttendance',
            'hasCheckedIn',
            'hasCheckedOut',
            'canCheckOut',
            'setting'
        ));
    }

    public function checkIn(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today();
        
        $validator = Validator::make($request->all(), [
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'address' => 'required|string',
            'photo' => 'required|string',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak lengkap',
                'errors' => $validator->errors()
            ], 422);
        }
        
        if ($user->hasCheckedInToday()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan absen masuk hari ini'
            ], 400);
        }
        
        $setting = WorkSetting::getSettings();
        $distance = $this->calculateDistance(
            $setting->office_latitude,
            $setting->office_longitude,
            $request->latitude,
            $request->longitude
        );
        
        if ($distance > $setting->radius) {
            return response()->json([
                'success' => false,
                'message' => 'Anda berada di luar radius kantor. Jarak: ' . round($distance) . ' meter'
            ], 400);
        }
        
        $photoPath = $this->saveSelfiePhoto($request->photo, $user->id, 'checkin');
        
        $checkInTime = Carbon::now();
        $officeCheckIn = Carbon::parse($setting->check_in_time);
        $lateMinutes = $checkInTime->diffInMinutes($officeCheckIn);
        $status = $lateMinutes > $setting->late_threshold ? 'terlambat' : 'hadir';
        
        $attendance = Attendance::create([
            'user_id' => $user->id,
            'date' => $today,
            'check_in_time' => $checkInTime,
            'status' => $status,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'location_address' => $request->address,
            'selfie_photo' => $photoPath,
        ]);
        
        Notification::create([
            'user_id' => $user->id,
            'title' => 'Absensi Masuk',
            'message' => "Anda berhasil absen masuk pada {$checkInTime->format('H:i')} dengan status " . ($status == 'terlambat' ? 'Terlambat' : 'Hadir'),
            'type' => 'attendance',
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Absen masuk berhasil',
            'data' => $attendance
        ]);
    }

    public function checkOut(Request $request)
    {
        $user = Auth::user();
        $today = Carbon::today();
        
        $validator = Validator::make($request->all(), [
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'address' => 'required|string',
            'photo' => 'required|string',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak lengkap',
                'errors' => $validator->errors()
            ], 422);
        }
        
        $attendance = $user->getTodayAttendance();
        if (!$attendance) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum melakukan absen masuk'
            ], 400);
        }
        
        if ($attendance->check_out_time) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan absen pulang hari ini'
            ], 400);
        }
        
        $setting = WorkSetting::getSettings();
        $distance = $this->calculateDistance(
            $setting->office_latitude,
            $setting->office_longitude,
            $request->latitude,
            $request->longitude
        );
        
        if ($distance > $setting->radius) {
            return response()->json([
                'success' => false,
                'message' => 'Anda berada di luar radius kantor. Jarak: ' . round($distance) . ' meter'
            ], 400);
        }
        
        $photoPath = $this->saveSelfiePhoto($request->photo, $user->id, 'checkout');
        
        $checkOutTime = Carbon::now();
        $attendance->update([
            'check_out_time' => $checkOutTime,
            'selfie_photo' => $photoPath,
        ]);
        
        Notification::create([
            'user_id' => $user->id,
            'title' => 'Absensi Pulang',
            'message' => "Anda berhasil absen pulang pada {$checkOutTime->format('H:i')}",
            'type' => 'attendance',
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Absen pulang berhasil',
            'data' => $attendance
        ]);
    }

    public function riwayat()
    {
        $user = Auth::user();
        return view('karyawan.riwayat', compact('user'));
    }

    public function riwayatData(Request $request)
    {
        $user = Auth::user();
        $query = Attendance::where('user_id', $user->id);

        if ($request->start_date) {
            $query->whereDate('date', '>=', $request->start_date);
        }
        if ($request->end_date) {
            $query->whereDate('date', '<=', $request->end_date);
        }
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('status', 'like', "%{$request->search}%")
                  ->orWhere('date', 'like', "%{$request->search}%");
            });
        }

        $data = $query->orderBy('date', 'desc')->paginate(10);
        return response()->json($data);
    }

    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // meter
        
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        
        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon/2) * sin($dLon/2);
             
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        
        return $earthRadius * $c;
    }

    private function saveSelfiePhoto($base64, $userId, $type)
    {
        $imageData = explode(',', $base64);
        $image = base64_decode($imageData[1]);
        
        $filename = $type . '_' . $userId . '_' . Carbon::now()->format('Ymd_His') . '.jpg';
        $path = 'selfies/' . $filename;
        
        Storage::disk('public')->put($path, $image);
        
        return $path;
    }
}