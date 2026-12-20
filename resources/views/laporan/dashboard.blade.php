<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Ringkas - Sistem Informasi Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <nav class="bg-blue-700 text-white px-6 py-4 shadow">
        <div class="max-w-6xl mx-auto flex flex-wrap justify-between items-center gap-4">
            <span class="font-bold text-lg">Sistem Informasi Laundry</span>
            <div class="flex flex-wrap items-center gap-4 text-sm">
                <a href="{{ route('dashboard') }}" class="underline font-semibold">Dashboard</a>
                <a href="{{ route('laporan.mingguan') }}" class="hover:underline">Laporan Mingguan</a>
                <a href="{{ route('staff.index') }}" class="hover:underline">Staf</a>

                @auth
                    <span class="text-blue-100">
                        {{ auth()->user()->name }}
                        <span class="ml-1 px-2 py-0.5 text-xs rounded bg-blue-900/70 uppercase">
                            {{ auth()->user()->role }}
                        </span>
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="inline m-0">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded bg-white text-blue-700 font-medium hover:bg-blue-50 transition">
                            Logout
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto p-6">
        <h1 class="text-2xl font-bold mb-6">Dashboard Ringkas Operasional</h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
            <div class="bg-white p-5 rounded-lg shadow-sm border-l-4 border-blue-600">
                <p class="text-sm text-slate-500">Total Semua Pesanan</p>
                <p class="text-2xl font-bold mt-1">{{ $totalPesanan }} Pesanan</p>
            </div>
            <div class="bg-white p-5 rounded-lg shadow-sm border-l-4 border-amber-500">
                <p class="text-sm text-slate-500">Sedang Diproses</p>
                <p class="text-2xl font-bold mt-1">{{ $pesananProses }} Cucian</p>
            </div>
            <div class="bg-white p-5 rounded-lg shadow-sm border-l-4 border-emerald-600">
                <p class="text-sm text-slate-500">Selesai / Diambil</p>
                <p class="text-2xl font-bold mt-1">{{ $pesananSelesai }} Cucian</p>
            </div>
            <div class="bg-white p-5 rounded-lg shadow-sm border-l-4 border-green-600">
                <p class="text-sm text-slate-500">Total Pendapatan (Lunas)</p>
                <p class="text-2xl font-bold mt-1 text-green-700">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white p-5 rounded-lg shadow-sm border-l-4 border-rose-500">
                <p class="text-sm text-slate-500">Tagihan Belum Lunas</p>
                <p class="text-2xl font-bold mt-1 text-rose-600">Rp {{ number_format($tagihanBelumLunas, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white p-5 rounded-lg shadow-sm border-l-4 border-indigo-500">
                <p class="text-sm text-slate-500">Total Pelanggan Terdaftar</p>
                <p class="text-2xl font-bold mt-1">{{ $totalPelanggan }} Orang</p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold">5 Transaksi Terbaru</h2>
                <a href="{{ route('laporan.mingguan') }}" class="text-sm text-blue-600 hover:underline">Lihat Laporan Lengkap &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b text-slate-600">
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
                        @forelse ($pesananTerbaru as $order)
                            <tr class="border-b hover:bg-slate-50">
                                <td class="py-3 px-4 font-medium">{{ $order->invoice_number }}</td>
                                <td class="py-3 px-4">{{ \Carbon\Carbon::parse($order->order_date)->format('d/m/Y') }}</td>
                                <td class="py-3 px-4">{{ $order->customer->name ?? '-' }}</td>
                                <td class="py-3 px-4">{{ $order->service->name ?? '-' }}</td>
                                <td class="py-3 px-4">{{ $order->weight_kg }} kg</td>
                                <td class="py-3 px-4">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                <td class="py-3 px-4">{{ $labelStatus[$order->laundry_status] ?? $order->laundry_status }}</td>
                                <td class="py-3 px-4">
                                    @if ($order->payment_status === 'paid')
                                        <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-700 font-medium">Lunas</span>
                                    @else
                                        <span class="px-2 py-1 text-xs rounded bg-rose-100 text-rose-700 font-medium">Belum Lunas</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-4 text-center text-slate-500">Belum ada data transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>