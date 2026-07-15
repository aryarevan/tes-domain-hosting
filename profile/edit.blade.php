@extends('layouts.app')

@section('title', 'Profil')

@section('content')
<div class="row">
    <div class="col-12">
        <h4 class="mb-4">Profil Saya</h4>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div class="mb-3">
                @if(auth()->user()->profile_photo)
                <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}" class="photo-preview" style="width:150px;height:150px;">
                @else
                <div class="bg-secondary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width:150px;height:150px;font-size:60px;font-weight:600;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                @endif
            </div>
            
            <h5>{{ auth()->user()->name }}</h5>
            <p class="text-muted">{{ auth()->user()->email }}</p>
            <span class="badge bg-{{ auth()->user()->role == 'admin' ? 'danger' : 'info' }}">{{ auth()->user()->role }}</span>
            
            <hr>
            
            <form action="{{ route('profile.photo') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-2">
                    <input type="file" name="photo" class="form-control form-control-sm" accept="image/*" required>
                </div>
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="fas fa-upload"></i> Upload Foto
                </button>
            </form>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="stat-card">
            <h6 class="mb-3">Informasi Profil</h6>
            
            @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PATCH')
                
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name', auth()->user()->name) }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                           value="{{ old('email', auth()->user()->email) }}" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Nomor HP</label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                           value="{{ old('phone', auth()->user()->phone) }}">
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="3">{{ old('address', auth()->user()->address) }}</textarea>
                    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Profil
                </button>
            </form>
        </div>
        
        <div class="stat-card mt-3">
            <h6 class="mb-3">Ubah Password</h6>
            
            <form action="{{ route('profile.password') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label">Password Saat Ini <span class="text-danger">*</span></label>
                    <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                    @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Password Baru <span class="text-danger">*</span></label>
                    <input type="password" name="new_password" class="form-control @error('new_password') is-invalid @enderror" required>
                    @error('new_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                    <input type="password" name="new_password_confirmation" class="form-control" required>
                </div>
                
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-key"></i> Ubah Password
                </button>
            </form>
        </div>
    </div>
</div>
@endsection