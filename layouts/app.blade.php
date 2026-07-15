<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Absensi Online')</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #2c3e50 0%, #1a252f 100%);
            color: #fff;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            border-radius: 8px;
            margin: 4px 8px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: #fff;
        }
        .sidebar .nav-link.active {
            background: #3498db;
            color: #fff;
        }
        .sidebar .nav-link i {
            width: 24px;
            margin-right: 12px;
        }
        .sidebar .brand {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar .brand h4 {
            margin: 0;
            font-weight: 600;
        }
        .main-content {
            padding: 20px;
        }
        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-card .icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #fff;
        }
        .stat-card .icon-primary { background: #3498db; }
        .stat-card .icon-success { background: #2ecc71; }
        .stat-card .icon-warning { background: #f39c12; }
        .stat-card .icon-danger { background: #e74c3c; }
        .stat-card .icon-info { background: #1abc9c; }
        .stat-card .icon-secondary { background: #95a5a6; }
        .table-responsive {
            background: #fff;
            border-radius: 12px;
            padding: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .badge-status {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
        }
        .btn-checkin {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: #fff;
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-checkin:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(46, 204, 113, 0.4);
        }
        .btn-checkout {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: #fff;
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-checkout:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(231, 76, 60, 0.4);
        }
        #camera-container {
            display: none;
            margin: 20px 0;
            position: relative;
        }
        #camera-container video {
            width: 100%;
            max-width: 400px;
            border-radius: 12px;
            border: 2px solid #3498db;
        }
        #camera-container canvas {
            display: none;
        }
        .photo-preview {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #3498db;
        }
        .notification-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #e74c3c;
            color: #fff;
            border-radius: 50%;
            padding: 2px 8px;
            font-size: 12px;
        }
        .dropdown-notification {
            max-height: 400px;
            overflow-y: auto;
            width: 350px;
        }
        .dropdown-notification .notification-item {
            padding: 10px 15px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
        }
        .dropdown-notification .notification-item:hover {
            background: #f8f9fa;
        }
        .dropdown-notification .notification-item.unread {
            background: #e8f4fd;
            border-left: 3px solid #3498db;
        }
        @media print {
            .sidebar, .navbar, .btn, .no-print { display: none !important; }
            .main-content { margin-left: 0 !important; padding: 0 !important; }
        }
    </style>
    @stack('styles')
</head>
<body>
    @auth
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 col-lg-2 d-md-block sidebar p-0">
                <div class="brand">
                    <h4><i class="fas fa-fingerprint"></i> Absensi</h4>
                    <small class="text-light">Online System</small>
                </div>
                <nav class="nav flex-column mt-3">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="fas fa-chart-pie"></i> Dashboard
                    </a>
                    
                    @if(auth()->user()->isKaryawan())
                    <a class="nav-link {{ request()->routeIs('karyawan.absensi*') ? 'active' : '' }}" href="{{ route('karyawan.absensi') }}">
                        <i class="fas fa-check-circle"></i> Absensi
                    </a>
                    <a class="nav-link {{ request()->routeIs('karyawan.riwayat*') ? 'active' : '' }}" href="{{ route('karyawan.riwayat') }}">
                        <i class="fas fa-history"></i> Riwayat
                    </a>
                    <a class="nav-link {{ request()->routeIs('karyawan.izin*') ? 'active' : '' }}" href="{{ route('karyawan.izin.index') }}">
                        <i class="fas fa-file-alt"></i> Izin & Cuti
                    </a>
                    @endif

                    @if(auth()->user()->isAdmin())
                    <a class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                        <i class="fas fa-users"></i> Pengguna
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.leave-requests*') ? 'active' : '' }}" href="{{ route('admin.leave-requests.index') }}">
                        <i class="fas fa-inbox"></i> Permohonan
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">
                        <i class="fas fa-file-pdf"></i> Laporan
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}" href="{{ route('admin.settings.edit') }}">
                        <i class="fas fa-cog"></i> Pengaturan
                    </a>
                    @endif

                    <a class="nav-link {{ request()->routeIs('profile*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                        <i class="fas fa-user"></i> Profil
                    </a>
                    
                    <a class="nav-link text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 col-lg-10 ms-sm-auto px-4 main-content">
                <!-- Navbar -->
                <nav class="navbar navbar-expand-lg navbar-light bg-white rounded-3 shadow-sm mb-4 p-3">
                    <div class="container-fluid">
                        <span class="navbar-brand mb-0 h5">
                            @yield('title', 'Dashboard')
                        </span>
                        <div class="d-flex align-items-center gap-3">
                            <!-- Notifikasi -->
                            <div class="dropdown">
                                <a class="nav-link position-relative" href="#" id="notificationDropdown" data-bs-toggle="dropdown">
                                    <i class="fas fa-bell fa-lg"></i>
                                    <span id="notification-count" class="notification-badge d-none">0</span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end dropdown-notification" id="notification-list">
                                    <h6 class="dropdown-header">Notifikasi</h6>
                                    <div id="notification-items">
                                        <div class="text-center text-muted py-3">Tidak ada notifikasi</div>
                                    </div>
                                    <a href="{{ route('notifications.index') }}" class="dropdown-item text-center text-primary">
                                        Lihat Semua
                                    </a>
                                </div>
                            </div>
                            
                            <!-- Profil -->
                            <div class="dropdown">
                                <a class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                                    @if(auth()->user()->profile_photo)
                                    <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}" 
                                         class="rounded-circle" width="40" height="40" 
                                         style="object-fit: cover;">
                                    @else
                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" 
                                         style="width:40px;height:40px;font-weight:600;">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                    @endif
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><span class="dropdown-item-text fw-bold">{{ auth()->user()->name }}</span></li>
                                    <li><span class="dropdown-item-text text-muted small">{{ auth()->user()->role }}</span></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fas fa-user me-2"></i> Profil</a></li>
                                    <li>
                                        <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </nav>

                <!-- Content -->
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
                @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>
    @else
    @yield('content')
    @endauth

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        // Load notifications
        function loadNotifications() {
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
        loadNotifications();
        setInterval(loadNotifications, 30000);
    </script>
    @stack('scripts')
</body>
</html>