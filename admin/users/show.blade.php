@extends('layouts.app')

@section('title', 'Detail Pengguna')

@section('content')
<div class="row">
    <div class="col-12">
        <h4 class="mb-4">Detail Pengguna</h4>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="stat-card text-center">
            @if($user->profile_photo)
            <img src="{{ asset('storage/' . $user->profile_photo) }}" class="photo-preview" style="width:150px;height:150px;">
            @else
            <div class="bg-secondary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width:150px;height:150px;font-size:60px;font-weight:600;">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            @endif
            <h5 class="mt-3">{{ $user->name }}</h5>
            <p class="text-muted">{{ $user->email }}</p>
            <span class="badge bg-{{ $user->role == 'admin' ? 'danger' : 'info' }}">{{ $user->role }}</span>
        </div>
        
        <div class="stat-card">
            <h6 class="mb-3">Informasi Kontak</h6>
            <p><strong>HP:</strong> {{ $user->phone ?? '-' }}</p>
            <p><strong>Jabatan:</strong> {{ $user->position ?? '-' }}</p>
            <p><strong>Divisi:</strong> {{ $user->division ?? '-' }}</p>
            <p><strong>Alamat:</strong> {{ $user->address ?? '-' }}</p>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="stat-card">
            <h6 class="mb-3">Riwayat Absensi</h6>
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
                        @forelse($user->attendances as $item)
                        <tr>
                            <td>{{ $item->date->format('d-m-Y') }}</td>
                            <td>{{ $item->check_in_time ? \Carbon\Carbon::parse($item->check_in_time)->format('H:i') : '-' }}</td>
                            <td>{{ $item->check_out_time ? \Carbon\Carbon::parse($item->check_out_time)->format('H:i') : '-' }}</td>
                            <td><span class="badge bg-{{ $item->getStatusBadgeColor() }}">{{ $item->getStatusText() }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center">Belum ada riwayat absensi</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>
@endsection