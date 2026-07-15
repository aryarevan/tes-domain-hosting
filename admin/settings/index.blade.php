@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
<div class="row">
    <div class="col-12">
        <h4 class="mb-4">Pengaturan</h4>
    </div>
</div>

<div class="stat-card">
    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-6">
                <h6 class="mb-3">Pengaturan Jam Kerja</h6>
                
                <div class="mb-3">
                    <label class="form-label">Jam Masuk <span class="text-danger">*</span></label>
                    <input type="time" name="check_in_time" class="form-control @error('check_in_time') is-invalid @enderror" 
                           value="{{ old('check_in_time', $setting->getCheckInTimeFormatted()) }}" required>
                    @error('check_in_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Jam Pulang <span class="text-danger">*</span></label>
                    <input type="time" name="check_out_time" class="form-control @error('check_out_time') is-invalid @enderror" 
                           value="{{ old('check_out_time', $setting->getCheckOutTimeFormatted()) }}" required>
                    @error('check_out_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Batas Keterlambatan (menit) <span class="text-danger">*</span></label>
                    <input type="number" name="late_threshold" class="form-control @error('late_threshold') is-invalid @enderror" 
                           value="{{ old('late_threshold', $setting->late_threshold) }}" min="0" max="120" required>
                    @error('late_threshold') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            
            <div class="col-md-6">
                <h6 class="mb-3">Hari Kerja</h6>
                
                <div class="mb-3">
                    @php
                        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
                        $workDays = $setting->work_days ?? [];
                    @endphp
                    @foreach($days as $day)
                    <div class="form-check">
                        <input type="checkbox" name="work_days[]" value="{{ $day }}" class="form-check-input" 
                               id="day_{{ $loop->index }}" {{ in_array($day, $workDays) ? 'checked' : '' }}>
                        <label class="form-check-label" for="day_{{ $loop->index }}">{{ $day }}</label>
                    </div>
                    @endforeach
                    @error('work_days') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <hr>

        <div class="row g-3">
            <div class="col-md-6">
                <h6 class="mb-3">Lokasi Kantor</h6>
                
                <div class="mb-3">
                    <label class="form-label">Latitude <span class="text-danger">*</span></label>
                    <input type="number" step="0.00000001" name="office_latitude" class="form-control @error('office_latitude') is-invalid @enderror" 
                           value="{{ old('office_latitude', $setting->office_latitude) }}" required>
                    @error('office_latitude') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Longitude <span class="text-danger">*</span></label>
                    <input type="number" step="0.00000001" name="office_longitude" class="form-control @error('office_longitude') is-invalid @enderror" 
                           value="{{ old('office_longitude', $setting->office_longitude) }}" required>
                    @error('office_longitude') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="office_address" class="form-control @error('office_address') is-invalid @enderror" rows="2">{{ old('office_address', $setting->office_address) }}</textarea>
                    @error('office_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Radius (meter) <span class="text-danger">*</span></label>
                    <input type="number" name="radius" class="form-control @error('radius') is-invalid @enderror" 
                           value="{{ old('radius', $setting->radius) }}" min="10" max="10000" required>
                    @error('radius') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="alert alert-info">
                    <h6 class="mb-2"><i class="fas fa-info-circle"></i> Informasi</h6>
                    <ul class="mb-0">
                        <li>Jam masuk dan pulang dalam format 24 jam</li>
                        <li>Batas keterlambatan menentukan status "Terlambat"</li>
                        <li>Radius digunakan untuk validasi lokasi absensi</li>
                        <li>Hari kerja yang dicentang akan dianggap hari aktif</li>
                    </ul>
                </div>
                
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Pengaturan
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection