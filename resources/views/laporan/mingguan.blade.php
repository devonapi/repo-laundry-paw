<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Mingguan - Sistem Informasi Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <nav class="bg-blue-700 text-white px-6 py-4 shadow">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <span class="font-bold text-lg">Sistem Informasi Laundry</span>
            <div class="space-x-4 text-sm">
                <a href="{{ route('dashboard') }}" class="hover:underline">Dashboard</a>
                <a href="{{ route('laporan.mingguan') }}" class="underline font-semibold">Laporan Mingguan</a>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto p-6">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-6">
            <h1 class="text-2xl font-bold">Laporan Transaksi Mingguan</h1>

            <div class="flex gap-2">
                <a href="{{ route('laporan.export.csv', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
                   class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium px-4 py-2 rounded shadow-sm">
                    Export CSV
                </a>
                <a href="{{ route('laporan.export.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
                   class="bg-rose-600 hover:bg-rose-700 text-white text-sm font-medium px-4 py-2 rounded shadow-sm">
                    Export PDF
                </a>
            </div>
        </div>

        <form method="GET" action="{{ route('laporan.mingguan') }}" class="bg-white p-4 rounded-lg shadow-sm mb-6 flex flex-wrap items-end gap-4">
            <div>
                <label for="start_date" class="block text-xs font-semibold text-slate-600 mb-1">Dari Tanggal</label>
                <input type="date" id="start_date" name="start_date" value="{{ $startDate }}"
                       class="border rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label for="end_date" class="block text-xs font-semibold text-slate-600 mb-1">Sampai Tanggal</label>
                <input type="date" id="end_date" name="end_date" value="{{ $endDate }}"
                       class="border rounded px-3 py-2 text-sm">
            </div>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-5 py-2 rounded">
                Tampilkan Laporan
            </button>
        </form>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white p-4 rounded-lg shadow-sm">
                <p class="text-xs text-slate-500">Total Berat Cucian</p>
                <p class="text-xl font-bold mt-1">{{ number_format($totalBerat, 2, ',', '.') }} Kg</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow-sm">
                <p class="text-xs text-slate-500">Pendapatan Lunas (Periode Ini)</p>
                <p class="text-xl font-bold text-green-700 mt-1">Rp {{ number_format($totalOmzetLunas, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow-sm">
                <p class="text-xs text-slate-500">Belum Lunas (Periode Ini)</p>
                <p class="text-xl font-bold text-rose-600 mt-1">Rp {{ number_format($totalBelumLunas, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6 overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b text-slate-600">
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">No. Invoice</th>
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">Pelanggan</th>
                        <th class="py-3 px-4">Layanan</th>
                        <th class="py-3 px-4">Berat</th>
                        <th class="py-3 px-4">Total Harga</th>
                        <th class="py-3 px-4">Status Cucian</th>
                        <th class="py-3 px-4">Pembayaran</th>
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
                        <tr class="border-b hover:bg-slate-50">
                            <td class="py-3 px-4">{{ $index + 1 }}</td>
                            <td class="py-3 px-4 font-medium">{{ $order->invoice_number }}</td>
                            <td class="py-3 px-4">{{ \Carbon\Carbon::parse($order->order_date)->format('d/m/Y') }}</td>
                            <td class="py-3 px-4">{{ $order->customer->name ?? '-' }}</td>
                            <td class="py-3 px-4">{{ $order->service->name ?? '-' }}</td>
                            <td class="py-3 px-4">{{ $order->weight_kg }} kg</td>
                            <td class="py-3 px-4">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td class="py-3 px-4">{{ $labelStatus[$order->laundry_status] ?? $order->laundry_status }}</td>
                            <td class="py-3 px-4">
                                {{ $order->payment_status === 'paid' ? 'Lunas' : 'Belum Lunas' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-4 text-center text-slate-500">Tidak ada transaksi pada rentang tanggal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>