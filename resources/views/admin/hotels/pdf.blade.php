
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kamar Hotel</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #222;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        p {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #555;
            padding: 8px;
            text-align: center;
            vertical-align: middle;
        }

        th {
            background-color: #c6a15b;
            color: #111;
        }

        .fasilitas {
            text-align: left;
        }
    </style>
</head>
<body>

    <h2>GRAND HORIZON HOTEL</h2>
    <p>Laporan Data Kamar Hotel</p>

    <table>
        <thead>
            <tr>
                <th>ID Hotel</th>
                <th>Tipe Kamar</th>
                <th>Harga per Malam</th>
                <th>Fasilitas</th>
                <th>Status</th>
                <th>Kapasitas Orang</th>
            </tr>
        </thead>

        <tbody>
            @forelse($hotels as $hotel)
                <tr>
                    <td>{{ $hotel->id }}</td>
                    <td>{{ $hotel->tipe_kamar }}</td>
                    <td>Rp {{ number_format($hotel->harga_per_malam, 0, ',', '.') }}</td>
                    <td class="fasilitas">{{ $hotel->fasilitas }}</td>
                    <td>{{ $hotel->status }}</td>
                    <td>{{ $hotel->kapasitas_orang }} Orang</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada data kamar.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
