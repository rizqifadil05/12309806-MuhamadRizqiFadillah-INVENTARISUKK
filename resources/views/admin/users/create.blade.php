@extends('layouts.admin')

@section('content')

<h2 class="text-xl font-bold mb-4">Tambah {{ ucfirst($role) }}</h2>

<form method="POST" action="/admin/users/{{ $role }}" class="bg-white p-6 rounded shadow w-full">
@csrf

<input name="name" placeholder="Nama" class="border p-2 w-full mb-3">
<input name="email" placeholder="Email" class="border p-2 w-full mb-3">
<input type="password" name="password" placeholder="Password" class="border p-2 w-full mb-3">

<button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>

</form>

@endsection