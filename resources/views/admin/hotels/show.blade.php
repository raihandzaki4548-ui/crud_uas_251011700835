
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kamar - Grand Horizon Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f5f6fa;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #172033;
            color: white;
            padding: 25px 18px;
            position: fixed;
            top: 0;
            left: 0;
        }

        .sidebar h4 {
            color: #d4af72;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #d4af72;
            color: #172033;
        }

        .main-content {
            margin-left: 250px;
            padding: 35px;
        }

        .content-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .room-image {
            width: 100%;
            max-height: 350px;
            object-fit: cover;
            border-radius: 10px;
        }

        .label-data {
            color: #777;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .value-data {
            font-weight: 600;
            margin-bottom: 20px;
        }

        .gold {
            color: #b08b4f;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h4>GRAND HORIZON</h4>

        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.hotels.index') }}" class="active">Data Kamar</a>

        <form action="{{ route('logout') }}" method="POST" class="mt-4">
            @csrf
            <button type="submit" class="btn btn-outline-light w-100">
                Logout
            </button>
        </form>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold">Detail Kamar</h3>
                <p class="text-muted">Informasi lengkap kamar hotel</p>
            </div>

            <a href="{{ route('admin.hotels.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>

        <div class="content-card">
            <div class="row g-4">
                <div class="col-md-5">
                    @if($hotel->gambar)
                        <img
                            src="{{ asset('storage/' . $hotel->gambar) }}"
                            alt="{{ $hotel->tipe_kamar }}"
                            class="room-image"
                        >
                    @else
                        <div class="bg-light rounded p-5 text-center">
                            Gambar tidak tersedia
                        </div>
                    @endif
                </div>

                <div class="col-md-7">
                    <h4 class="fw-bold mb-4">{{ $hotel->tipe_kamar }}</h4>

                    <div class="row">
                        <div class="col-sm-6">
                            <p class="label-data">ID Hotel</p>
                            <p class="value-data">{{ $hotel->id }}</p>
                        </div>

                        <div class="col-sm-6">
                            <p class="label-data">Harga per Malam</p>
                            <p class="value-data gold">
                                Rp {{ number_format($hotel->harga_per_malam, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="col-sm-6">
                            <p class="label-data">Kapasitas Orang</p>
                            <p class="value-data">
                                {{ $hotel->kapasitas_orang }} Orang
                            </p>
                        </div>

                        <div class="col-sm-6">
                            <p class="label-data">Status</p>
                            <p class="value-data">
                                @if($hotel->status == 'Tersedia')
                                    <span class="badge bg-success">Tersedia</span>
                                @else
                                    <span class="badge bg-danger">Tidak Tersedia</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <p class="label-data">Fasilitas</p>
                    <p class="value-data">{{ $hotel->fasilitas }}</p>

                    <a href="{{ route('admin.hotels.edit', $hotel->id) }}"
                       class="btn btn-warning">
                        Edit Kamar
                    </a>

                    <a href="{{ route('admin.hotels.index') }}"
                       class="btn btn-secondary">
                        Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
