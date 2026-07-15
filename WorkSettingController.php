<?php

namespace App\Http\Controllers;

use App\Models\WorkSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WorkSettingController extends Controller
{
    public function edit()
    {
        $setting = WorkSetting::getSettings();
        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'check_in_time' => 'required|date_format:H:i',
            'check_out_time' => 'required|date_format:H:i|after:check_in_time',
            'late_threshold' => 'required|integer|min:0|max:120',
            'work_days' => 'required|array|min:1',
            'work_days.*' => 'string',
            'office_latitude' => 'required|numeric|between:-90,90',
            'office_longitude' => 'required|numeric|between:-180,180',
            'office_address' => 'nullable|string',
            'radius' => 'required|integer|min:10|max:10000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $setting = WorkSetting::first();
        if (!$setting) {
            $setting = new WorkSetting();
        }

        $setting->fill([
            'check_in_time' => $request->check_in_time . ':00',
            'check_out_time' => $request->check_out_time . ':00',
            'late_threshold' => $request->late_threshold,
            'work_days' => $request->work_days,
            'holidays' => $request->holidays ?? [],
            'office_latitude' => $request->office_latitude,
            'office_longitude' => $request->office_longitude,
            'office_address' => $request->office_address,
            'radius' => $request->radius,
        ]);

        $setting->save();

        return redirect()->back()->with('success', 'Pengaturan berhasil diupdate.');
    }
}