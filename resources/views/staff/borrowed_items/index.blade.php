@extends('layouts.staff')

@section('content')

<div class="mb-6">
    <h2 class="text-2xl font-bold mb-4">Data Peminjaman Barang</h2>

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
        <a href="/staff/borrowed-items/create" class="bg-blue-600 text-white px-4 py-2 rounded">
            + Tambah Peminjaman
        </a>
        <a href="/staff/borrowed-items/export" class="bg-green-600 text-white px-4 py-2 rounded">
            Export
        </a>
    </div>
</div>

<div class="bg-white shadow rounded-lg overflow-hidden">
    @if($borrowed->count() > 0)
    <table class="w-full">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-3 text-left">No</th>
                <th class="p-3 text-left">Nama Barang</th>
                <th class="p-3 text-left">Kategori</th>
                <th class="p-3 text-center">Jumlah</th>
                <th class="p-3 text-left">Nama Peminjam</th>
                <th class="p-3 text-left">Tanggal</th>
                <th class="p-3 text-left">Keterangan</th>
                <th class="p-3 text-center">Status</th>
                <th class="p-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($borrowed as $key => $b)
            <tr class="border-t hover:bg-gray-50">
                <td class="p-3">{{ $key + 1 }}</td>
                <td class="p-3">{{ $b->item->item_name }}</td>
                <td class="p-3">{{ $b->item->category->name }}</td>
                <td class="p-3 text-center">{{ $b->total_item }}</td>
                <td class="p-3">{{ $b->name_of_borrower }}</td>
                <td class="p-3">
                    <div>{{ \Carbon\Carbon::parse($b->date)->format('d/m/Y') }}</div>
                    <div class="text-sm text-gray-500">{{ $b->borrow_time ? \Carbon\Carbon::parse($b->borrow_time)->format('H:i') : '-' }}</div>
                </td>
                <td class="p-3">{{ $b->notes ?? '-' }}</td>
                <td class="p-3 text-center">
                    @if($b->returned)
                        <span class="text-green-600 text-sm">
                            Sudah Dikembalikan
                        </span>
                    @else
                        <span class="text-red-600 text-sm">
                            Belum Dikembalikan
                        </span>
                    @endif
                </td>
                <td class="p-3 text-center">
                    <div class="flex gap-1 justify-center">
                        @if(!$b->returned)
                        <a href="/staff/returned-items/create?borrowed_item_id={{ $b->id }}" 
                           class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600">
                            Kembalikan
                        </a>
                        @endif
                        <form action="/staff/borrowed-items/{{ $b->id }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600"
                                    onclick="return confirm('Yakin ingin menghapus riwayat peminjaman ini?')">
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="p-6 text-center text-gray-500">
        <p>Belum ada data peminjaman</p>
    </div>
    @endif
</div>

@endsection
