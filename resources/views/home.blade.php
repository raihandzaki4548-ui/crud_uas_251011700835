
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grand Horizon Hotel | Luxury Stay</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
        }

        .navbar {
            background: #17212b;
            padding: 18px 0;
        }

        .navbar-brand {
            color: #c6a15b !important;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .nav-link {
            color: white !important;
        }

        .hero {
            min-height: 480px;
            background: linear-gradient(rgba(15,25,35,.75), rgba(15,25,35,.75)),
                        url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1600&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            color: white;
            text-align: center;
        }

        .hero h1 {
            font-size: 48px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .gold {
            color: #c6a15b;
        }

        .btn-gold {
            background: #c6a15b;
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 5px;
        }

        .btn-gold:hover {
            background: #a98745;
            color: white;
        }

        .section-title {
            color: #17212b;
            font-weight: bold;
        }

        .room-card {
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,.08);
            height: 100%;
            transition: .3s;
        }

        .room-card:hover {
            transform: translateY(-5px);
        }

        .room-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .price {
            color: #b18a43;
            font-size: 21px;
            font-weight: bold;
        }

        .about-section {
            background: #17212b;
            color: white;
        }

        footer {
            background: #101820;
            color: #cbd5df;
            padding: 25px 0;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            GRAND HORIZON
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link" href="#beranda">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#kamar">Kamar</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#tentang">Tentang Kami</a>
                </li>
                <li class="nav-item ms-lg-3">
                    <a href="{{ route('login') }}" class="btn btn-gold">
                        Login Admin
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<section class="hero" id="beranda">
    <div class="container">
        <h5 class="gold mb-3">WELCOME TO GRAND HORIZON HOTEL</h5>

        <h1>EXPERIENCE LUXURY<br>AND COMFORT</h1>

        <p class="mt-3 mb-4">
            Nikmati pengalaman menginap yang nyaman,
            elegan, dan berkesan bersama kami.
        </p>

        <a href="#kamar" class="btn btn-gold">
            Lihat Pilihan Kamar
        </a>
    </div>
</section>

<section class="py-5" id="kamar">
    <div class="container">

        <div class="text-center mb-5">
            <h6 class="gold fw-bold">OUR ACCOMMODATION</h6>
            <h2 class="section-title">Pilihan Kamar Kami</h2>
            <p class="text-muted">
                Temukan kamar yang sesuai dengan kebutuhan dan kenyamanan Anda.
            </p>
        </div>

        <div class="row g-4">

            @forelse($hotels as $hotel)
                <div class="col-md-6 col-lg-3">
                    <div class="card room-card">

                        @if($hotel->gambar)
                            <img
                                src="{{ asset('storage/' . $hotel->gambar) }}"
                                class="room-img"
                                alt="{{ $hotel->tipe_kamar }}"
                            >
                        @else
                            <div class="room-img bg-secondary d-flex align-items-center justify-content-center text-white">
                                <i class="bi bi-building fs-1"></i>
                            </div>
                        @endif

                        <div class="card-body p-4">

                            <h5 class="fw-bold">
                                {{ $hotel->tipe_kamar }}
                            </h5>

                            <p class="text-muted small mb-2">
                                <i class="bi bi-people me-2"></i>
                                Kapasitas {{ $hotel->kapasitas_orang }} orang
                            </p>

                            <p class="text-muted small">
                                <i class="bi bi-stars me-2"></i>
                                {{ $hotel->fasilitas }}
                            </p>

                            <div class="price">
                                Rp {{ number_format($hotel->harga_per_malam, 0, ',', '.') }}
                                <small class="text-muted fs-6 fw-normal">/ malam</small>
                            </div>

                            <hr>

                            @if($hotel->status == 'Tersedia')
                                <span class="badge bg-success">
                                    Tersedia
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    Tidak Tersedia
                                </span>
                            @endif

                        </div>
                    </div>
                </div>

            @empty
                <div class="col-12 text-center">
                    <p class="text-muted">Belum ada data kamar tersedia.</p>
                </div>
            @endforelse

        </div>
    </div>
</section>

<section class="about-section py-5" id="tentang">
    <div class="container text-center">
        <h6 class="gold fw-bold">ABOUT US</h6>
        <h2 class="fw-bold mb-3">Grand Horizon Hotel</h2>

        <p class="mx-auto" style="max-width: 750px;">
            Grand Horizon Hotel hadir untuk memberikan pengalaman
            menginap yang nyaman dengan fasilitas berkualitas,
            pelayanan terbaik, dan suasana yang elegan.
            Kami berkomitmen menjadikan setiap kunjungan Anda
            sebagai pengalaman yang berkesan.
        </p>
    </div>
</section>

<footer>
    <div class="container text-center">
        <h5 class="gold fw-bold">GRAND HORIZON HOTEL</h5>
        <p class="mb-1">Experience Luxury and Comfort</p>
        <small>&copy; {{ date('Y') }} Grand Horizon Hotel. All Rights Reserved.</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
