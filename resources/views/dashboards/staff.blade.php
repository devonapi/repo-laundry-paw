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

    <form method="GET" action="{{ route('staff.dashboard') }}" class="card rl-card border-0 mb-4">
        <div class="card-body py-3">
            <div class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label for="start_date" class="form-label small text-secondary mb-1">Tanggal Mulai</label>
                    <input type="date" id="start_date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-4">
                    <label for="end_date" class="form-label small text-secondary mb-1">Tanggal Akhir</label>
                    <input type="date" id="end_date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn rl-btn-primary btn-sm px-3">Filter</button>
                    <a href="{{ route('staff.dashboard') }}" class="btn rl-btn-outline btn-sm px-3">Reset</a>
                </div>
            </div>
        </div>
    </form>

    @if (($overdueOrders ?? collect())->count() > 0)
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <div class="fw-semibold mb-1">
                Reminder Pesanan Terlewat ({{ $overdueOrders->count() }} pesanan melewati estimasi waktu)
            </div>
            <ul class="mb-0 small">
                @foreach ($overdueOrders as $overdue)
                    <li>
                        <strong>{{ $overdue->invoice_number }}</strong> — {{ $overdue->customer->name ?? '-' }}
                        ({{ $overdue->service->name ?? '-' }}, status: {{ $overdue->laundry_status_label }}, batas: {{ optional($overdue->dueAt())->format('d/m/Y H:i') }})
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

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

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card rl-card border-0 shadow-sm overflow-hidden h-100">
                <div class="card-header bg-white fw-semibold text-dark border-bottom py-3">5 Pesanan Terbaru</div>
                <div class="table-responsive">
                    <table class="table rl-table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>No. Nota</th>
                                <th>Pelanggan</th>
                                <th>Layanan</th>
                                <th>Staff</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentOrders as $order)
                                @php $badge = $order->serviceBadgeClasses(); @endphp
                                <tr>
                                    <td class="fw-semibold text-dark">{{ $order->invoice_number }}</td>
                                    <td>{{ $order->customer->name ?? '-' }}</td>
                                    <td><span class="badge {{ $badge['bootstrap'] }}">{{ $order->service->name ?? '-' }}</span></td>
                                    <td>{{ $order->staff_display_name }}</td>
                                    <td class="fw-semibold text-dark">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                    <td><span class="badge rl-badge-status">{{ $order->laundry_status_label }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-secondary py-4">Belum ada pesanan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card rl-card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-semibold text-dark border-bottom py-3">Layanan Paling Banyak Dipakai</div>
                <div class="card-body">
                    @if (($popularServices ?? collect())->isEmpty())
                        <p class="text-secondary small mb-0">Belum ada data layanan pada rentang ini.</p>
                    @else
                        <canvas id="staffPopularServicesChart" height="220"></canvas>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@if (! ($popularServices ?? collect())->isEmpty())
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        (function () {
            const ctx = document.getElementById('staffPopularServicesChart');
            if (!ctx) return;
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($popularServices->pluck('service_name')),
                    datasets: [{
                        label: 'Jumlah Pesanan',
                        data: @json($popularServices->pluck('total_orders')),
                        backgroundColor: ['#2563eb', '#f59e0b', '#ef4444', '#10b981'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                }
            });
        })();
    </script>
@endif
@endsection