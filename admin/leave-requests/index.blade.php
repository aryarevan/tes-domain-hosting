@extends('layouts.app')

@section('title', 'Permohonan Izin & Cuti')

@section('content')
<div class="row">
    <div class="col-12">
        <h4 class="mb-4">Permohonan Izin & Cuti</h4>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="stat-card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Jenis</th>
                    <th>Alasan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->user->name }}</td>
                    <td><span class="badge bg-{{ $item->type == 'sakit' ? 'danger' : ($item->type == 'cuti' ? 'primary' : 'info') }}">{{ $item->getTypeText() }}</span></td>
                    <td>{{ Str::limit($item->reason, 50) }}</td>
                    <td>{{ $item->start_date->format('d-m-Y') }} - {{ $item->end_date->format('d-m-Y') }}</td>
                    <td><span class="badge bg-{{ $item->getStatusBadgeColor() }}">{{ $item->getStatusText() }}</span></td>
                    <td>
                        @if($item->status == 'pending')
                        <div class="btn-group btn-group-sm">
                            <form action="{{ route('admin.leave-requests.approve', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success" onclick="return confirm('Setujui pengajuan ini?')">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                            <button class="btn btn-danger" onclick="rejectRequest({{ $item->id }})">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        @else
                        <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center">Tidak ada permohonan</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $requests->links() }}
</div>

<!-- Modal Reject -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="rejectForm" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tolak Pengajuan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="Alasan penolakan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function rejectRequest(id) {
    const modal = new bootstrap.Modal(document.getElementById('rejectModal'));
    const form = document.getElementById('rejectForm');
    form.action = `{{ url('admin/leave-requests') }}/${id}/reject`;
    modal.show();
}
</script>
@endpush
@endsection