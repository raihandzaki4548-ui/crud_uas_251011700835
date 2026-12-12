
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kamar - Grand Horizon Hotel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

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
            padding: 25px;
        }

        .btn-gold {
            display: inline-block;
            background: #c6a15b;
            color: #101827;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            padding: 11px 20px;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-gold:hover {
            background: #dfbd79;
            color: #101827;
        }

        .table {
            color: #e5eaf1;
            border-color: #344156;
            vertical-align: middle;
        }

        .table th {
            color: #c6a15b;
            white-space: nowrap;
        }

        .table td {
            color: #e5eaf1;
        }

        .room-image {
            width: 85px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }

        .dataTables_wrapper,
        .dataTables_wrapper label,
        .dataTables_info,
        .dataTables_length,
        .dataTables_filter {
            color: #e5eaf1 !important;
        }

        .dataTables_wrapper input,
        .dataTables_wrapper select {
            background: #101827 !important;
            color: white !important;
            border: 1px solid #344156 !important;
            border-radius: 5px;
            padding: 5px;
        }

        .page-link {
            background: #1b2738;
            border-color: #344156;
            color: #c6a15b;
        }

        .page-item.active .page-link {
            background: #c6a15b;
            border-color: #c6a15b;
            color: #101827;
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
        }

        table.dataTable tbody td {
    color: #212529 !important;
    background-color: #ffffff !important;
}

table.dataTable thead th {
    color: #c5a46d !important;
    background-color: #ffffff !important;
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
            <i class="bi bi-grid me-2"></i> Dashboard
        </a>

        <a href="{{ route('admin.hotels.index') }}" class="nav-link active">
            <i class="bi bi-door-open me-2"></i> Data Kamar
        </a>

        <form action="{{ route('logout') }}" method="POST" style="margin-top: 40px;">
            @csrf
            <button type="submit" class="nav-link logout-btn">
                <i class="bi bi-box-arrow-left me-2"></i> Logout
            </button>
        </form>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <p class="text-gold mb-1">HOTEL MANAGEMENT</p>
                <h2 class="fw-bold mb-1">Data Kamar</h2>
                <p class="muted mb-0">
                    Kelola informasi dan ketersediaan kamar hotel.
                </p>
            </div>

            <div class="d-flex gap-2 flex-wrap">

                <a href="{{ route('admin.hotels.create') }}" class="btn-gold">
                    <i class="bi bi-plus-lg me-2"></i> Tambah Kamar
                </a>

                <a href="{{ route('admin.hotels.export-pdf') }}" class="btn btn-danger">
                    <i class="bi bi-file-earmark-pdf me-2"></i> Export PDF
                </a>

            </div>

        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="content-card">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

                <div>
                    <h5 class="fw-bold mb-1">Daftar Kamar Hotel</h5>
                    <small class="muted">
                        Total {{ $hotels->count() }} data kamar
                    </small>
                </div>

                <span class="text-gold">
                    <i class="bi bi-buildings me-1"></i>
                    Grand Horizon Hotel
                </span>

            </div>

            <div class="table-responsive">

                <table id="tabelKamar" class="table table-hover">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Gambar</th>
                            <th>Tipe Kamar</th>
                            <th>Harga / Malam</th>
                            <th>Fasilitas</th>
                            <th>Kapasitas</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($hotels as $hotel)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <img
                                        src="{{ asset('storage/' . $hotel->gambar) }}"
                                        class="room-image"
                                        alt="{{ $hotel->tipe_kamar }}"
                                    >
                                </td>

                                <td class="fw-semibold">
                                    {{ $hotel->tipe_kamar }}
                                </td>

                                <td class="text-gold">
                                    Rp {{ number_format($hotel->harga_per_malam, 0, ',', '.') }}
                                </td>

                                <td>{{ $hotel->fasilitas }}</td>

                                <td>{{ $hotel->kapasitas_orang }} Orang</td>

                                <td>
                                    @if($hotel->status === 'Tersedia')
                                        <span class="badge bg-success">Tersedia</span>
                                    @else
                                        <span class="badge bg-danger">Tidak Tersedia</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-2">

                                        <!-- DETAIL -->
                                        <a href="{{ route('admin.hotels.show', $hotel->id) }}"
                                           class="btn btn-sm btn-outline-info"
                                           title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <!-- EDIT -->
                                        <a href="{{ route('admin.hotels.edit', $hotel->id) }}"
                                           class="btn btn-sm btn-outline-warning"
                                           title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <!-- HAPUS -->
                                        <form
                                            action="{{ route('admin.hotels.destroy', $hotel->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data kamar ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

                @if($hotels->isEmpty())
                    <p class="text-center muted mt-3">
                        Belum ada data kamar. Silakan tambahkan data kamar terlebih dahulu.
                    </p>
                @endif

            </div>

        </div>

        <p class="muted text-center mt-4 small">
            © {{ date('Y') }} Grand Horizon Hotel. All Rights Reserved.
        </p>

    </main>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function () {
        $('#tabelKamar').DataTable({
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                zeroRecords: "Data tidak ditemukan",
                emptyTable: "Belum ada data kamar.",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                }
            }
        });
    });
</script>

</body>
</html>
