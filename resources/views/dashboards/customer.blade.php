@extends('customers._layout')
@section('title', 'Dashboard Pelanggan - Reap Laundry')
@section('content')
<div class="mb-4">
    <h3 class="mb-0">Halo, {{ auth()->user()->name }}</h3>
    <small class="text-muted">Riwayat dan status cucian kamu di Reap Laundry</small>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-semibold">Daftar Pesanan Saya</div>
    <div class="table-responsive">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>No. Nota</th>
                    <th>Tanggal</th>
                    <th>Layanan</th>
                    <th>Berat</th>
                    <th>Total Biaya</th>
                    <th>Status Cucian</th>
                    <th>Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td>{{ $order->invoice_number }}</td>
                        <td>{{ $order->order_date ? \Carbon\Carbon::parse($order->order_date)->format('d-m-Y') : '-' }}</td>
                        <td>{{ $order->service->name ?? '-' }}</td>
                        <td>{{ $order->weight_kg }} kg</td>
                        <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td><span class="badge bg-secondary">{{ $order->laundry_status_label }}</span></td>
                        <td><span class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : 'bg-warning text-dark' }}">{{ $order->payment_status_label }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-3">Kamu belum memiliki pesanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection