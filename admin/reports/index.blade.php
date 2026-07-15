@extends('layouts.app')

@section('title', 'Laporan Absensi')

@section('content')
<div class="row">
    <div class="col-12">
        <h4 class="mb-4">Laporan Absensi</h4>
    </div>
</div>

<div class="stat-card">
    <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-3 mb-3">
        <div class="col-md-3">
            <select name="user_id" class="form-select">
                <option value="">Semua Karyawan</option>
                @foreach($users as $user)
                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                    {{ $user->name }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}" placeholder="Tanggal Mulai">
        </div>
        <div class="col-md-3">
            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}" placeholder="Tanggal Akhir">
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100">
                <i class="fas fa-filter"></i> Filter
            </button>
        </div>
    </form>
</div>

<div class="stat-card mt-3">
    <div class="d-flex justify-content-between align-items-center mb-3 no-print">
        <div>
            <a href="{{ route('admin.reports.export-pdf', request()->query()) }}" class="btn btn-danger btn-sm">
                <i class="fas fa-file-pdf"></i> PDF
            </a>
            <a href="{{ route('admin.reports.export-csv', request()->query()) }}" class="btn btn-success btn-sm">
                <i class="fas fa-file-excel"></i> CSV
            </a>
            <a href="{{ route('admin.reports.print', request()->query()) }}" class="btn btn-primary btn-sm" target="_blank">
                <i class="fas fa-print"></i> Print
            </a>
        </div>
        <span class="text-muted small">Total: {{ $attendances->total() }} data</span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Tanggal</th>
                    <th>Jam Masuk</th>
                    <th>Jam Pulang</th>
                    <th>Status</th>
                    <th>Lokasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->user->name }}</td>
                    <td>{{ $item->date->format('d-m-Y') }}</td>
                    <td>{{ $item->check_in_time ? \Carbon\Carbon::parse($item->check_in_time)->format('H:i') : '-' }}</td>
                    <td>{{ $item->check_out_time ? \Carbon\Carbon::parse($item->check_out_time)->format('H:i') : '-' }}</td>
                    <td><span class="badge bg-{{ $item->getStatusBadgeColor() }}">{{ $item->getStatusText() }}</span></td>
                    <td>{{ Str::limit($item->location_address, 30) ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center">Tidak ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $attendances->appends(request()->query())->links() }}
</div>
@endsection