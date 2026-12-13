@extends('customers._layout')
@section('title', 'Edit Pengguna')

@section('content')
<h1 class="h4 mb-3">Edit Pengguna</h1>
<form action="{{ route('staff.update', $user) }}" method="POST">
    @csrf
    @method('PUT')
    @include('staff._form')
</form>
@endsection