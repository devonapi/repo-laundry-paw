@extends('customers._layout')
@section('title', 'Tambah Pelanggan')

@section('content')
<h1 class="h4 mb-3">Tambah Pelanggan</h1>
<form action="{{ route('customers.store') }}" method="POST">
    @csrf
    @include('customers._form')
</form>
@endsection