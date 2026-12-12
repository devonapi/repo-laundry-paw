<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pesanan - Reap Laundry</title>
</head>
<body>
    <h2>Input Pesanan Baru</h2>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('orders.store') }}" method="POST">
        @csrf

        <div>
            <label for="order_date">Tanggal Pesanan</label><br>
            <input type="date" id="order_date" name="order_date" value="{{ old('order_date', date('Y-m-d')) }}" required>
        </div>
        <br>

        <div>
            <label for="customer_id">Pelanggan</label><br>
            <select id="customer_id" name="customer_id" required>
                <option value="">-- Pilih Pelanggan --</option>
                @foreach ($customers as $customer)
                    <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                        {{ $customer->name }} ({{ $customer->phone }})
                    </option>
                @endforeach
            </select>
        </div>
        <br>

        <div>
            <label for="service_id">Paket Layanan</label><br>
            <select id="service_id" name="service_id" required>
                <option value="" data-price="0">-- Pilih Layanan --</option>
                @foreach ($services as $service)
                    <option
                        value="{{ $service->id }}"
                        data-price="{{ $service->price_per_kg }}"
                        {{ old('service_id') == $service->id ? 'selected' : '' }}
                    >
                        {{ $service->name }} - Rp {{ number_format($service->price_per_kg, 0, ',', '.') }}/kg ({{ $service->duration_hours }} jam)
                    </option>
                @endforeach
            </select>
        </div>
        <br>

        <div>
            <label for="weight_kg">Berat Cucian (kg)</label><br>
            <input type="number" step="0.1" min="0.1" id="weight_kg" name="weight_kg" value="{{ old('weight_kg') }}" required>
        </div>
        <br>

        <div>
            <label for="payment_status">Status Pembayaran Awal</label><br>
            <select id="payment_status" name="payment_status" required>
                <option value="belum_lunas" {{ old('payment_status') == 'belum_lunas' ? 'selected' : '' }}>belum_lunas</option>
                <option value="lunas" {{ old('payment_status') == 'lunas' ? 'selected' : '' }}>lunas</option>
            </select>
        </div>
        <br>

        <div>
            <strong>Estimasi Total Biaya:</strong>
            <span id="total-preview">Rp 0</span>
        </div>
        <br>

        <button type="submit">Simpan Pesanan</button>
        <a href="{{ route('orders.index') }}">Kembali ke Daftar</a>
    </form>

    <script>
        const serviceSelect = document.getElementById('service_id');
        const weightInput = document.getElementById('weight_kg');
        const totalPreview = document.getElementById('total-preview');

        function hitungTotal() {
            const selectedOption = serviceSelect.options[serviceSelect.selectedIndex];
            const pricePerKg = parseFloat(selectedOption?.getAttribute('data-price') || 0);
            const weight = parseFloat(weightInput.value || 0);
            const total = (!isNaN(pricePerKg) && !isNaN(weight) && weight > 0)
                ? pricePerKg * weight
                : 0;

            totalPreview.textContent = 'Rp ' + Math.round(total).toLocaleString('id-ID');
        }

        serviceSelect.addEventListener('change', hitungTotal);
        weightInput.addEventListener('input', hitungTotal);
        hitungTotal();
    </script>
</body>
</html>