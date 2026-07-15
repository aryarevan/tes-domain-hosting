{{-- resources/views/admin/modals/index.blade.php --}}
@extends('layouts.app')  {{-- Sesuaikan dengan layout admin Anda --}}

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Daftar Modal</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto bg-white shadow rounded">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah Modal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bunga (%)</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tenor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Pengembalian</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sisa Tagihan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($modals as $index => $modal)
                <tr>
                    <td class="px-6 py-4">{{ $index + 1 }}</td>
                    <td class="px-6 py-4 font-medium">{{ $modal->user->name ?? 'N/A' }}</td>
                    <td class="px-6 py-4">Rp {{ number_format($modal->jurnal_modal, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">{{ $modal->bunga_persen }}</td>
                    <td class="px-6 py-4">{{ $modal->tenor_bulan ?? '-' }}</td>
                    <td class="px-6 py-4">Rp {{ number_format($modal->total_pengembalian, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">Rp {{ number_format($modal->sisia_tagihan, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        <span class="text-xs px-2 py-1 rounded 
                            @if($modal->status === 'aktif') bg-blue-100 text-blue-700
                            @elseif($modal->status === 'lunas') bg-green-100 text-green-700
                            @else bg-red-100 text-red-700 @endif">
                            {{ ucfirst($modal->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 space-x-2">
                        {{-- Link Detail --}}
                        <a href="{{ route('admin.modals.show', $modal->id) }}" 
                           class="text-blue-600 hover:underline">Detail</a>
                        {{-- Link Edit --}}
                        <a href="{{ route('admin.modals.edit', $modal->id) }}" 
                           class="text-gray-600 hover:underline">Edit</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-6 py-4 text-center text-gray-500">Belum ada data modal.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(isset($modals) && method_exists($modals, 'links'))
        <div class="mt-4">{{ $modals->links() }}</div>
    @endif
</div>
@endsection