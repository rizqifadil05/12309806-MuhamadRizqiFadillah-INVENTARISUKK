@extends('layouts.staff')

@section('content')

<h2 class="text-2xl font-bold mb-4">Data Barang</h2>

<div class="bg-white shadow rounded overflow-hidden">
    <table class="w-full">
        <tr class="bg-gray-200 text-left">
            <th class="p-3">Nama</th>
            <th class="p-3">Kategori</th>
            <th class="p-3">Stok</th>
            <th class="p-3">Rusak</th>
            <th class="p-3">Stok Tersedia</th>
            <th class="p-3">Dipinjam</th>
        </tr>

        @forelse($items as $item)
        <tr class="border-t">
            <td class="p-3">{{ $item->item_name }}</td>
            <td class="p-3">{{ $item->category->name }}</td>
            <td class="p-3">{{ $item->total_stock }}</td>
            <td class="p-3">
                <span class="{{ $item->total_repaired > 0 ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-700' }} px-2 py-1 rounded">
                    {{ $item->total_repaired }}
                </span>
            </td>
            <td class="p-3">
                <span class="{{ $item->available_stock <= 2 ? 'bg-orange-100 text-orange-700' : 'bg-green-100 text-green-700' }} px-2 py-1 rounded font-semibold">
                    {{ $item->available_stock }}
                </span>
            </td>
            <td class="p-3">{{ $item->borrowed_count }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="p-4 text-center text-gray-500">Belum ada data barang.</td>
        </tr>
        @endforelse
    </table>
</div>

@endsection
