@extends('customers._layout')
@section('title', 'Data Pengguna / Staf')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Data Pengguna / Staf</h1>
    <a href="{{ route('staff.create') }}" class="btn btn-primary">+ Tambah Pengguna</a>
</div>

<div class="table-responsive">
    <table class="table table-bordered bg-white align-middle">
        <thead class="table-light">
            <tr>
                <th style="width: 60px">No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Nomor HP</th>
                <th>Peran</th>
                <th style="width: 180px">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $users->firstItem() + $loop->index }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone }}</td>
                    <td>{{ $roles[$user->role] ?? $user->role }}</td>
                    <td>
                        <a href="{{ route('staff.edit', $user) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('staff.destroy', $user) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus pengguna ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Belum ada data pengguna.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $users->links('pagination::bootstrap-5') }}
@endsection