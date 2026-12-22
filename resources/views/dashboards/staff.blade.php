@extends('customers._layout')
@section('title', 'Dashboard Staff - Reap Laundry')
@section('content')
<style>
    .rl-surface { background-color: #f1f5f9; border-radius: 12px; padding: 1.5rem; color: #0f172a; }
    .rl-card { background: #ffffff; border: 1px solid #e2e8f0 !important; border-radius: 12px !important; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05) !important; }
    .rl-btn-primary { background-color: #2563eb !important; border-color: #2563eb !important; color: #ffffff !important; border-radius: 8px !important; }
    .rl-btn-primary:hover { background-color: #1d4ed8 !important; border-color: #1d4ed8 !important; }
    .rl-btn-outline { background-color: #ffffff !important; border-color: #cbd5e1 !important; color: #334155 !important; border-radius: 8px !important; }
    .rl-btn-outline:hover { background-color: #f8fafc !important; }
    .rl-table thead th { background-color: #f8fafc !important; color: #475569 !important; font-size: 0.8125rem; border-bottom-color: #e2e8f0 !important; }
    .rl-badge-status { background-color: #334155 !important; color: #ffffff !important; }
    .rl-badge-paid { background-color: #059669 !important; color: #ffffff !important; }
    .rl-badge-unpaid { background-color: #f59e0b !important; color: #ffffff !important; }
</style>

<div class="rl-surface">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h3 class="mb-0 fw-bold text-dark">Dashboard Staff</h3>
            <small class="text-secondary">Ringkasan operasional cucian dan pembayaran</small>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('orders.create') }}" class="btn rl-btn-primary btn-sm px-3">+ Input Pesanan</a>
            <a href="{{ route('orders.index') }}" class="btn rl-btn-outline btn-sm px-3">Kelola Pesanan</a>
            <a href="{{ route('customers.index') }}" class="btn rl-btn-outline btn-sm px-3">Data Pelanggan</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card rl-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-secondary small fw-medium">Sedang Diproses</div>
                    <div class="fs-3 fw-bold text-dark mt-1">{{ $activeOrdersCount }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card rl-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-secondary small fw-medium">Selesai / Diambil</div>
                    <div class="fs-3 fw-bold text-dark mt-1">{{ $completedOrdersCount }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card rl-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-secondary small fw-medium">Belum Lunas</div>
                    <div class="fs-3 fw-bold text-dark mt-1">{{ $unpaidOrdersCount }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card rl-card border-0 shadow-sm overflow-hidden">
        <div class="card-header bg-white fw-semibold text-dark border-bottom py-3">5 Pesanan Terbaru</div>
        <div class="table-responsive">
            <table class="table rl-table table-hover align-middle mb-0">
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
                            <td class="fw-semibold text-dark">{{ $order->invoice_number }}</td>
                            <td>{{ $order->customer->name ?? '-' }}</td>
                            <td>{{ $order->service->name ?? '-' }}</td>
                            <td>{{ $order->weight_kg }} kg</td>
                            <td class="fw-semibold text-dark">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td><span class="badge rl-badge-status">{{ $order->laundry_status_label }}</span></td>
                            <td>
                                <span class="badge {{ $order->payment_status === 'paid' ? 'rl-badge-paid' : 'rl-badge-unpaid' }}">
                                    {{ $order->payment_status_label }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">Belum ada pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection