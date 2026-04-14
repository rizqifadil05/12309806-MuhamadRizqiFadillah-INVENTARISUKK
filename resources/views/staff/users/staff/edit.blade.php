@extends('layouts.staff')

@section('content')

<h2 class="text-2xl font-bold mb-4">Edit Staff</h2>

@if ($errors->any())
<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="bg-white p-6 rounded shadow max-w-2xl">
    <form action="/staff/users/staff/{{ $user->id }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="name" class="block text-sm font-semibold mb-2">Nama <span class="text-red-500">*</span></label>
            <input type="text" name="name" id="name" class="w-full border rounded px-3 py-2 @error('name') border-red-500 @enderror" 
                   value="{{ old('name', $user->name) }}" required>
            @error('name')
            <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="email" class="block text-sm font-semibold mb-2">Email <span class="text-red-500">*</span></label>
            <input type="email" name="email" id="email" class="w-full border rounded px-3 py-2 @error('email') border-red-500 @enderror" 
                   value="{{ old('email', $user->email) }}" required>
            @error('email')
            <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <hr class="my-6">

        <div class="mb-4">
            <label for="password" class="block text-sm font-semibold mb-2">Password Baru <span class="text-gray-500 text-xs">(opsional)</span></label>
            <input type="password" name="password" id="password" class="w-full border rounded px-3 py-2 @error('password') border-red-500 @enderror">
            @error('password')
            <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
            <small class="text-gray-500">Kosongkan jika tidak ingin mengubah password. Minimal 6 karakter jika diisi.</small>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                Simpan
            </button>
            <a href="/staff/users/staff" class="bg-gray-400 text-white px-6 py-2 rounded hover:bg-gray-500">
                Batal
            </a>
        </div>
    </form>
</div>

@endsection
