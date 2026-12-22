<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reap Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
@include('partials.navbar')

<div class="container py-5">
    <div class="p-5 mb-4 bg-white rounded-3 shadow-sm">
        <div class="container-fluid py-2">
            <h1 class="display-6 fw-bold">Reap Laundry</h1>
            <p class="col-md-8 fs-6 text-muted">
                Sistem manajemen pesanan, status cucian & pembayaran, data pelanggan, serta laporan operasional laundry.
            </p>

            @auth
                @if (auth()->user()->role === 'owner')
                    <a href="{{ route('dashboard') }}" class="btn btn-dark">Buka Dashboard Owner</a>
                @elseif (auth()->user()->role === 'staff')
                    <a href="{{ route('staff.dashboard') }}" class="btn btn-dark">Buka Dashboard Staff</a>
                @else
                    <a href="{{ route('customer.dashboard') }}" class="btn btn-dark">Buka Dashboard Saya</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-primary">Login ke Sistem</a>
            @endauth
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Reguler</h5>
                    <p class="card-text text-muted small">Estimasi 48 jam · Cuci lipat & setrika harian.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Express</h5>
                    <p class="card-text text-muted small">Estimasi 24 jam · Prioritas proses lebih cepat.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">Super Express</h5>
                    <p class="card-text text-muted small">Estimasi 6 jam · Untuk kebutuhan mendesak.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>
</html>