@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="row">
    <div class="col-12">
        <h4 class="mb-4">Dashboard Admin</h4>
    </div>
</div>

<!-- Statistik -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center">
            <div class="icon icon-primary me-3">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <h6 class="text-muted mb-0">Total Karyawan</h6>
                <h3 class="mb-0">{{ $totalKaryawan }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center">
            <div class="icon icon-success me-3">
                <i class="fas fa-check-circle"></i>
            </div>
            <div>
                <h6 class="text-muted mb-0">Hadir Hari Ini</h6>
                <h3 class="mb-0">{{ $hadirHariIni }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center">
            <div class="icon icon-warning me-3">
                <i class="fas fa-clock"></i>
            </div>
            <div>
                <h6 class="text-muted mb-0">Terlambat</h6>
                <h3 class="mb-0">{{ $terlambatHariIni }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card d-flex align-items-center">
            <div class="icon icon-danger me-3">
                <i class="fas fa-times-circle"></i>
            </div>
            <div>
                <h6 class="text-muted mb-0">Tidak Hadir</h6>
                <h3 class="mb-0">{{ $tidakHadirHariIni }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Grafik -->
<div class="row g-4 mb-4">
    <div class="col-md-8">
        <div class="stat-card">
            <h6 class="mb-3">Grafik Absensi Bulanan</h6>
            <canvas id="chartAbsensi"></canvas>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <h6 class="mb-3">Ringkasan Hari Ini</h6>
            <div class="d-flex justify-content-between mb-2">
                <span>Izin</span>
                <span class="badge bg-info">{{ $izinHariIni }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span>Sakit</span>
                <span class="badge bg-danger">{{ $sakitHariIni }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span>Cuti</span>
                <span class="badge bg-primary">{{ $cutiHariIni }}</span>
            </div>
            <hr>
            <div class="d-flex justify-content-between">
                <strong>Total Karyawan</strong>
                <strong>{{ $totalKaryawan }}</strong>
            </div>
        </div>
    </div>
</div>

<!-- Absensi Terbaru -->
<div class="row">
    <div class="col-md-8">
        <div class="stat-card">
            <h6 class="mb-3">Absensi Terbaru</h6>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Tanggal</th>
                            <th>Jam Masuk</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentAttendances as $attendance)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $attendance->user->name }}</td>
                            <td>{{ $attendance->date->format('d-m-Y') }}</td>
                            <td>{{ $attendance->check_in_time ? \Carbon\Carbon::parse($attendance->check_in_time)->format('H:i') : '-' }}</td>
                            <td>
                                <span class="badge bg-{{ $attendance->getStatusBadgeColor() }}">
                                    {{ $attendance->getStatusText() }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <h6 class="mb-3">Notifikasi Penting</h6>
            @forelse($importantNotifications as $notif)
            <div class="notification-item p-2 mb-2 border-bottom">
                <small class="text-muted">{{ $notif->created_at->diffForHumans() }}</small>
                <p class="mb-0 small">{{ $notif->message }}</p>
            </div>
            @empty
            <p class="text-muted text-center">Tidak ada notifikasi</p>
            @endforelse
            <a href="{{ route('notifications.index') }}" class="btn btn-link btn-sm p-0">Lihat semua</a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const ctx = document.getElementById('chartAbsensi').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartData['labels']) !!},
            datasets: [
                {
                    label: 'Hadir',
                    data: {!! json_encode($chartData['hadir']) !!},
                    backgroundColor: 'rgba(46, 204, 113, 0.7)',
                    borderColor: '#2ecc71',
                    borderWidth: 1
                },
                {
                    label: 'Terlambat',
                    data: {!! json_encode($chartData['terlambat']) !!},
                    backgroundColor: 'rgba(243, 156, 18, 0.7)',
                    borderColor: '#f39c12',
                    borderWidth: 1
                },
                {
                    label: 'Izin',
                    data: {!! json_encode($chartData['izin']) !!},
                    backgroundColor: 'rgba(52, 152, 219, 0.7)',
                    borderColor: '#3498db',
                    borderWidth: 1
                },
                {
                    label: 'Sakit',
                    data: {!! json_encode($chartData['sakit']) !!},
                    backgroundColor: 'rgba(231, 76, 60, 0.7)',
                    borderColor: '#e74c3c',
                    borderWidth: 1
                },
                {
                    label: 'Cuti',
                    data: {!! json_encode($chartData['cuti']) !!},
                    backgroundColor: 'rgba(155, 89, 182, 0.7)',
                    borderColor: '#9b59b6',
                    borderWidth: 1
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
@endpush
@endsection