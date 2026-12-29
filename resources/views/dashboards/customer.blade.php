<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Customer - Reap Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen antialiased">
    <nav class="bg-slate-900 text-white px-6 py-3.5 shadow">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-6 text-sm">
                <a href="{{ route('customer.dashboard') }}" class="text-lg font-bold tracking-tight text-white">Reap Laundry</a>
                <a href="{{ route('customer.dashboard') }}" class="text-white font-semibold underline underline-offset-4">Dashboard & Laporan</a>
            </div>
            <div class="flex items-center gap-3 text-sm">
                @auth
                    <span class="text-slate-300">
                        Login sebagai: <strong class="text-white">{{ auth()->user()->name }}</strong>
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="inline m-0">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded border border-slate-500 text-white hover:bg-slate-800 transition">
                            Logout
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Riwayat & Laporan Pesanan</h1>
                <p class="text-sm text-slate-500">Pantau status cucian, staf pelayan, serta cetak struk untuk pesanan lunas.</p>
            </div>

            <form method="GET" action="{{ route('customer.dashboard') }}" class="flex flex-wrap items-center gap-2 bg-white p-3 rounded-xl shadow-sm border border-slate-200">
                <input type="date" name="start_date" value="{{ $startDate }}" class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm text-slate-800">
                <span class="text-slate-400 text-sm">s/d</span>
                <input type="date" name="end_date" value="{{ $endDate }}" class="rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm text-slate-800">
                <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-sm font-medium hover:bg-slate-800 transition">Filter</button>
                <a href="{{ route('customer.dashboard') }}" class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-slate-700 text-sm font-medium hover:bg-slate-50 transition">Reset</a>
            </form>
        </div>

        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Invoice</th>
                        <th class="px-4 py-3 font-semibold">Tanggal</th>
                        <th class="px-4 py-3 font-semibold">Layanan</th>
                        <th class="px-4 py-3 font-semibold">Staff Pelayan</th>
                        <th class="px-4 py-3 font-semibold">Berat</th>
                        <th class="px-4 py-3 font-semibold">Total</th>
                        <th class="px-4 py-3 font-semibold">Status Cucian</th>
                        <th class="px-4 py-3 font-semibold">Pembayaran</th>
                        <th class="px-4 py-3 font-semibold text-right">Struk</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($orders as $order)
                        @php
                            $serviceName = strtolower($order->service?->name ?? '');
                            $badgeClass = str_contains($serviceName, 'super')
                                ? 'bg-rose-100 text-rose-800'
                                : (str_contains($serviceName, 'express')
                                    ? 'bg-amber-100 text-amber-800'
                                    : 'bg-sky-100 text-sky-800');
                        @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $order->invoice_number }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ optional($order->order_date)->format('d/m/Y') ?? $order->created_at?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $badgeClass }}">
                                    {{ $order->service?->name ?? '-' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-slate-800 font-medium">{{ $order->staff_display_name }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ number_format((float) $order->weight_kg, 2, ',', '.') }} kg</td>
                            <td class="px-4 py-3 font-semibold text-slate-900">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $order->laundry_status_label }}</td>
                            <td class="px-4 py-3">
                                @if ($order->payment_status === 'paid')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Lunas</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-200 text-slate-700">Belum Lunas</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                @if ($order->payment_status === 'paid' && \Illuminate\Support\Facades\Route::has('orders.receipt'))
                                    <a href="{{ route('orders.receipt', $order) }}" class="inline-block px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-medium hover:bg-slate-800">
                                        Cetak Struk
                                    </a>
                                @elseif ($order->payment_status === 'paid')
                                    <span class="text-xs text-amber-600">Route belum aktif</span>
                                @else
                                    <span class="text-xs text-slate-400">Menunggu lunas</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-8 text-center text-slate-500">
                                @if ($startDate || $endDate)
                                    Tidak ada pesanan pada rentang tanggal tersebut.
                                @else
                                    Belum ada pesanan.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>