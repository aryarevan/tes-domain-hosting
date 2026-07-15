@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="row">
    <div class="col-12">
        <h4 class="mb-4">Manajemen Pengguna</h4>
    </div>
</div>

<div class="stat-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Pengguna
            </a>
        </div>
        <div>
            <input type="text" id="searchUser" class="form-control" placeholder="Cari..." style="width:200px;">
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-hover" id="tableUsers">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Jabatan</th>
                    <th>Divisi</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @if($user->profile_photo)
                        <img src="{{ asset('storage/' . $user->profile_photo) }}" style="width:35px;height:35px;object-fit:cover;border-radius:50%;">
                        @else
                        <div class="bg-secondary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width:35px;height:35px;font-weight:600;font-size:14px;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        @endif
                    </td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->position ?? '-' }}</td>
                    <td>{{ $user->division ?? '-' }}</td>
                    <td><span class="badge bg-{{ $user->role == 'admin' ? 'danger' : 'info' }}">{{ $user->role }}</span></td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-info" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            @if($user->id != auth()->id())
                            <button class="btn btn-danger" onclick="deleteUser({{ $user->id }})" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $users->links() }}
</div>

@push('scripts')
<script>
function deleteUser(id) {
    Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: "Data tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `{{ url('admin/users') }}/${id}`;
            form.innerHTML = `
                @csrf
                @method('DELETE')
            `;
            document.body.appendChild(form);
            form.submit();
        }
    });
}

$('#searchUser').on('keyup', function() {
    const value = $(this).val().toLowerCase();
    $('#tableUsers tbody tr').filter(function() {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
    });
});
</script>
@endpush
@endsection