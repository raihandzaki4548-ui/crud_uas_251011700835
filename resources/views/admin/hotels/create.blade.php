
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kamar - Grand Horizon Hotel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #101827;
            color: #f1f3f5;
            font-family: Arial, sans-serif;
        }

        .page-layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            min-width: 250px;
            min-height: 100vh;
            background: #0b1220;
            padding: 30px 20px;
        }

        .brand {
            color: #c6a15b;
            font-size: 21px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .muted {
            color: #aeb8c7;
        }

        .nav-link {
            display: block;
            color: #aeb8c7;
            padding: 12px 15px;
            margin-top: 8px;
            border-radius: 8px;
            text-decoration: none;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #263247;
            color: #c6a15b;
        }

        .logout-btn {
            width: 100%;
            text-align: left;
            background: transparent;
            border: 0;
            cursor: pointer;
        }

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 35px;
        }

        .text-gold {
            color: #c6a15b;
        }

        .content-card {
            background: #1b2738;
            border: 1px solid #344156;
            border-radius: 14px;
            padding: 28px;
        }

        .form-label {
            display: block;
            color: #e5eaf1;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            width: 100%;
            background: #111c2c;
            color: white;
            border: 1px solid #3a4960;
            border-radius: 6px;
            padding: 11px;
        }

        .form-control:focus,
        .form-select:focus {
            background: #111c2c;
            color: white;
            border-color: #c6a15b;
            outline: none;
            box-shadow: 0 0 0 2px rgba(198, 161, 91, 0.2);
        }

        .form-select option {
            background: #111c2c;
            color: white;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px;
        }

        .btn-gold {
            display: inline-block;
            background: #c6a15b;
            color: #101827;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            padding: 11px 22px;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-gold:hover {
            background: #dfbd79;
            color: #101827;
        }

        .btn-cancel {
            display: inline-block;
            color: #aeb8c7;
            border: 1px solid #64748b;
            border-radius: 6px;
            padding: 11px 22px;
            text-decoration: none;
        }

        .btn-cancel:hover {
            background: #263247;
            color: white;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 25px;
        }

        .alert-danger {
            background: #842029;
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .page-layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                min-width: 100%;
                min-height: auto;
            }

            .main-content {
                padding: 20px 15px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="page-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">GRAND HORIZON</div>
        <small class="muted">HOTEL MANAGEMENT</small>

        <hr style="border-color: #344156; margin: 25px 0;">

        <a href="{{ route('admin.dashboard') }}" class="nav-link">
            Dashboard
        </a>

        <a href="{{ route('admin.hotels.index') }}" class="nav-link active">
            Data Kamar
        </a>

        <form action="{{ route('logout') }}" method="POST" style="margin-top: 40px;">
            @csrf
            <button type="submit" class="nav-link logout-btn">
                Logout
            </button>
        </form>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <p class="text-gold mb-1">HOTEL MANAGEMENT</p>

        <h2 class="fw-bold">Tambah Kamar</h2>

        <p class="muted mb-4">
            Masukkan informasi kamar baru ke dalam sistem.
        </p>

        <div class="content-card">

            <h5 class="fw-bold mb-1">Informasi Kamar</h5>

            <p class="muted mb-4">
                Lengkapi seluruh data kamar berikut.
            </p>

            @if($errors->any())
                <div class="alert-danger">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.hotels.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="form-grid">

                    <div>
                        <label class="form-label">Gambar Kamar</label>
                        <input type="file"
                               name="gambar"
                               class="form-control"
                               accept="image/jpeg,image/png,image/webp"
                               required>
                    </div>

                    <div>
                        <label class="form-label">Tipe Kamar</label>
                        <input type="text"
                               name="tipe_kamar"
                               class="form-control"
                               value="{{ old('tipe_kamar') }}"
                               placeholder="Contoh: Deluxe Room"
                               required>
                    </div>

                    <div>
                        <label class="form-label">Harga per Malam (Rp)</label>
                        <input type="number"
                               name="harga_per_malam"
                               class="form-control"
                               value="{{ old('harga_per_malam') }}"
                               min="0"
                               placeholder="750000"
                               required>
                    </div>

                    <div>
                        <label class="form-label">Kapasitas Orang</label>
                        <input type="number"
                               name="kapasitas_orang"
                               class="form-control"
                               value="{{ old('kapasitas_orang') }}"
                               min="1"
                               placeholder="2"
                               required>
                    </div>

                    <div>
                        <label class="form-label">Status Kamar</label>
                        <select name="status" class="form-select" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="Tersedia">Tersedia</option>
                            <option value="Tidak Tersedia">Tidak Tersedia</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Fasilitas</label>
                        <textarea name="fasilitas"
                                  class="form-control"
                                  rows="3"
                                  placeholder="AC, WiFi, TV, Breakfast"
                                  required>{{ old('fasilitas') }}</textarea>
                    </div>

                </div>

                <hr style="border-color: #344156; margin-top: 30px;">

                <div class="form-actions">

                    <a href="{{ route('admin.hotels.index') }}"
                       class="btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn-gold">
                        Simpan Kamar
                    </button>

                </div>

            </form>

        </div>

    </main>

</div>

</body>
</html>
