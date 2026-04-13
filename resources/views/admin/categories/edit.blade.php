@extends('layouts.admin')

@section('content')

<h2 class="text-2xl font-bold mb-4">Edit Kategori</h2>

@if ($errors->any())
<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="/admin/categories/{{ $category->id }}" method="POST" class="bg-white p-6 rounded shadow">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label>Nama Kategori <span class="text-red-500">*</span></label>
        <input type="text" name="name" value="{{ old('name', $category->name) }}" class="w-full border p-2 rounded @error('name') border-red-500 @enderror" required>
        @error('name')
        <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>

    <div class="mb-4">
        <label>Divisi <span class="text-red-500">*</span></label>
        <select name="division" class="w-full border p-2 rounded @error('division') border-red-500 @enderror" required>
            <option value="">-- Pilih Divisi --</option>
            <option value="TEFA" @selected(old('division', $category->division) == 'TEFA')>TEFA (Teknologi, Elektronik, Furniture, Alat)</option>
            <option value="SARPRAS" @selected(old('division', $category->division) == 'SARPRAS')>SARPRAS (Sarana dan Prasarana)</option>
        </select>
        @error('division')
        <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>

    <button class="bg-yellow-500 text-white px-4 py-2 rounded">
        Update
    </button>
</form>

@endsection