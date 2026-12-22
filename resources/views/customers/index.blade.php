@extends('customers._layout')
@section('title', 'Data Pelanggan')

@section('content')
<style>
    .rl-surface { background-color: #f1f5f9; border-radius: 12px; padding: 1.5rem; color: #0f172a; }
    .rl-card { background: #ffffff; border: 1px solid #e2e8f0 !important; border-radius: 12px !important; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05) !important; overflow: hidden; }
    .rl-btn-primary { background-color: #2563eb !important; border-color: #2563eb !important; color: #ffffff !important; border-radius: 8px !important; }
    .rl-btn-primary:hover { background-color: #1d4ed8 !important; border-color: #1d4ed8 !important; }
    .rl-table thead th { background-color: #f8fafc !important; color: #475569 !important; font-size: 0.8125rem; border-color: #e2e8f0 !important; }
    .rl-table td { border-color: #f1f5f9 !important; }
</style>

<div class="rl-surface">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h4 mb-0 fw-bold text-dark">Data Pelanggan</h1>
            <small class="text-secondary">Daftar pelanggan terdaftar untuk kebutuhan transaksi laundry</small>
        </div>
        <a href="{{ route('customers.create') }}" class="btn rl-btn-primary px-3">+ Tambah Pelanggan</a>
    </div>

    <div class="rl-card mb-3">
        <div class="table-responsive">
            <table class="table rl-table table-hover bg-white align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px">No</th>
                        <th>Nama</th>
                        <th>Nomor HP</th>
                        <th style="width: 180px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $customer)
                        <tr>
                            <td class="text-secondary">{{ $customers->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold text-dark">{{ $customer->name }}</td>
                            <td>{{ $customer->phone }}</td>
                            <td>
                                <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-outline-secondary rounded-2">Edit</a>
                                <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus pelanggan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger rounded-2">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-secondary py-4">Belum ada data pelanggan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $customers->links('pagination::bootstrap-5') }}
</div>
@endsection