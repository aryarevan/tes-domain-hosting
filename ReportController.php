<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $users = User::where('role', 'karyawan')->get();
        
        $attendances = Attendance::with('user')
            ->when($request->user_id, function($query, $userId) {
                return $query->where('user_id', $userId);
            })
            ->when($request->start_date, function($query, $start) {
                return $query->whereDate('date', '>=', $start);
            })
            ->when($request->end_date, function($query, $end) {
                return $query->whereDate('date', '<=', $end);
            })
            ->orderBy('date', 'desc')
            ->paginate(20);

        return view('admin.reports.index', compact('attendances', 'users'));
    }

    public function exportPdf(Request $request)
    {
        $attendances = Attendance::with('user')
            ->when($request->user_id, function($query, $userId) {
                return $query->where('user_id', $userId);
            })
            ->when($request->start_date, function($query, $start) {
                return $query->whereDate('date', '>=', $start);
            })
            ->when($request->end_date, function($query, $end) {
                return $query->whereDate('date', '<=', $end);
            })
            ->get();

        $pdf = Pdf::loadView('admin.reports.pdf', compact('attendances'));
        return $pdf->download('laporan_absensi_' . date('Y-m-d') . '.pdf');
    }

    public function exportCsv(Request $request)
    {
        $attendances = Attendance::with('user')
            ->when($request->user_id, function($query, $userId) {
                return $query->where('user_id', $userId);
            })
            ->when($request->start_date, function($query, $start) {
                return $query->whereDate('date', '>=', $start);
            })
            ->when($request->end_date, function($query, $end) {
                return $query->whereDate('date', '<=', $end);
            })
            ->get();

        $filename = 'laporan_absensi_' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($attendances) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");
            
            fputcsv($file, ['No', 'Nama', 'Tanggal', 'Jam Masuk', 'Jam Pulang', 'Status', 'Lokasi']);
            
            foreach ($attendances as $index => $attendance) {
                fputcsv($file, [
                    $index + 1,
                    $attendance->user->name,
                    $attendance->date->format('d-m-Y'),
                    $attendance->check_in_time ? Carbon::parse($attendance->check_in_time)->format('H:i') : '-',
                    $attendance->check_out_time ? Carbon::parse($attendance->check_out_time)->format('H:i') : '-',
                    $attendance->getStatusText(),
                    $attendance->location_address ?? '-'
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function print(Request $request)
    {
        $attendances = Attendance::with('user')
            ->when($request->user_id, function($query, $userId) {
                return $query->where('user_id', $userId);
            })
            ->when($request->start_date, function($query, $start) {
                return $query->whereDate('date', '>=', $start);
            })
            ->when($request->end_date, function($query, $end) {
                return $query->whereDate('date', '<=', $end);
            })
            ->get();

        return view('admin.reports.print', compact('attendances'));
    }
}