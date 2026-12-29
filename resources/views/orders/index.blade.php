<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan - Reap Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen antialiased">
    <nav class="bg-slate-900 text-white px-6 py-3.5 shadow">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-6 text-sm">
                <a href="{{ route('staff.dashboard') }}" class="text-lg font-bold tracking-tight text-white">Reap Laundry</a>
                <a href="{{ route('staff.dashboard') }}" class="text-slate-300 hover:text-white">Dashboard</a>
                <a href="{{ route('orders.index') }}" class="text-white font-semibold underline underline-offset-4">Pesanan</a>
                @if (\Illuminate\Support\Facades\Route::has('customers.index'))
                    <a href="{{ route('customers.index') }}" class="text-slate-300 hover:text-white">Pelanggan</a>
                @endif
            </div>

            <div class="flex items-center gap-3 text-sm">
                @auth
                    <span class="text-slate-300">
                        Login sebagai: <strong class="text-white">{{ auth()->user()->name }}</strong>
                        <span class="ml-1 px-2 py-0.5 text-xs rounded bg-slate-700 uppercase">{{ auth()->user()->role }}</span>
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

    <main class="max-w-7xl mx-auto px-6 py-8">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Daftar Pesanan Laundry</h1>
                <p class="text-sm text-slate-500">Kelola status cucian, pembayaran, dan input transaksi baru.</p>
            </div>
            <a href="{{ route('orders.create') }}" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 transition">
                + Tambah Pesanan Baru
            </a>
        </div>

        @if (session('success'))
            <div class="mb-4 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 px-4 py-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-sm font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left border-collapse">
                    <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-4 font-semibold">No. Nota</th>
                            <th class="py-3 px-4 font-semibold">Tanggal</th>
                            <th class="py-3 px-4 font-semibold">Pelanggan</th>
                            <th class="py-3 px-4 font-semibold">Layanan</th>
                            <th class="py-3 px-4 font-semibold">Berat (kg)</th>
                            <th class="py-3 px-4 font-semibold">Total Biaya</th>
                            <th class="py-3 px-4 font-semibold">Status Cucian &amp; Bayar</th>
                            <th class="py-3 px-4 font-semibold">Staff Melayani</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($orders as $order)
                            @php
                                $badge = $order->serviceBadgeClasses();
                                $currentRank = \App\Models\Order::LAUNDRY_STATUS_ORDER[$order->laundry_status] ?? 0;
                                $isPaidLocked = $order->payment_status === 'paid';
                            @endphp
                            <tr class="hover:bg-slate-50/80">
                                <td class="py-3 px-4 font-medium text-slate-900 whitespace-nowrap">{{ $order->invoice_number }}</td>
                                <td class="py-3 px-4 text-slate-600 whitespace-nowrap">
                                    {{ $order->order_date ? \Illuminate\Support\Carbon::parse($order->order_date)->format('d/m/Y') : '-' }}
                                </td>
                                <td class="py-3 px-4 text-slate-800">{{ $order->customer->name ?? '-' }}</td>
                                <td class="py-3 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold {{ $badge['tailwind'] }}">
                                        {{ $order->service->name ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-slate-700 whitespace-nowrap">{{ $order->weight_kg }}</td>
                                <td class="py-3 px-4 font-medium text-slate-900 whitespace-nowrap">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </td>
                                <td class="py-3 px-4">
                                    <form action="{{ route('orders.update-status', $order->id) }}" method="POST" class="flex flex-wrap items-center gap-2">
                                        @csrf
                                        @method('PATCH')

                                        <select name="laundry_status" class="rounded-md border border-slate-300 px-2.5 py-1.5 text-xs bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                            @foreach (\App\Models\Order::LAUNDRY_STATUSES as $value => $label)
                                                @php $optRank = \App\Models\Order::LAUNDRY_STATUS_ORDER[$value] ?? 0; @endphp
                                                <option
                                                    value="{{ $value }}"
                                                    @selected($order->laundry_status === $value)
                                                    @disabled($optRank < $currentRank)
                                                >
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <select
                                            name="payment_status"
                                            @disabled($isPaidLocked)
                                            class="rounded-md border border-slate-300 px-2.5 py-1.5 text-xs bg-white text-slate-800 disabled:bg-slate-100 disabled:text-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        >
                                            @foreach (\App\Models\Order::PAYMENT_STATUSES as $value => $label)
                                                <option value="{{ $value }}" @selected($order->payment_status === $value)>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @if ($isPaidLocked)
                                            <input type="hidden" name="payment_status" value="paid">
                                        @endif

                                        <button type="submit" class="px-3 py-1.5 rounded-md bg-slate-900 text-white text-xs font-medium hover:bg-slate-700 transition">
                                            Update
                                        </button>
                                    </form>
                                </td>
                                <td class="py-3 px-4 text-xs text-slate-600 whitespace-nowrap">
                                    {{ $order->staff->name ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-8 px-4 text-center text-slate-500">Belum ada data pesanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>