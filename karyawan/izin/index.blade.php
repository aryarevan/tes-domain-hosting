@extends('layouts.app')

@section('title', 'Izin & Cuti')

@section('content')
<div class="row">
    <div class="col-12">
        <h4 class="mb-4">Izin & Cuti</h4>
    </div>
</div>

<div class="row g-4">
    <div class="col-12">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0">Daftar Pengajuan</h6>
                <a href="{{ route('karyawan.izin.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Ajukan Baru
                </a>
            </div>
            
            @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Jenis</th>
                            <th>Alasan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><span class="badge bg-{{ $item->type == 'sakit' ? 'danger' : ($item->type == 'cuti' ? 'primary' : 'info') }}">{{ $item->getTypeText() }}</span></td>
                            <td>{{ Str::limit($item->reason, 50) }}</td>
                            <td>{{ $item->start_date->format('d-m-Y') }} - {{ $item->end_date->format('d-m-Y') }}</td>
                            <td><span class="badge bg-{{ $item->getStatusBadgeColor() }}">{{ $item->getStatusText() }}</span></td>
                            <td>{{ $item->notes ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center">Belum ada pengajuan</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $requests->links() }}
        </div>
    </div>
</div>
@endsection