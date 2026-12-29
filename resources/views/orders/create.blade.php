<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Pesanan Baru - Reap Laundry</title>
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

    <main class="max-w-4xl mx-auto px-6 py-8">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Input Pesanan Baru</h1>
                <p class="text-sm text-slate-500">Catat transaksi cucian pelanggan dan hitung estimasi biaya otomatis.</p>
            </div>
            <a href="{{ route('orders.index') }}" class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 transition">
                Kembali ke Daftar
            </a>
        </div>

        @if ($errors->any())
            <div class="mb-5 px-4 py-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 bg-slate-50/70">
                <h2 class="text-sm font-semibold text-slate-800">Form Transaksi Laundry</h2>
            </div>

            <form action="{{ route('orders.store') }}" method="POST" class="p-6 space-y-5">
                @csrf

                <div>
                    <label for="order_date" class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Pesanan</label>
                    <input
                        type="date"
                        id="order_date"
                        name="order_date"
                        value="{{ old('order_date', now()->toDateString()) }}"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

                <div>
                    <label for="customer_id" class="block text-sm font-medium text-slate-700 mb-1.5">Pelanggan</label>
                    <select
                        id="customer_id"
                        name="customer_id"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>
                                {{ $customer->name }} ({{ $customer->phone ?: '-' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="staff_name" class="block text-sm font-medium text-slate-700 mb-1.5">Staff yang Melayani</label>
                    <input
                        type="text"
                        id="staff_name"
                        name="staff_name"
                        list="staff-suggestions"
                        autocomplete="off"
                        autocorrect="off"
                        spellcheck="false"
                        value="{{ old('staff_name', auth()->user()?->role === 'staff' ? auth()->user()->name : '') }}"
                        placeholder="Ketik nama staff yang melayani..."
                        required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                    <datalist id="staff-suggestions">
                        @foreach ($staffs as $staff)
                            <option value="{{ $staff->name }}"></option>
                        @endforeach
                    </datalist>
                </div>

                <div>
                    <label for="service_id" class="block text-sm font-medium text-slate-700 mb-1.5">Paket Layanan</label>
                    <select
                        id="service_id"
                        name="service_id"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                        <option value="">-- Pilih Layanan --</option>
                        @foreach ($services as $service)
                            @php($pricePerKg = $service->price_per_kg ?? $service->price ?? 0)
                            <option
                                value="{{ $service->id }}"
                                data-price="{{ $pricePerKg }}"
                                @selected(old('service_id') == $service->id)
                            >
                                {{ $service->name }} - Rp {{ number_format($pricePerKg, 0, ',', '.') }}/kg
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="weight_kg" class="block text-sm font-medium text-slate-700 mb-1.5">Berat Cucian (kg)</label>
                    <input
                        type="number"
                        step="0.01"
                        min="0.1"
                        id="weight_kg"
                        name="weight_kg"
                        value="{{ old('weight_kg', '1.5') }}"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                </div>

                <div>
                    <label for="payment_status" class="block text-sm font-medium text-slate-700 mb-1.5">Status Pembayaran Awal</label>
                    <select
                        id="payment_status"
                        name="payment_status"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    >
                        @foreach (\App\Models\Order::PAYMENT_STATUSES as $value => $label)
                            <option value="{{ $value }}" @selected(old('payment_status', 'unpaid') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="rounded-xl bg-slate-100 border border-slate-200 px-5 py-4 flex items-center justify-between gap-4">
                    <span class="text-sm font-semibold text-slate-700">Estimasi Total Biaya:</span>
                    <span id="estimasi-biaya" class="text-xl font-bold text-slate-900">Rp 0</span>
                </div>

                <div class="pt-2 flex flex-wrap items-center gap-3">
                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 transition">
                        Simpan Pesanan
                    </button>
                    <a href="{{ route('orders.index') }}" class="px-5 py-2.5 rounded-lg bg-white border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 transition">
                        Kembali ke Daftar
                    </a>
                </div>
            </form>
        </div>
    </main>

    <script>
        (function () {
            const serviceSelect = document.getElementById('service_id');
            const weightInput = document.getElementById('weight_kg');
            const estimateEl = document.getElementById('estimasi-biaya');

            function updateEstimate() {
                const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
                const price = parseFloat(selectedOption?.dataset?.price || 0);
                const weight = parseFloat(String(weightInput.value || 0).replace(',', '.'));
                const total = Math.max(0, price * (isNaN(weight) ? 0 : weight));
                estimateEl.textContent = 'Rp ' + Math.round(total).toLocaleString('id-ID');
            }

            serviceSelect.addEventListener('change', updateEstimate);
            weightInput.addEventListener('input', updateEstimate);
            updateEstimate();
        })();
    </script>
</body>
</html>