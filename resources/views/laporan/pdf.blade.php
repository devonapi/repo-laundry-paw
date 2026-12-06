<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi Laundry</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #222; }
        h2 { margin-bottom: 4px; }
        .subtitle { margin-top: 0; color: #555; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #999; padding: 6px 8px; text-align: left; }
        th { background-color: #f0f4f8; }
        .summary { margin-top: 16px; }
        .summary p { margin: 4px 0; }
    </style>
</head>
<body>
    <h2>Laporan Transaksi Laundry</h2>
    <p class="subtitle">Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No. Invoice</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Layanan</th>
                <th>Berat</th>
                <th>Total Harga</th>
                <th>Status Cucian</th>
                <th>Pembayaran</th>
            </tr>
        </thead>
        <tbody>
            @php
                $labelStatus = [
                    'received' => 'Diterima',
                    'washing' => 'Dicuci',
                    'drying' => 'Dikeringkan',
                    'ironing' => 'Disetrika',
                    'packing' => 'Dikemas',
                    'done' => 'Selesai',
                    'picked_up' => 'Sudah Diambil',
                ];
            @endphp
            @forelse ($orders as $index => $order)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $order->invoice_number }}</td>
                    <td>{{ \Carbon\Carbon::parse($order->order_date)->format('d/m/Y') }}</td>
                    <td>{{ $order->customer->name ?? '-' }}</td>
                    <td>{{ $order->service->name ?? '-' }}</td>
                    <td>{{ $order->weight_kg }} kg</td>
                    <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td>{{ $labelStatus[$order->laundry_status] ?? $order->laundry_status }}</td>
                    <td>{{ $order->payment_status === 'paid' ? 'Lunas' : 'Belum Lunas' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align:center;">Tidak ada data transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        <p><strong>Total Berat Cucian:</strong> {{ number_format($totalBerat, 2, ',', '.') }} Kg</p>
        <p><strong>Total Pendapatan Lunas:</strong> Rp {{ number_format($totalOmzetLunas, 0, ',', '.') }}</p>
        <p><strong>Total Tagihan Belum Lunas:</strong> Rp {{ number_format($totalBelumLunas, 0, ',', '.') }}</p>
    </div>
</body>
</html>