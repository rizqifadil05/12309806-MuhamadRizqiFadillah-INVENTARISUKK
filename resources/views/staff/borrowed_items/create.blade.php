@extends('layouts.staff')

@section('content')

<h2 class="text-2xl font-bold mb-4">Tambah Peminjaman Barang</h2>

@if ($errors->any())
<div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="/staff/borrowed-items" method="POST" class="bg-white p-6 rounded shadow max-w-2xl">
    @csrf

    <div class="mb-4">
        <label for="item_id" class="block text-sm font-semibold mb-2">Nama Barang <span class="text-red-500">*</span></label>
        <select name="item_id" id="item_id" class="w-full border rounded px-3 py-2 @error('item_id') border-red-500 @enderror" required>
            <option value="">-- Pilih Barang --</option>
            @foreach($items as $item)
            <option value="{{ $item->id }}" data-available="{{ $item->available_stock }}" @selected(old('item_id') == $item->id)>
                {{ $item->item_name }} (Kategori: {{ $item->category->name }})
            </option>
            @endforeach
        </select>
        @error('item_id')
        <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>

    <div class="mb-4 p-3 bg-blue-50 border border-blue-200 rounded">
        <label class="text-sm font-semibold">Stok Tersedia</label>
        <div class="text-xl font-bold text-blue-600 mt-1">
            <span id="availableStockDisplay">-</span> unit
        </div>
    </div>

    <div class="mb-4">
        <label for="total_item" class="block text-sm font-semibold mb-2">Jumlah <span class="text-red-500">*</span></label>
        <input type="number" name="total_item" id="total_item" class="w-full border rounded px-3 py-2 @error('total_item') border-red-500 @enderror" 
               value="{{ old('total_item') }}" min="1" required>
        <div id="stockError" class="text-red-500 text-sm mt-1 hidden"></div>
        @error('total_item')
        <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>

    <div class="mb-4">
        <label for="name_of_borrower" class="block text-sm font-semibold mb-2">Nama Peminjam <span class="text-red-500">*</span></label>
        <input type="text" name="name_of_borrower" id="name_of_borrower" class="w-full border rounded px-3 py-2 @error('name_of_borrower') border-red-500 @enderror" 
               value="{{ old('name_of_borrower') }}" required>
        @error('name_of_borrower')
        <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>

    <div class="mb-4">
        <label for="date" class="block text-sm font-semibold mb-2">Tanggal <span class="text-red-500">*</span></label>
        <input type="date" name="date" id="date" class="w-full border rounded px-3 py-2 @error('date') border-red-500 @enderror" 
               value="{{ old('date') }}" required>
        @error('date')
        <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>

    <div class="mb-4">
        <label for="borrow_time" class="block text-sm font-semibold mb-2">Jam Peminjaman <span class="text-red-500">*</span></label>
        <input type="time" name="borrow_time" id="borrow_time" class="w-full border rounded px-3 py-2 @error('borrow_time') border-red-500 @enderror"
               value="{{ old('borrow_time') }}" required>
        @error('borrow_time')
        <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>

    <div class="mb-6">
        <label for="notes" class="block text-sm font-semibold mb-2">Catatan</label>
        <textarea name="notes" id="notes" class="w-full border rounded px-3 py-2" rows="4">{{ old('notes') }}</textarea>
    </div>

    <div class="flex gap-2">
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
            Simpan
        </button>
        <a href="/staff/borrowed-items" class="bg-gray-400 text-white px-6 py-2 rounded hover:bg-gray-500">
            Batal
        </a>
    </div>
</form>

<script>
    const itemSelect = document.getElementById('item_id');
    const totalItemInput = document.getElementById('total_item');
    const availableStockDisplay = document.getElementById('availableStockDisplay');
    const stockError = document.getElementById('stockError');
    const submitBtn = document.querySelector('button[type="submit"]');
    
    function getAvailableStock() {
        const selectedOption = itemSelect.options[itemSelect.selectedIndex];
        return parseInt(selectedOption?.getAttribute('data-available')) || 0;
    }

    function updateAvailableStock() {
        const available = getAvailableStock();
        availableStockDisplay.textContent = itemSelect.value ? available : '-';
        totalItemInput.max = itemSelect.value ? available : '';
    }

    function validateStock() {
        const quantity = parseInt(totalItemInput.value) || 0;
        const available = getAvailableStock();
        
        if (itemSelect.value && quantity > available) {
            stockError.textContent = `⚠️ Jumlah peminjaman (${quantity}) melebihi stok tersedia (${available})`;
            stockError.classList.remove('hidden');
            stockError.classList.add('block');
            totalItemInput.classList.add('border-red-500');
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            return;
        } else {
            stockError.classList.add('hidden');
            stockError.classList.remove('block');
            totalItemInput.classList.remove('border-red-500');
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        }
    }
    
    itemSelect.addEventListener('change', function() {
        updateAvailableStock();
        validateStock();
    });
    
    totalItemInput.addEventListener('input', validateStock);
    
    updateAvailableStock();
    validateStock();
</script>

@endsection
