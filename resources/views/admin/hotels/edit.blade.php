
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kamar - Grand Horizon Hotel</title>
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
        <h3 class="fw-bold mb-1">Edit Kamar</h3>
        <p class="text-muted mb-4">Perbarui informasi kamar hotel.</p>

        <div class="content-card">

            <form action="{{ route('admin.hotels.update', $hotel->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Gambar Kamar</label>

                    @if($hotel->gambar)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $hotel->gambar) }}"
                                 alt="Gambar Kamar"
                                 width="180"
                                 class="rounded">
                        </div>
                    @endif

                    <input type="file" name="gambar" class="form-control">
                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti gambar.
                    </small>

                    @error('gambar')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tipe Kamar</label>
                    <input type="text"
                           name="tipe_kamar"
                           class="form-control"
                           value="{{ old('tipe_kamar', $hotel->tipe_kamar) }}"
                           required>

                    @error('tipe_kamar')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga per Malam</label>
                    <input type="number"
                           name="harga_per_malam"
                           class="form-control"
                           value="{{ old('harga_per_malam', $hotel->harga_per_malam) }}"
                           min="0"
                           required>

                    @error('harga_per_malam')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Kapasitas Orang</label>
                    <input type="number"
                           name="kapasitas_orang"
                           class="form-control"
                           value="{{ old('kapasitas_orang', $hotel->kapasitas_orang) }}"
                           min="1"
                           required>

                    @error('kapasitas_orang')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="Tersedia"
                            {{ old('status', $hotel->status) == 'Tersedia' ? 'selected' : '' }}>
                            Tersedia
                        </option>

                        <option value="Tidak Tersedia"
                            {{ old('status', $hotel->status) == 'Tidak Tersedia' ? 'selected' : '' }}>
                            Tidak Tersedia
                        </option>
                    </select>

                    @error('status')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Fasilitas</label>
                    <textarea name="fasilitas"
                              class="form-control"
                              rows="4"
                              required>{{ old('fasilitas', $hotel->fasilitas) }}</textarea>

                    @error('fasilitas')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-warning">
                    Update Kamar
                </button>

                <a href="{{ route('admin.hotels.index') }}"
                   class="btn btn-secondary">
                    Batal
                </a>

            </form>
        </div>
    </div>

</body>
</html>
