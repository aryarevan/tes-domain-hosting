@extends('layouts.app')

@section('title', 'Riwayat Absensi')

@section('content')
<div class="row">
    <div class="col-12">
        <h4 class="mb-4">Riwayat Absensi</h4>
    </div>
</div>

<div class="stat-card">
    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <input type="date" id="filterStart" class="form-control" placeholder="Tanggal Mulai">
        </div>
        <div class="col-md-3">
            <input type="date" id="filterEnd" class="form-control" placeholder="Tanggal Akhir">
        </div>
        <div class="col-md-4">
            <input type="text" id="filterSearch" class="form-control" placeholder="Cari...">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100" id="btnFilter"><i class="fas fa-search"></i> Filter</button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover" id="tableRiwayat">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tanggal</th>
                    <th>Jam Masuk</th>
                    <th>Jam Pulang</th>
                    <th>Status</th>
                    <th>Lokasi</th>
                    <th>Foto</th>
                </tr>
            </thead>
            <tbody id="riwayatBody">
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        <nav>
            <ul class="pagination" id="pagination"></ul>
        </nav>
    </div>
</div>

@push('scripts')
<script>
let currentPage = 1;

function loadRiwayat(page = 1) {
    const start = $('#filterStart').val();
    const end = $('#filterEnd').val();
    const search = $('#filterSearch').val();
    
    $.ajax({
        url: '{{ route("karyawan.riwayat.data") }}',
        method: 'GET',
        data: {
            page: page,
            start_date: start,
            end_date: end,
            search: search
        },
        success: function(response) {
            const data = response.data;
            const html = data.map((item, index) => `
                <tr>
                    <td>${(response.current_page - 1) * response.per_page + index + 1}</td>
                    <td>${new Date(item.date).toLocaleDateString('id-ID')}</td>
                    <td>${item.check_in_time ? new Date('1970-01-01T' + item.check_in_time).toLocaleTimeString('id-ID', {hour:'2-digit',minute:'2-digit'}) : '-'}</td>
                    <td>${item.check_out_time ? new Date('1970-01-01T' + item.check_out_time).toLocaleTimeString('id-ID', {hour:'2-digit',minute:'2-digit'}) : '-'}</td>
                    <td><span class="badge bg-${item.status_badge}">${item.status_text}</span></td>
                    <td>${item.location_address || '-'}</td>
                    <td>
                        ${item.selfie_photo ? `<img src="/storage/${item.selfie_photo}" style="width:40px;height:40px;object-fit:cover;border-radius:50%;cursor:pointer;" onclick="window.open('/storage/${item.selfie_photo}')">` : '-'}
                    </td>
                </tr>
            `).join('');
            
            $('#riwayatBody').html(html);
            
            // Pagination
            const pagination = $('#pagination');
            let paginationHtml = '';
            if (response.last_page > 1) {
                paginationHtml += `<li class="page-item ${response.current_page === 1 ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${response.current_page - 1}">Previous</a>
                </li>`;
                for (let i = 1; i <= response.last_page; i++) {
                    paginationHtml += `<li class="page-item ${i === response.current_page ? 'active' : ''}">
                        <a class="page-link" href="#" data-page="${i}">${i}</a>
                    </li>`;
                }
                paginationHtml += `<li class="page-item ${response.current_page === response.last_page ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${response.current_page + 1}">Next</a>
                </li>`;
            }
            pagination.html(paginationHtml);
            currentPage = response.current_page;
        }
    });
}

$(document).ready(function() {
    loadRiwayat();
    
    $('#btnFilter').click(function() {
        loadRiwayat(1);
    });
    
    $(document).on('click', '.page-link', function(e) {
        e.preventDefault();
        const page = $(this).data('page');
        if (page) loadRiwayat(page);
    });
});
</script>
@endpush
@endsection