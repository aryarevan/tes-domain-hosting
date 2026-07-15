@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
<div class="row">
    <div class="col-12">
        <h4 class="mb-4">Notifikasi</h4>
    </div>
</div>

<div class="stat-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <span class="text-muted">Total: {{ $notifications->total() }} notifikasi</span>
        </div>
        <div>
            <form action="{{ route('notifications.read-all') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fas fa-check-double"></i> Tandai Semua Dibaca
                </button>
            </form>
        </div>
    </div>

    <div class="list-group">
        @forelse($notifications as $item)
        <div class="list-group-item list-group-item-action {{ $item->is_read ? '' : 'border-start border-primary border-3' }}">
            <div class="d-flex w-100 justify-content-between">
                <h6 class="mb-1">{{ $item->title }}</h6>
                <small class="text-muted">{{ $item->created_at->diffForHumans() }}</small>
            </div>
            <p class="mb-1">{{ $item->message }}</p>
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">Type: {{ $item->type }}</small>
                @if(!$item->is_read)
                <form action="{{ route('notifications.read', $item->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-link btn-sm p-0 text-primary">
                        Tandai Dibaca
                    </button>
                </form>
                @else
                <span class="badge bg-secondary">Sudah Dibaca</span>
                @endif
            </div>
        </div>
        @empty
        <div class="text-center py-4">
            <i class="fas fa-bell-slash fa-3x text-muted"></i>
            <p class="text-muted mt-2">Tidak ada notifikasi</p>
        </div>
        @endforelse
    </div>

    <div class="mt-3">
        {{ $notifications->links() }}
    </div>
</div>

@push('scripts')
<script>
// Load unread count
function updateUnreadCount() {
    $.ajax({
        url: '{{ route("notifications.unread") }}',
        method: 'GET',
        success: function(data) {
            if (data.count > 0) {
                $('#notification-count').removeClass('d-none').text(data.count);
            } else {
                $('#notification-count').addClass('d-none');
            }
        }
    });
}

// Mark as read via AJAX
$(document).on('click', '.mark-read-btn', function(e) {
    e.preventDefault();
    const url = $(this).data('url');
    $.ajax({
        url: url,
        method: 'POST',
        data: { _token: '{{ csrf_token() }}' },
        success: function() {
            location.reload();
        }
    });
});
</script>
@endpush
@endsection