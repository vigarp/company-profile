<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Data Produk &amp; Layanan - NexaTech Solutions</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; font-size: 12px; color: #111; }
        h2 { font-size: 20px; margin: 0 0 4px; }
        p { margin: 0 0 14px; color: #555; }
        table { width: 100%; border-collapse: collapse; }
        table, th, td { border: 1px solid #000; }
        th { padding: 8px 6px; background: #eee; text-align: center; }
        td { padding: 6px; vertical-align: top; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <h2>Laporan Data Produk &amp; Layanan - NexaTech Solutions</h2>
    <p>Dicetak pada {{ now()->format('d-m-Y H:i') }} &middot; Total {{ $services->count() }} layanan</p>
    <table>
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 24%;">Judul Layanan</th>
                <th style="width: 16%;">Kategori</th>
                <th style="width: 22%;">Teknologi</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 24%;">Deskripsi Ringkas</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($services as $service)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $service->title }}</td>
                    <td>{{ $service->category }}</td>
                    <td>{{ $service->technologies ?: '-' }}</td>
                    <td class="text-center">{{ $service->status }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($service->description, 120) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
