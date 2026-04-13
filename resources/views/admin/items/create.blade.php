@extends('layouts.admin')

@section('content')

<h2 class="text-2xl font-bold mb-6">Tambah Data Barang</h2>

<div class="bg-white p-6 rounded-xl shadow w-full">

    <form action="/admin/items" method="POST">
        @csrf

        <!-- Nama Barang -->
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Nama Barang</label>
            <input type="text" name="item_name"
                class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Masukkan nama barang">
        </div>

        <!-- Kategori -->
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Kategori</label>
            <select name="category_id"
                class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Stok -->
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Total Stok</label>
            <input type="number" name="total_stock"
                class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Masukkan jumlah stok">
        </div>

        <!-- Rusak -->
        <div class="mb-6">
            <label class="block mb-1 font-semibold">Barang Rusak</label>
            <input type="number" name="total_repaired"
                class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Jumlah barang rusak">
        </div>

        <!-- Button -->
        <div class="flex justify-between">
            <a href="/admin/items"
                class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">
                Kembali
            </a>

            <button
                class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                Simpan
            </button>
        </div>

    </form>

</div>

@endsection