@extends('customers._layout')
@section('title', 'Edit Pelanggan')

@section('content')
<h1 class="h4 mb-3">Edit Pelanggan</h1>
<form action="{{ route('customers.update', $customer) }}" method="POST">
    @csrf
    @method('PUT')
    @include('customers._form')
</form>
@endsection