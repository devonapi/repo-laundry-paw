@extends('customers._layout')
@section('title', 'Dashboard Staff - Reap Laundry')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h3 class="mb-0">Dashboard Staff</h3>
        <small class="text-muted">Ringkasan operasional cucian dan pembayaran</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">+ Input Pesanan</a>
        <a href="{{ route('orders.index') }}" class="btn btn-outline-dark btn-sm">Kelola Pesanan</a>
        <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary btn-sm">Data Pelanggan</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Sedang Diproses</div>
                <div class="fs-3 fw-bold">{{ $activeOrdersCount }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Selesai / Diambil</div>
                <div class="fs-3 fw-bold">{{ $completedOrdersCount }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted small">Belum Lunas</div>
                <div class="fs-3 fw-bold">{{ $unpaidOrdersCount }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-semibold">5 Pesanan Terbaru</div>
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>No. Nota</th>
                    <th>Pelanggan</th>
                    <th>Layanan</th>
                    <th>Berat</th>
                    <th>Total</th>
                    <th>Status Cucian</th>
                    <th>Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentOrders as $order)
                    <tr>
                        <td>{{ $order->invoice_number }}</td>
                        <td>{{ $order->customer->name ?? '-' }}</td>
                        <td>{{ $order->service->name ?? '-' }}</td>
                        <td>{{ $order->weight_kg }} kg</td>
                        <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td><span class="badge bg-secondary">{{ $order->laundry_status_label }}</span></td>
                        <td><span class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">{{ $order->payment_status_label }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-3">Belum ada pesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection