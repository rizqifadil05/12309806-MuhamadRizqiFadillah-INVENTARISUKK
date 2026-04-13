@extends('layouts.admin')

@section('content')

<h2 class="text-2xl font-bold mb-4">Data Barang</h2>

<a href="/admin/items/create" class="bg-blue-600 text-white px-4 py-2 rounded">+ Tambah</a>
<a href="/admin/items/export" class="bg-green-600 text-white px-4 py-2 rounded ml-2">Export</a>

<table class="w-full mt-4 bg-white shadow rounded">
    <tr class="bg-gray-200">
        <th class="p-2">Nama</th>
        <th class="p-2">Kategori</th>
        <th class="p-2">Stok</th>
        <th class="p-2">Rusak</th>
        <th class="p-2">Stok Tersedia</th>
        <th class="p-2">Dipinjam</th>
        <th class="p-2">Aksi</th>
    </tr>

    @foreach($items as $i)
    <tr class="text-center border-t">
        <td>{{ $i->item_name }}</td>
        <td>{{ $i->category->name }}</td>
        <td>{{ $i->total_stock }}</td>
        <td>
            <span class="{{ $i->total_repaired > 0 ? 'bg-red-100 text-red-700' : '' }} px-2 py-1 rounded">
                {{ $i->total_repaired }}
            </span>
        </td>
        <td>
            <span class="{{ $i->available_stock <= 2 ? 'bg-orange-100 text-orange-700' : 'bg-green-100 text-green-700' }} px-2 py-1 rounded font-semibold">
                {{ $i->available_stock }}
            </span>
        </td>

        <td>
            <a href="/admin/borrowed-items?item_id={{ $i->id }}" class="text-blue-600 underline">
                {{ $i->borrowed_count }}
            </a>
        </td>

        <td class="p-2">
            <div class="flex justify-center gap-2">

                <a href="/admin/items/{{ $i->id }}/edit"
                   class="bg-yellow-400 text-white px-3 py-1 rounded">
                   Update
                </a>

                <form action="/admin/items/{{ $i->id }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="bg-red-500 text-white px-3 py-1 rounded">
                        Delete
                    </button>
                </form>

            </div>
        </td>
    </tr>
    @endforeach
</table>

@endsection