@extends('layouts.app')

@section('title', 'Dashboard Karyawan')

@section('content')
<div class="row">
    <div class="col-12">
        <h4 class="mb-4">Dashboard Karyawan</h4>
    </div>
</div>

<!-- Status Absensi Hari Ini -->
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="stat-card">
            <h6 class="mb-3">Status Absensi Hari Ini</h6>
            @if($hasCheckedIn)
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Anda sudah absen masuk
                    @if($checkInTime)
                    <br><small>Jam: {{ \Carbon\Carbon::parse($checkInTime)->format('H:i:s') }}</small>
                    @endif
                </div>
                @if($hasCheckedOut)
                <div class="alert alert-info">
                    <i class="fas fa-check-circle"></i> Anda sudah absen pulang
                    <br><small>Jam: {{ \Carbon\Carbon::parse($checkOutTime)->format('H:i:s') }}</small>
                </div>
                @else
                <div class="alert alert-warning">
                    <i class="fas fa-clock"></i> Anda belum absen pulang
                </div>
                @endif
            @else
            <div class="alert alert-danger">
                <i class="fas fa-times-circle"></i> Anda belum absen masuk hari ini
            </div>
            @endif
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card">
            <h6 class="mb-3">Informasi Kantor</h6>
            <p class="mb-1"><strong>Jam Masuk:</strong> {{ $setting->getCheckInTimeFormatted() }}</p>
            <p class="mb-1"><strong>Jam Pulang:</strong> {{ $setting->getCheckOutTimeFormatted() }}</p>
            <p class="mb-1"><strong>Batas Terlambat:</strong> {{ $setting->late_threshold }} menit</p>
            <p class="mb-0"><strong>Radius Kantor:</strong> {{ $setting->radius }} meter</p>
        </div>
    </div>
</div>

<!-- Lokasi & Selfie -->
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="stat-card">
            <h6 class="mb-3">Lokasi Absensi</h6>
            @if($location)
            <p><strong>Alamat:</strong> {{ $location['address'] }}</p>
            <p><strong>Koordinat:</strong> {{ $location['latitude'] }}, {{ $location['longitude'] }}</p>
            @else
            <p class="text-muted">Belum ada data lokasi</p>
            @endif
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card text-center">
            <h6 class="mb-3">Foto Selfie Terakhir</h6>
            @if($selfiePhoto)
            <img src="{{ asset('storage/' . $selfiePhoto) }}" class="photo-preview" alt="Selfie">
            @else
            <p class="text-muted">Belum ada foto selfie</p>
            @endif
        </div>
    </div>
</div>

<!-- Riwayat & Pengajuan -->
<div class="row g-4">
    <div class="col-md-6">
        <div class="stat-card">
            <h6 class="mb-3">Riwayat Absensi (30 hari terakhir)</h6>
            <div class="table-responsive">
                <table class="table table-sm table-hover">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Masuk</th>
                            <th>Pulang</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayat as $item)
                        <tr>
                            <td>{{ $item->date->format('d-m-Y') }}</td>
                            <td>{{ $item->check_in_time ? \Carbon\Carbon::parse($item->check_in_time)->format('H:i') : '-' }}</td>
                            <td>{{ $item->check_out_time ? \Carbon\Carbon::parse($item->check_out_time)->format('H:i') : '-' }}</td>
                            <td><span class="badge bg-{{ $item->getStatusBadgeColor() }}">{{ $item->getStatusText() }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <a href="{{ route('karyawan.riwayat') }}" class="btn btn-link btn-sm p-0">Lihat semua</a>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card">
            <h6 class="mb-3">Pengajuan Izin/Cuti</h6>
            @forelse($leaveRequests as $item)
            <div class="d-flex justify-content-between align-items-center p-2 border-bottom">
                <div>
                    <strong>{{ $item->getTypeText() }}</strong>
                    <br><small>{{ $item->start_date->format('d-m-Y') }} - {{ $item->end_date->format('d-m-Y') }}</small>
                </div>
                <span class="badge bg-{{ $item->getStatusBadgeColor() }}">{{ $item->getStatusText() }}</span>
            </div>
            @empty
            <p class="text-muted">Tidak ada pengajuan aktif</p>
            @endforelse
            <a href="{{ route('karyawan.izin.create') }}" class="btn btn-primary btn-sm mt-3">
                <i class="fas fa-plus"></i> Ajukan Izin/Cuti
            </a>
        </div>
    </div>
</div>
@endsection