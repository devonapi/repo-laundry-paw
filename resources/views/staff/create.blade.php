@extends('customers._layout')
@section('title', 'Tambah Pengguna')

@section('content')
<h1 class="h4 mb-3">Tambah Pengguna</h1>
<form action="{{ route('staff.store') }}" method="POST">
    @csrf
    @include('staff._form')
</form>
@endsection