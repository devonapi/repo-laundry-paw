<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Staff - Sistem Informasi Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <nav class="bg-blue-700 text-white px-6 py-4 shadow">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <span class="font-bold text-lg">Sistem Informasi Laundry — Staff</span>
            <div class="flex items-center gap-4">
                <a href="{{ route('staff.dashboard') }}" class="text-sm underline font-semibold">Dashboard Staff</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-sm font-medium px-3 py-1.5 rounded">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-6">Dashboard Operasional Staff</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <div class="bg-white p-5 rounded-lg shadow-sm border-l-4 border-amber-500">
                <p class="text-sm text-slate-500">Cucian Sedang Diproses</p>
                <p class="text-2xl font-bold mt-1">{{ $pesananProses }} Pesanan</p>
            </div>
            <div class="bg-white p-5 rounded-lg shadow-sm border-l-4 border-emerald-600">
                <p class="text-sm text-slate-500">Cucian Selesai / Diambil</p>
                <p class="text-2xl font-bold mt-1">{{ $pesananSelesai }} Pesanan</p>
            </div>
            <div class="bg-white p-5 rounded-lg shadow-sm border-l-4 border-rose-500">
                <p class="text-sm text-slate-500">Pesanan Belum Lunas</p>
                <p class="text-2xl font-bold mt-1">{{ $belumLunas }} Pesanan</p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6 overflow-x-auto">
            <h2 class="text-lg font-semibold mb-4">Antrian Cucian Aktif</h2>
            <table class="w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b text-slate-600">
                        <th class="py-3 px-4">No. Invoice</th>
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">Pelanggan</th>
                        <th class="py-3 px-4">Layanan</th>
                        <th class="py-3 px-4">Berat</th>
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
                    @forelse ($antrianPesanan as $order)
                        <tr class="border-b hover:bg-slate-50">
                            <td class="py-3 px-4 font-medium">{{ $order->invoice_number }}</td>
                            <td class="py-3 px-4">{{ \Carbon\Carbon::parse($order->order_date)->format('d/m/Y') }}</td>
                            <td class="py-3 px-4">{{ $order->customer->name ?? '-' }}</td>
                            <td class="py-3 px-4">{{ $order->service->name ?? '-' }}</td>
                            <td class="py-3 px-4">{{ $order->weight_kg }} kg</td>
                            <td class="py-3 px-4">{{ $labelStatus[$order->laundry_status] ?? $order->laundry_status }}</td>
                            <td class="py-3 px-4">{{ $order->payment_status === 'paid' ? 'Lunas' : 'Belum Lunas' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-4 text-center text-slate-500">Tidak ada antrian cucian aktif.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>