<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #25231f; font-size: 11px; }
        h1 { color: #183b35; margin-bottom: 4px; }
        .meta { color: #6b655c; margin-bottom: 22px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #183b35; color: white; padding: 8px; text-align: left; }
        td { border-bottom: 1px solid #d9d2c5; padding: 7px; vertical-align: top; }
        tr:nth-child(even) td { background: #f6f2e9; }
        .footer { margin-top: 20px; text-align: right; color: #777; }
    </style>
</head>
<body>
    <h1>Laporan Koleksi Museum Nusantara</h1>
    <div class="meta">Dicetak pada {{ now()->translatedFormat('d F Y H:i') }} WIB · Total {{ $koleksi->count() }} koleksi</div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Koleksi</th>
                <th>Tahun</th>
                <th>Kategori</th>
                <th>Lokasi Penyimpanan</th>
                <th>Asal Koleksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($koleksi as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_koleksi }}</td>
                    <td>{{ $item->tahun }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->lokasi_penyimpanan }}</td>
                    <td>{{ $item->asal_koleksi }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer">Museum Nusantara — Sistem Pengelolaan Koleksi</div>
</body>
</html>
