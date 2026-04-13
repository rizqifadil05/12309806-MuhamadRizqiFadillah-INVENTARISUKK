@extends('layouts.admin')

@section('content')

<h2 class="text-2xl font-bold mb-4">Tambah Admin</h2>

@if ($errors->any())
<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="/admin/users/admin" method="POST" class="bg-white p-6 rounded shadow max-w-2xl">
    @csrf

    <div class="mb-4">
        <label for="name" class="block text-sm font-semibold mb-2">Nama <span class="text-red-500">*</span></label>
        <input type="text" name="name" id="name" class="w-full border rounded px-3 py-2 @error('name') border-red-500 @enderror" 
               value="{{ old('name') }}" required>
        @error('name')
        <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>

    <div class="mb-4">
        <label for="email" class="block text-sm font-semibold mb-2">Email <span class="text-red-500">*</span></label>
        <input type="email" name="email" id="email" class="w-full border rounded px-3 py-2 @error('email') border-red-500 @enderror" 
               value="{{ old('email') }}" required>
        @error('email')
        <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>

    <div class="mb-6">
        <label for="password" class="block text-sm font-semibold mb-2">Password <span class="text-red-500">*</span></label>
        <input type="password" name="password" id="password" class="w-full border rounded px-3 py-2 @error('password') border-red-500 @enderror" 
               required>
        @error('password')
        <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>

    <div class="flex gap-2">
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
            Simpan
        </button>
        <a href="/admin/users/admin" class="bg-gray-400 text-white px-6 py-2 rounded hover:bg-gray-500">
            Batal
        </a>
    </div>
</form>

@endsection
