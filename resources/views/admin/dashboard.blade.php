
@php
    $totalKamar = \App\Models\Hotel::count();
    $kamarTersedia = \App\Models\Hotel::where('status', 'Tersedia')->count();
    $kamarTidakTersedia = \App\Models\Hotel::where('status', 'Tidak Tersedia')->count();
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Grand Horizon Hotel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #f4f5f7;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: #17212b;
            color: white;
            padding: 25px 18px;
        }

        .brand {
            color: #c6a15b;
            letter-spacing: 2px;
            font-weight: bold;
        }

        .sidebar a {
            display: block;
            color: #cbd5df;
            text-decoration: none;
            padding: 13px;
            border-radius: 8px;
            margin-top: 10px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #c6a15b;
            color: white;
        }

        .main-content {
            padding: 30px;
        }

        .stat-card {
            border: none;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 3px 15px rgba(0,0,0,.05);
        }

        .stat-icon {
            font-size: 30px;
            color: #c6a15b;
        }

        .topbar {
            background: white;
            padding: 18px 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <div class="col-md-2 sidebar">
            <h5 class="brand mb-4">GRAND HORIZON</h5>
            <small class="text-secondary">ADMIN PANEL</small>

            <a href="{{ route('admin.dashboard') }}" class="active">
                <i class="bi bi-grid me-2"></i> Dashboard
            </a>

            <a href="{{ route('admin.hotels.index') }}">
                <i class="bi bi-building me-2"></i> Data Kamar
            </a>

            <hr class="border-secondary">

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light w-100">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </button>
            </form>
        </div>

        <div class="col-md-10 main-content">

            <div class="topbar d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="fw-bold mb-1">Dashboard Admin</h4>
                    <small class="text-muted">Hotel Management System</small>
                </div>

                <div>
                    <i class="bi bi-person-circle me-2"></i>
                    {{ Auth::user()->name }}
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <h5 class="fw-bold mb-4">Selamat Datang, Admin!</h5>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="card stat-card">
                        <i class="bi bi-building stat-icon"></i>
                        <h6 class="text-muted mt-3">Total Data Kamar</h6>
                        <h2 class="fw-bold">{{ $totalKamar }}</h2>
                        <small class="text-muted">Data kamar hotel</small>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card stat-card">
                        <i class="bi bi-check-circle stat-icon"></i>
                        <h6 class="text-muted mt-3">Kamar Tersedia</h6>
                        <h2 class="fw-bold">{{ $kamarTersedia }}</h2>
                        <small class="text-muted">Kamar siap digunakan</small>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card stat-card">
                        <i class="bi bi-door-closed stat-icon"></i>
                        <h6 class="text-muted mt-3">Kamar Tidak Tersedia</h6>
                        <h2 class="fw-bold">{{ $kamarTidakTersedia }}</h2>
                        <small class="text-muted">Kamar tidak tersedia</small>
                    </div>
                </div>

            </div>

            <div class="card stat-card mt-4">
                <h5 class="fw-bold">Informasi Sistem</h5>
                <p class="text-muted mb-0">
                    Selamat datang di sistem pengelolaan data kamar
                    Grand Horizon Hotel. Gunakan menu Data Kamar
                    untuk mengelola informasi kamar hotel.
                </p>
            </div>

        </div>
    </div>
</div>

</body>
</html>
