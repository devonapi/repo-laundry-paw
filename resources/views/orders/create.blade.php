<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pesanan - Reap Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    @include('partials.navbar')

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h2 class="h4 mb-0">Input Pesanan Baru</h2>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('orders.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="order_date" class="form-label">Tanggal Pesanan</label>
                                <input type="date" id="order_date" name="order_date" class="form-control" value="{{ old('order_date', date('Y-m-d')) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="customer_id" class="form-label">Pelanggan</label>
                                <select id="customer_id" name="customer_id" class="form-select" required>
                                    <option value="">-- Pilih Pelanggan --</option>
                                    @foreach ($customers as $customer)
                                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                            {{ $customer->name }} ({{ $customer->phone }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="service_id" class="form-label">Paket Layanan</label>
                                <select id="service_id" name="service_id" class="form-select" required>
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

                            <div class="mb-3">
                                <label for="weight_kg" class="form-label">Berat Cucian (kg)</label>
                                <input type="number" step="0.1" min="0.1" id="weight_kg" name="weight_kg" class="form-control" value="{{ old('weight_kg') }}" required>
                            </div>

                            <div class="mb-4">
                                <label for="payment_status" class="form-label">Status Pembayaran Awal</label>
                                <select id="payment_status" name="payment_status" class="form-select" required>
                                    <option value="belum_lunas" {{ old('payment_status') == 'belum_lunas' ? 'selected' : '' }}>belum_lunas</option>
                                    <option value="lunas" {{ old('payment_status') == 'lunas' ? 'selected' : '' }}>lunas</option>
                                </select>
                            </div>

                            <div class="alert alert-secondary d-flex justify-content-between align-items-center mb-4">
                                <strong>Estimasi Total Biaya:</strong>
                                <span id="total-preview" class="fs-5 fw-bold">Rp 0</span>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Simpan Pesanan</button>
                                <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">Kembali ke Daftar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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