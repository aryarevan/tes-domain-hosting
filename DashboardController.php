<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Models\WorkSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isAdmin()) {
            return $this->adminDashboard();
        }
        
        return $this->karyawanDashboard();
    }

    // ============================================================
    // DASHBOARD ADMIN
    // ============================================================
    private function adminDashboard()
    {
        $today = Carbon::today();
        $month = Carbon::now()->month;
        $year = Carbon::now()->year;

        // Total karyawan
        $totalKaryawan = User::where('role', 'karyawan')->count();

        // Hitung hadir & terlambat dari Attendance hari ini
        $hadirHariIni = Attendance::whereDate('date', $today)->where('status', 'hadir')->count();
        $terlambatHariIni = Attendance::whereDate('date', $today)->where('status', 'terlambat')->count();

        // Hitung izin, sakit, cuti dari LeaveRequest yang disetujui dan mencakup hari ini
        $izinHariIni = LeaveRequest::where('status', 'approved')
            ->where('type', 'izin')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->count();

        $sakitHariIni = LeaveRequest::where('status', 'approved')
            ->where('type', 'sakit')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->count();

        $cutiHariIni = LeaveRequest::where('status', 'approved')
            ->where('type', 'cuti')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->count();

        // Tidak hadir = total karyawan - (hadir + terlambat + izin + sakit + cuti)
        $tidakHadirHariIni = $totalKaryawan - ($hadirHariIni + $terlambatHariIni + $izinHariIni + $sakitHariIni + $cutiHariIni);

        // Grafik bulanan (tetap pakai Attendance)
        $chartData = $this->getMonthlyChartData($month, $year);

        // Absensi terbaru
        $recentAttendances = Attendance::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Notifikasi penting
        $importantNotifications = auth()->user()->notifications()
            ->where('is_read', false)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.admin', compact(
            'totalKaryawan',
            'hadirHariIni',
            'terlambatHariIni',
            'izinHariIni',
            'sakitHariIni',
            'cutiHariIni',
            'tidakHadirHariIni',
            'chartData',
            'recentAttendances',
            'importantNotifications'
        ));
    }

    // ============================================================
    // DASHBOARD KARYAWAN
    // ============================================================
    private function karyawanDashboard()
    {
        $user = Auth::user();
        $today = Carbon::today();
        $setting = WorkSetting::getSettings();

        $todayAttendance = $user->getTodayAttendance();
        $hasCheckedIn = $user->hasCheckedInToday();
        $hasCheckedOut = $user->hasCheckedOutToday();
        
        $checkInTime = $todayAttendance ? $todayAttendance->check_in_time : null;
        $checkOutTime = $todayAttendance ? $todayAttendance->check_out_time : null;
        
        $location = $todayAttendance ? [
            'latitude' => $todayAttendance->latitude,
            'longitude' => $todayAttendance->longitude,
            'address' => $todayAttendance->location_address,
        ] : null;
        
        $selfiePhoto = $todayAttendance ? $todayAttendance->selfie_photo : null;
        
        $riwayat = Attendance::where('user_id', $user->id)
            ->orderBy('date', 'desc')
            ->limit(30)
            ->get();
        
        $leaveRequests = LeaveRequest::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard.karyawan', compact(
            'todayAttendance',
            'hasCheckedIn',
            'hasCheckedOut',
            'checkInTime',
            'checkOutTime',
            'location',
            'selfiePhoto',
            'riwayat',
            'leaveRequests',
            'setting'
        ));
    }

    // ============================================================
    // HELPER: DATA GRAFIK BULANAN
    // ============================================================
    private function getMonthlyChartData($month, $year)
    {
        $daysInMonth = Carbon::create($year, $month)->daysInMonth;
        $data = [
            'labels' => [],
            'hadir' => [],
            'terlambat' => [],
            'izin' => [],
            'sakit' => [],
            'cuti' => [],
        ];

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = Carbon::create($year, $month, $day);
            $attendances = Attendance::whereDate('date', $date)->get();
            
            $data['labels'][] = $day;
            $data['hadir'][] = $attendances->where('status', 'hadir')->count();
            $data['terlambat'][] = $attendances->where('status', 'terlambat')->count();
            $data['izin'][] = $attendances->where('status', 'izin')->count();
            $data['sakit'][] = $attendances->where('status', 'sakit')->count();
            $data['cuti'][] = $attendances->where('status', 'cuti')->count();
        }

        return $data;
    }
}