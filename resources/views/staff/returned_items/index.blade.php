@extends('layouts.staff')

@section('content')

<div class="mb-6">
    <h2 class="text-2xl font-bold mb-4">Data Pengembalian Barang</h2>

    @if ($message = Session::get('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4">
        <p>{{ $message }}</p>
    </div>
    @endif

    @if ($message = Session::get('error'))
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">
        <p>{{ $message }}</p>
    </div>
    @endif

    <div class="flex gap-2">
        <a href="/staff/returned-items/export" class="bg-green-600 text-white px-4 py-2 rounded">
            Export
        </a>
    </div>
</div>

<div class="bg-white shadow rounded-lg overflow-hidden">
    @if($returned->count() > 0)
    <table class="w-full">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-3 text-left">No</th>
                <th class="p-3 text-left">Nama Barang</th>
                <th class="p-3 text-left">Kategori</th>
                <th class="p-3 text-left">Nama Peminjam</th>
                <th class="p-3 text-left">Tgl Peminjaman</th>
                <th class="p-3 text-left">Tgl Pengembalian</th>
                <th class="p-3 text-left">Keterangan</th>
                <th class="p-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($returned as $key => $r)
            <tr class="border-t hover:bg-gray-50">
                <td class="p-3">{{ $key + 1 }}</td>
                <td class="p-3">{{ $r->borrowed->item->item_name }}</td>
                <td class="p-3">{{ $r->borrowed->item->category->name }}</td>
                <td class="p-3">{{ $r->borrowed->name_of_borrower }}</td>
                <td class="p-3">
                    <div>{{ \Carbon\Carbon::parse($r->borrowed->date)->format('d/m/Y') }}</div>
                    <div class="text-sm text-gray-500">{{ $r->borrowed->borrow_time ? \Carbon\Carbon::parse($r->borrowed->borrow_time)->format('H:i') : '-' }}</div>
                </td>
                <td class="p-3">
                    <div>{{ \Carbon\Carbon::parse($r->return_date)->format('d/m/Y') }}</div>
                    <div class="text-sm text-gray-500">{{ $r->return_time ? \Carbon\Carbon::parse($r->return_time)->format('H:i') : '-' }}</div>
                </td>
                <td class="p-3">{{ $r->notes ?? '-' }}</td>
                <td class="p-3 text-center">
                    <form action="/staff/returned-items/{{ $r->id }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600"
                                onclick="return confirm('Yakin ingin menghapus?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="p-6 text-center text-gray-500">
        <p>Belum ada data pengembalian</p>
    </div>
    @endif
</div>

@endsection
