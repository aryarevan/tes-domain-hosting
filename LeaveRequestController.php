<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class LeaveRequestController extends Controller
{
    public function karyawanIndex()
    {
        $user = Auth::user();
        $requests = LeaveRequest::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('karyawan.izin.index', compact('requests'));
    }

    public function create()
    {
        return view('karyawan.izin.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:izin,sakit,cuti',
            'reason' => 'required|string|min:10',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->all();
        $data['user_id'] = Auth::id();
        $data['status'] = 'pending';

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('attachments', $filename, 'public');
            $data['attachment'] = $path;
        }

        LeaveRequest::create($data);

        // Notifikasi ke admin
        $admins = \App\Models\User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'title' => 'Pengajuan Baru',
                'message' => Auth::user()->name . ' mengajukan ' . $data['type'] . ' dari ' . $data['start_date'] . ' sampai ' . $data['end_date'],
                'type' => 'leave_request',
            ]);
        }

        return redirect()->route('karyawan.izin.index')
            ->with('success', 'Pengajuan berhasil dikirim, menunggu persetujuan admin.');
    }

    public function adminIndex()
    {
        $requests = LeaveRequest::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('admin.leave-requests.index', compact('requests'));
    }

    public function approve($id)
    {
        $leaveRequest = LeaveRequest::findOrFail($id);
        $leaveRequest->update(['status' => 'approved']);

        Notification::create([
            'user_id' => $leaveRequest->user_id,
            'title' => 'Pengajuan Disetujui',
            'message' => 'Pengajuan ' . $leaveRequest->type . ' Anda telah disetujui oleh admin.',
            'type' => 'leave_request',
        ]);

        return redirect()->back()->with('success', 'Pengajuan berhasil disetujui.');
    }

    public function reject(Request $request, $id)
    {
        $leaveRequest = LeaveRequest::findOrFail($id);
        $leaveRequest->update([
            'status' => 'rejected',
            'notes' => $request->notes
        ]);

        Notification::create([
            'user_id' => $leaveRequest->user_id,
            'title' => 'Pengajuan Ditolak',
            'message' => 'Pengajuan ' . $leaveRequest->type . ' Anda ditolak. Catatan: ' . ($request->notes ?? 'Tidak ada catatan.'),
            'type' => 'leave_request',
        ]);

        return redirect()->back()->with('success', 'Pengajuan berhasil ditolak.');
    }
}