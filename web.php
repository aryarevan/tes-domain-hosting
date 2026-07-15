<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WorkSettingController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminModalController;

Route::resource('admin/modals', AdminModalController::class)->names('admin.modals');

Route::get('/', function () {
    return redirect()->route('login');
});

require __DIR__.'/auth.php';

// Authenticated routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    
    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::get('/notifications/unread', [NotificationController::class, 'getUnreadCount'])->name('notifications.unread');
    
    // Karyawan routes
    Route::middleware(['role:karyawan'])->prefix('karyawan')->name('karyawan.')->group(function () {
        Route::get('/absensi', [AttendanceController::class, 'karyawanIndex'])->name('absensi');
        Route::post('/absensi/check-in', [AttendanceController::class, 'checkIn'])->name('absensi.check-in');
        Route::post('/absensi/check-out', [AttendanceController::class, 'checkOut'])->name('absensi.check-out');
        Route::get('/riwayat', [AttendanceController::class, 'riwayat'])->name('riwayat');
        Route::get('/riwayat/data', [AttendanceController::class, 'riwayatData'])->name('riwayat.data');
        
        Route::get('/izin', [LeaveRequestController::class, 'karyawanIndex'])->name('izin.index');
        Route::get('/izin/create', [LeaveRequestController::class, 'create'])->name('izin.create');
        Route::post('/izin', [LeaveRequestController::class, 'store'])->name('izin.store');
    });
    
    // Admin routes
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        // User Management
        Route::resource('/users', UserController::class);
        Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
        Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
        
        // Reports
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])->name('reports.export-pdf');
        Route::get('/reports/export/csv', [ReportController::class, 'exportCsv'])->name('reports.export-csv');
        Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print');
        
        // Settings
        Route::get('/settings', [WorkSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [WorkSettingController::class, 'update'])->name('settings.update');
        
        // Leave Requests Management
        Route::get('/leave-requests', [LeaveRequestController::class, 'adminIndex'])->name('leave-requests.index');
        Route::post('/leave-requests/{leaveRequest}/approve', [LeaveRequestController::class, 'approve'])->name('leave-requests.approve');
        Route::post('/leave-requests/{leaveRequest}/reject', [LeaveRequestController::class, 'reject'])->name('leave-requests.reject');
    });
});