@extends('layouts.staff')

@section('content')

<h2 class="text-2xl font-bold mb-4">Tambah Pengembalian Barang</h2>

@if ($errors->any())
<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@if ($message = Session::get('error'))
<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">
    <p>{{ $message }}</p>
</div>
@endif

<form action="/staff/returned-items" method="POST" class="bg-white p-6 rounded shadow max-w-2xl">
    @csrf

    <div class="mb-4">
        <label for="borrowed_item_id" class="block text-sm font-semibold mb-2">Barang Dipinjam <span class="text-red-500">*</span></label>
        @if($borrowed->count() > 0)
        <select name="borrowed_item_id" id="borrowed_item_id" class="w-full border rounded px-3 py-2 @error('borrowed_item_id') border-red-500 @enderror" required>
            <option value="">-- Pilih Barang yang Dikembalikan --</option>
            @foreach($borrowed as $item)
            <option value="{{ $item->id }}" @selected(old('borrowed_item_id') == $item->id || $selectedBorrowedId == $item->id)>
                {{ $item->item->item_name }} - {{ $item->name_of_borrower }} (Dipinjam: {{ \Carbon\Carbon::parse($item->date)->format('d/m/Y') }})
            </option>
            @endforeach
        </select>
        @error('borrowed_item_id')
        <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
        @else
        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4">
            <p>Tidak ada barang yang belum dikembalikan. Semua barang yang Anda pinjamkan sudah dikembalikan.</p>
        </div>
        @endif
    </div>

    <div class="mb-4">
        <label for="return_date" class="block text-sm font-semibold mb-2">Tanggal Pengembalian <span class="text-red-500">*</span></label>
        <input type="date" name="return_date" id="return_date" class="w-full border rounded px-3 py-2 @error('return_date') border-red-500 @enderror" 
               value="{{ old('return_date') }}" required>
        @error('return_date')
        <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>

    <div class="mb-4">
        <label for="return_time" class="block text-sm font-semibold mb-2">Jam Pengembalian <span class="text-red-500">*</span></label>
        <input type="time" name="return_time" id="return_time" class="w-full border rounded px-3 py-2 @error('return_time') border-red-500 @enderror"
               value="{{ old('return_time') }}" required>
        @error('return_time')
        <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>

    <div class="mb-6">
        <label for="notes" class="block text-sm font-semibold mb-2">Catatan</label>
        <textarea name="notes" id="notes" class="w-full border rounded px-3 py-2" rows="4" placeholder="Kondisi barang, kerusakan, dll">{{ old('notes') }}</textarea>
    </div>

    <div class="flex gap-2">
        @if($borrowed->count() > 0)
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
            Simpan
        </button>
        @endif
        <a href="/staff/returned-items" class="bg-gray-400 text-white px-6 py-2 rounded hover:bg-gray-500">
            Batal
        </a>
    </div>
</form>

@endsection
