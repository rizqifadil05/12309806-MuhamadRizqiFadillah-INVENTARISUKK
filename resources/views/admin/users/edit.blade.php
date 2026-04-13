@extends('layouts.admin')

@section('content')

<h2 class="text-xl font-bold mb-4">Edit User</h2>

<div class="bg-white p-6 rounded shadow w-full">

<form method="POST" action="/admin/user/{{ $user->id }}">
@csrf
@method('PUT')

<input name="name" value="{{ $user->name }}" class="border p-2 w-full mb-3">
<input name="email" value="{{ $user->email }}" class="border p-2 w-full mb-3">

<button class="bg-yellow-500 text-white px-4 py-2 rounded">Update</button>
</form>

<hr class="my-4">

<form method="POST" action="/admin/user/{{ $user->id }}/password">
@csrf
@method('PUT')

<input type="password" name="password" placeholder="Password baru" class="border p-2 w-full mb-3">

<button class="bg-blue-600 text-white px-4 py-2 rounded">Ubah Password</button>
</form>

</div>

@endsection