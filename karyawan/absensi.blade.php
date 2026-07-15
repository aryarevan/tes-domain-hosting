@extends('layouts.app')

@section('title', 'Absensi')

@section('content')
<div class="row">
    <div class="col-12">
        <h4 class="mb-4">Absensi</h4>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="stat-card text-center p-4">
            <h5 class="mb-3">Status Hari Ini</h5>
            
            @if($hasCheckedIn)
                <div class="alert alert-success">
                    <i class="fas fa-check-circle fa-2x"></i>
                    <p class="mt-2">Anda sudah absen masuk</p>
                    <strong>{{ $todayAttendance ? \Carbon\Carbon::parse($todayAttendance->check_in_time)->format('H:i:s') : '-' }}</strong>
                </div>
                @if($hasCheckedOut)
                <div class="alert alert-info">
                    <i class="fas fa-check-circle fa-2x"></i>
                    <p class="mt-2">Anda sudah absen pulang</p>
                    <strong>{{ $todayAttendance ? \Carbon\Carbon::parse($todayAttendance->check_out_time)->format('H:i:s') : '-' }}</strong>
                </div>
                @else
                <button class="btn btn-checkout btn-lg" id="btnCheckOut">
                    <i class="fas fa-sign-out-alt"></i> Absen Pulang
                </button>
                @endif
            @else
                <div class="alert alert-warning">
                    <i class="fas fa-clock fa-2x"></i>
                    <p class="mt-2">Anda belum absen masuk hari ini</p>
                </div>
                <button class="btn btn-checkin btn-lg" id="btnCheckIn">
                    <i class="fas fa-sign-in-alt"></i> Absen Masuk
                </button>
            @endif
        </div>
    </div>

    <div class="col-md-6">
        <div class="stat-card p-4">
            <h5 class="mb-3">Informasi</h5>
            <p><strong>Jam Masuk:</strong> {{ $setting->getCheckInTimeFormatted() }}</p>
            <p><strong>Jam Pulang:</strong> {{ $setting->getCheckOutTimeFormatted() }}</p>
            <p><strong>Batas Terlambat:</strong> {{ $setting->late_threshold }} menit</p>
            <p><strong>Radius Kantor:</strong> {{ $setting->radius }} meter</p>
            
            @if($hasCheckedIn && !$hasCheckedOut)
            <div class="alert alert-info mt-3">
                <i class="fas fa-info-circle"></i> Anda sudah masuk, jangan lupa absen pulang!
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Camera & Photo Preview -->
<div class="row mt-4">
    <div class="col-12">
        <div class="stat-card text-center" id="cameraContainer" style="display:none;">
            <h5 class="mb-3">Ambil Foto Selfie</h5>
            <video id="video" autoplay style="width:100%;max-width:400px;border-radius:12px;"></video>
            <canvas id="canvas" style="display:none;"></canvas>
            <div class="mt-3">
                <button class="btn btn-primary" id="btnCapture">
                    <i class="fas fa-camera"></i> Ambil Foto
                </button>
                <button class="btn btn-danger" id="btnCloseCamera">
                    <i class="fas fa-times"></i> Tutup
                </button>
            </div>
        </div>
        
        <div class="stat-card text-center" id="photoPreview" style="display:none;">
            <h5 class="mb-3">Preview Foto</h5>
            <img id="photoResult" class="photo-preview" style="width:200px;height:200px;border-radius:12px;object-fit:cover;">
            <div class="mt-3">
                <button class="btn btn-success" id="btnConfirmPhoto">
                    <i class="fas fa-check"></i> Konfirmasi
                </button>
                <button class="btn btn-warning" id="btnRetakePhoto">
                    <i class="fas fa-redo"></i> Ulangi
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let stream = null;
let capturedPhoto = null;
let currentAction = '';

function startCamera() {
    if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
        navigator.mediaDevices.getUserMedia({ video: true })
            .then(function(mediaStream) {
                stream = mediaStream;
                document.getElementById('video').srcObject = mediaStream;
                document.getElementById('cameraContainer').style.display = 'block';
                document.getElementById('photoPreview').style.display = 'none';
            })
            .catch(function(err) {
                Swal.fire('Error', 'Tidak dapat mengakses kamera: ' + err.message, 'error');
            });
    } else {
        Swal.fire('Error', 'Browser tidak mendukung kamera', 'error');
    }
}

function stopCamera() {
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
        stream = null;
    }
    document.getElementById('cameraContainer').style.display = 'none';
}

function capturePhoto() {
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0);
    capturedPhoto = canvas.toDataURL('image/jpeg');
    document.getElementById('photoResult').src = capturedPhoto;
    document.getElementById('cameraContainer').style.display = 'none';
    document.getElementById('photoPreview').style.display = 'block';
    stopCamera();
}

function getLocation() {
    return new Promise((resolve, reject) => {
        if (!navigator.geolocation) {
            reject('Geolocation tidak didukung');
            return;
        }
        navigator.geolocation.getCurrentPosition(
            position => resolve(position),
            error => reject(error.message)
        );
    });
}

function getAddress(lat, lng) {
    return fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
        .then(res => res.json())
        .then(data => data.display_name || 'Alamat tidak ditemukan')
        .catch(() => 'Alamat tidak ditemukan');
}

$('#btnCheckIn').click(function() {
    currentAction = 'checkin';
    startCamera();
});

$('#btnCheckOut').click(function() {
    currentAction = 'checkout';
    startCamera();
});

$('#btnCapture').click(capturePhoto);

$('#btnRetakePhoto').click(function() {
    document.getElementById('photoPreview').style.display = 'none';
    startCamera();
});

$('#btnConfirmPhoto').click(async function() {
    try {
        // Get location
        const position = await getLocation();
        const lat = position.coords.latitude;
        const lng = position.coords.longitude;
        const address = await getAddress(lat, lng);
        
        // Submit
        const data = {
            latitude: lat,
            longitude: lng,
            address: address,
            photo: capturedPhoto
        };
        
        const url = currentAction === 'checkin' 
            ? '{{ route("karyawan.absensi.check-in") }}' 
            : '{{ route("karyawan.absensi.check-out") }}';
        
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(data)
        });
        
        const result = await response.json();
        
        if (result.success) {
            Swal.fire('Berhasil', result.message, 'success')
                .then(() => location.reload());
        } else {
            Swal.fire('Gagal', result.message, 'error');
        }
    } catch (error) {
        Swal.fire('Error', error.message || 'Terjadi kesalahan', 'error');
    }
});

$('#btnCloseCamera').click(function() {
    stopCamera();
    document.getElementById('cameraContainer').style.display = 'none';
});
</script>
@endpush
@endsection