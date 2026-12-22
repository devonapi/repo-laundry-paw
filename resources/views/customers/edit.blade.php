@extends('customers._layout')
@section('title', 'Edit Pelanggan')

@section('content')
<style>
    .rl-surface { background-color: #f1f5f9; border-radius: 12px; padding: 1.5rem; color: #0f172a; }
    .rl-card { background: #ffffff; border: 1px solid #e2e8f0 !important; border-radius: 12px !important; box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05) !important; }
    .rl-btn-primary { background-color: #2563eb !important; border-color: #2563eb !important; color: #ffffff !important; border-radius: 8px !important; }
    .rl-btn-primary:hover { background-color: #1d4ed8 !important; border-color: #1d4ed8 !important; }
</style>

<div class="rl-surface">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h4 mb-0 fw-bold text-dark">Edit Pelanggan</h1>
            <small class="text-secondary">Perbarui profil dan kredensial login pelanggan</small>
        </div>
        <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary rounded-2">Kembali</a>
    </div>

    <div class="rl-card p-4" style="max-width: 640px;">
        <form action="{{ route('customers.update', $customer) }}" method="POST">
            @csrf
            @method('PUT')
            @include('customers._form')
        </form>
    </div>
</div>
@endsection