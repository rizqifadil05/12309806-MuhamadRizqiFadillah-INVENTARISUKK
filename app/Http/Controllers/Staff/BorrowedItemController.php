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

        
        $itemStock->decrement('total_stock', $validated['total_item']);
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

       
        $itemStock = ItemStock::findOrFail($borrowed->item_id);

        
        $itemStock->increment('total_stock', $borrowed->total_item);
        $itemStock->decrement('total_borrowed', $borrowed->total_item);

        $borrowed->delete();

        return redirect('/staff/borrowed-items')
            ->with('success', 'Data peminjaman berhasil dihapus. Stok barang dikembalikan.');
    }

    public function export()
    {
        $borrowed = BorrowedItem::where('staff_id', Auth::id())
            ->with(['item', 'returned'])
            ->latest()
            ->get();

        $filename = 'Peminjaman Barang.csv';

        return response()->streamDownload(function () use ($borrowed) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'No',
                'Nama Barang',
                'Kategori',
                'Jumlah',
                'Nama Peminjam',
                'Tanggal',
                'Jam Peminjaman',
                'Keterangan',
                'Status',
            ]);

            foreach ($borrowed->values() as $index => $b) {
                fputcsv($handle, [
                    $index + 1,
                    $b->item->item_name,
                    $b->item->category->name,
                    $b->total_item,
                    $b->name_of_borrower,
                    $b->date,
                    $b->borrow_time ?? '-',
                    $b->notes ?? '-',
                    $b->returned ? 'Sudah Dikembalikan' : 'Belum Dikembalikan',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
