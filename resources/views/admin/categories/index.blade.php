@extends('layouts.admin')

@section('content')

<h2 class="text-2xl font-bold mb-4">Kategori Item</h2>

<a href="/admin/categories/create" class="bg-blue-600 text-white px-4 py-2 rounded">+ Tambah</a>

<table class="w-full mt-4 bg-white shadow rounded">
    <tr class="bg-gray-200">
        <th class="p-2">Nama</th>
        <th class="p-2">Divisi</th>
        <th class="p-2">Jumlah Item</th>
        <th class="p-2">Aksi</th>
    </tr>

    @foreach($categories as $c)
    <tr class="text-center border-t">
        <td class="p-2">{{ $c->name }}</td>
        <td class="p-2">{{ $c->division }}</td>
        <td class="p-2">{{ $c->items_count }}</td>
        <td class="p-2">
            <div class="flex items-center justify-center gap-2">

                <!-- Edit -->
                <a href="/admin/categories/{{ $c->id }}/edit"
                    class="bg-yellow-400 text-white px-3 py-1 rounded hover:bg-yellow-500">
                    Update
                </a>

                <!-- Delete -->
                <form action="/admin/categories/{{ $c->id }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                        Delete
                    </button>
                </form>
            </div>
        </td>
    </tr>
    @endforeach
</table>

@endsection