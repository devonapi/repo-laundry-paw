<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pesanan - Reap Laundry</title>
</head>
<body>
    <h2>Daftar Pesanan Laundry</h2>

    @if (session('success'))
        <p style="color: green;"><strong>{{ session('success') }}</strong></p>
    @endif

    <a href="{{ route('orders.create') }}">+ Tambah Pesanan Baru</a>
    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No. Nota</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Layanan</th>
                <th>Berat (kg)</th>
                <th>Total Biaya</th>
                <th>Status Cucian & Bayar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>{{ $order->invoice_number }}</td>
                    <td>{{ $order->order_date ? \Illuminate\Support\Carbon::parse($order->order_date)->format('Y-m-d') : '-' }}</td>
                    <td>{{ $order->customer->name ?? '-' }}</td>
                    <td>{{ $order->service->name ?? '-' }}</td>
                    <td>{{ $order->weight_kg }}</td>
                    <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td>
                        <form action="{{ route('orders.update-status', $order->id) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <select name="laundry_status">
                                <option value="baju_masuk" {{ $order->laundry_status === 'baju_masuk' ? 'selected' : '' }}>
                                    baju_masuk
                                </option>
                                <option value="selesai" {{ $order->laundry_status === 'selesai' ? 'selected' : '' }}>
                                    selesai
                                </option>
                            </select>

                            <select name="payment_status">
                                <option value="belum_lunas" {{ $order->payment_status === 'belum_lunas' ? 'selected' : '' }}>
                                    belum_lunas
                                </option>
                                <option value="lunas" {{ $order->payment_status === 'lunas' ? 'selected' : '' }}>
                                    lunas
                                </option>
                            </select>

                            <button type="submit">Update</button>
                        </form>
                    </td>
                    <td>Staff: {{ $order->staff->name ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Belum ada data pesanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>