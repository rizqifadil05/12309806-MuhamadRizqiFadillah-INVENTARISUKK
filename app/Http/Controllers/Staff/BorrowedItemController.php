<?php

namespace App\Http\Controllers\Staff;

use App\Models\BorrowedItem;
use App\Models\ItemStock;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrowedItemController extends Controller
{

    public function index()
    {
        $borrowed = BorrowedItem::where('staff_id', Auth::id())
            ->with(['item', 'returned'])
            ->latest()
            ->get();

        return view('staff.borrowed_items.index', compact('borrowed'));
    }

    public function create()
    {
        $items = ItemStock::with('category')->get();
        return view('staff.borrowed_items.create', compact('items'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:item_stocks,id',
            'total_item' => 'required|integer|min:1',
            'name_of_borrower' => 'required|string',
            'date' => 'required|date',
            'borrow_time' => 'required|date_format:H:i',
            'notes' => 'nullable|string',
        ]);

        $itemStock = ItemStock::findOrFail($validated['item_id']);

        if ($validated['total_item'] > $itemStock->available_stock) {
            return back()
                ->withErrors([
                    'total_item' => 'Jumlah peminjaman melebihi stok tersedia. Stok tersedia: ' . $itemStock->available_stock,
                ])
                ->withInput();
        }

        $validated['staff_id'] = Auth::id();

        BorrowedItem::create($validated);

        $itemStock->increment('total_borrowed', $validated['total_item']);

        return redirect('/staff/borrowed-items')
            ->with('success', 'Data peminjaman berhasil ditambahkan. Stok barang berkurang.');
    }

    public function destroy($id)
    {
        $borrowed = BorrowedItem::findOrFail($id);

        if ($borrowed->staff_id !== Auth::id()) {
            abort(403);
        }

        if (!$borrowed->returned) {
            return back()->with('error', 'Data peminjaman belum dikembalikan sehingga tidak bisa dihapus.');
        }

        $borrowed->delete();

        return redirect('/staff/borrowed-items')
            ->with('success', 'Data riwayat peminjaman berhasil dihapus.');
    }

    public function export()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\BorrowedItemsExport, 'Peminjaman_Barang.xlsx');
    }
}
