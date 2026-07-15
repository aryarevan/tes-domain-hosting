@extends('layouts.app')

@section('title', 'Ajukan Izin/Cuti')

@section('content')
<div class="row">
    <div class="col-12">
        <h4 class="mb-4">Ajukan Izin / Cuti</h4>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="stat-card">
            <form action="{{ route('karyawan.izin.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label">Jenis <span class="text-danger">*</span></label>
                    <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                        <option value="">Pilih Jenis</option>
                        <option value="izin" {{ old('type') == 'izin' ? 'selected' : '' }}>Izin</option>
                        <option value="sakit" {{ old('type') == 'sakit' ? 'selected' : '' }}>Sakit</option>
                        <option value="cuti" {{ old('type') == 'cuti' ? 'selected' : '' }}>Cuti</option>
                    </select>
                    @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Alasan <span class="text-danger">*</span></label>
                    <textarea name="reason" class="form-control @error('reason') is-invalid @enderror" rows="4" required>{{ old('reason') }}</textarea>
                    @error('reason') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date') }}" required>
                        @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                        <input type="date" name="end_date" class="form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date') }}" required>
                        @error('end_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                
                <div class="mb-3 mt-3">
                    <label class="form-label">Lampiran (opsional)</label>
                    <input type="file" name="attachment" class="form-control @error('attachment') is-invalid @enderror" accept=".jpg,.jpeg,.png,.pdf">
                    <small class="text-muted">Max 2MB, format: JPG, PNG, PDF</small>
                    @error('attachment') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Kirim
                    </button>
                    <a href="{{ route('karyawan.izin.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="stat-card">
            <h6 class="mb-3">Informasi</h6>
            <ul class="list-unstyled">
                <li><i class="fas fa-info-circle text-primary"></i> Izin: Untuk keperluan pribadi</li>
                <li><i class="fas fa-info-circle text-danger"></i> Sakit: Disertai surat dokter jika memungkinkan</li>
                <li><i class="fas fa-info-circle text-primary"></i> Cuti: Sesuai ketentuan perusahaan</li>
            </ul>
            <hr>
            <p class="small text-muted">* Pengajuan akan diproses oleh admin</p>
        </div>
    </div>
</div>
@endsection