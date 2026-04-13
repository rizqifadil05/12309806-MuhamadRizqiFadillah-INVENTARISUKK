@extends('layouts.admin')

@section('content')

<h2 class="text-2xl font-bold mb-6">Edit Data Barang</h2>

<div class="bg-white p-6 rounded-xl shadow w-full">

    <form action="/admin/items/{{ $item->id }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Nama Barang -->
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Nama Barang</label>
            <input type="text" name="item_name"
                value="{{ $item->item_name }}"
                class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <!-- Kategori -->
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Kategori</label>
            <select name="category_id"
                class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">

                @foreach($categories as $c)
                    <option value="{{ $c->id }}"
                        {{ $item->category_id == $c->id ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <!-- Grid biar rapi -->
        <div class="grid grid-cols-3 gap-4">

            <!-- Stok -->
            <div>
                <label class="block mb-1 font-semibold">Total Stok</label>
                <input type="number" name="total_stock"
                    value="{{ $item->total_stock }}"
                    class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Rusak -->
            <div>
                <label class="block mb-1 font-semibold">Barang Rusak</label>
                <input type="number" name="total_repaired"
                    value="{{ $item->total_repaired }}"
                    class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- Dipinjam -->
            <div>
                <label class="block mb-1 font-semibold">Barang Dipinjam</label>
                <input type="number" name="total_borrowed"
                    value="{{ $item->total_borrowed }}"
                    class="w-full border px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

        </div>

        <!-- Button -->
        <div class="flex justify-between mt-6">
            <a href="/admin/items"
                class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">
                Kembali
            </a>

            <button
                class="bg-yellow-500 text-white px-6 py-2 rounded hover:bg-yellow-600">
                Update
            </button>
        </div>

    </form>

</div>

@endsection