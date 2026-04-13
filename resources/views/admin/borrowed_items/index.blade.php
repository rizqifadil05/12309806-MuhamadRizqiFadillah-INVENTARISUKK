@extends('layouts.admin')

@section('content')

<h2 class="text-2xl font-bold mb-4">Detail Peminjaman</h2>

<a href="/admin/items" class="bg-gray-400 text-white px-4 py-2 rounded">Kembali</a>

<table class="w-full mt-4 bg-white shadow rounded">
    <tr class="bg-gray-200">
        <th class="p-2">Nama Peminjam</th>
        <th class="p-2">Barang</th>
        <th class="p-2">Jumlah</th>
        <th class="p-2">Tanggal</th>
        <th class="p-2">Keterangan</th>
        <th class="p-2">Status</th>
    </tr>

    @foreach($borrowed as $b)
    <tr class="text-center border-t">
        <td>{{ $b->name_of_borrower }}</td>
        <td>{{ $b->item->item_name }}</td>
        <td>{{ $b->total_item }}</td>
        <td>{{ $b->date }}</td>
        <td>{{ $b->notes ?? '-' }}</td>

        <!-- STATUS -->
        <td>
            @if($b->returned)
                <span class="bg-green-500 text-white px-2 py-1 rounded">
                    Sudah Dikembalikan
                </span>
            @else
                <span class="bg-red-500 text-white px-2 py-1 rounded">
                    Belum Dikembalikan
                </span>
            @endif
        </td>
    </tr>
    @endforeach

</table>

@endsection