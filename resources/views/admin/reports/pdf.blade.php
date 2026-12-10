<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Galeri Foto - Lensa Alam Indonesia</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1f2937;
            margin: 20px;
        }
        .header {
            border-bottom: 2px solid #1b4332;
            padding-bottom: 10px;
            margin-bottom: 18px;
        }
        .header h1 {
            margin: 0 0 4px 0;
            font-size: 18px;
            color: #1b4332;
        }
        .header p {
            margin: 0;
            font-size: 10px;
            color: #4b5563;
        }
        .meta {
            margin-bottom: 14px;
            font-size: 10px;
            color: #374151;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background-color: #1b4332;
            color: #ffffff;
            text-align: left;
            padding: 8px 6px;
            font-size: 10px;
            border: 1px solid #1b4332;
        }
        td {
            padding: 7px 6px;
            border: 1px solid #d1d5db;
            vertical-align: top;
        }
        tr:nth-child(even) td {
            background-color: #f9fafb;
        }
        .footer {
            margin-top: 20px;
            font-size: 9px;
            color: #6b7280;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $company->company_name ?? 'Lensa Alam Indonesia' }} — Laporan Data Galeri Foto</h1>
        <p>{{ $company->address ?? 'Indonesia' }} | {{ $company->email ?? 'halo@lensaalam.id' }} | {{ $company->phone ?? '-' }}</p>
    </div>

    <div class="meta">
        <strong>Kategori:</strong> {{ $category && $category !== 'all' ? $category : 'Semua Kategori' }} &nbsp;|&nbsp;
        <strong>Total Data:</strong> {{ $photos->count() }} Foto &nbsp;|&nbsp;
        <strong>Dicetak pada:</strong> {{ $generatedAt }} WIB
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 28px; text-align: center;">No</th>
                <th style="width: 170px;">Judul Foto</th>
                <th style="width: 110px;">Kategori</th>
                <th style="width: 160px;">Lokasi</th>
                <th style="width: 120px;">Fotografer</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($photos as $index => $photo)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td><strong>{{ $photo->title }}</strong></td>
                    <td>{{ $photo->category }}</td>
                    <td>{{ $photo->location }}</td>
                    <td>{{ $photo->photographer }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($photo->description, 140) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 16px;">Tidak ada data foto.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen dihasilkan secara otomatis oleh Sistem Administrator Lensa Alam Indonesia.
    </div>
</body>
</html>
