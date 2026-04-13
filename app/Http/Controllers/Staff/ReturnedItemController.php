<?php

namespace App\Http\Controllers\Staff;

use App\Models\ReturnedItem;
use App\Models\BorrowedItem;
use App\Models\ItemStock;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReturnedItemController extends Controller
{
    /**
     * Display a listing of returned items for staff
     */
    public function index()
    {
        $returned = ReturnedItem::where('staff_id', Auth::id())
            ->with(['borrowed', 'borrowed.item'])
            ->latest()
            ->get();

        return view('staff.returned_items.index', compact('returned'));
    }

    /**
     * Show the form for creating a new returned item
     */
    public function create(Request $request)
    {
        // Get borrowed items that haven't been returned yet
        $borrowed = BorrowedItem::where('staff_id', Auth::id())
            ->with(['item', 'returned'])
            ->doesnthave('returned')
            ->get();

        $selectedBorrowedId = $request->query('borrowed_item_id');

        return view('staff.returned_items.create', compact('borrowed', 'selectedBorrowedId'));
    }

    /**
     * Store a newly created returned item
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'borrowed_item_id' => 'required|exists:borrowed_items,id',
            'return_date' => 'required|date',
            'return_time' => 'required|date_format:H:i',
            'notes' => 'nullable|string',
        ]);

        // Check if the borrowed item belongs to current staff
        $borrowed = BorrowedItem::findOrFail($validated['borrowed_item_id']);
        if ($borrowed->staff_id !== Auth::id()) {
            abort(403);
        }

        // Check if already returned
        if ($borrowed->returned) {
            return redirect('/staff/returned-items')
                ->with('error', 'Barang ini sudah dikembalikan');
        }

        $validated['staff_id'] = Auth::id();

        // Create returned item
        ReturnedItem::create($validated);

        // Restore stock when item is returned
        $itemStock = ItemStock::findOrFail($borrowed->item_id);
        $itemStock->increment('total_stock', $borrowed->total_item);
        $itemStock->decrement('total_borrowed', $borrowed->total_item);

        return redirect('/staff/returned-items')
            ->with('success', 'Data pengembalian berhasil ditambahkan. Stok barang dikembalikan.');
    }

    /**
     * Delete a returned item
     */
    public function destroy($id)
    {
        $returned = ReturnedItem::findOrFail($id);

        // Check if the returned item belongs to current staff
        if ($returned->staff_id !== Auth::id()) {
            abort(403);
        }

        $returned->delete();

        return redirect('/staff/returned-items')
            ->with('success', 'Data pengembalian berhasil dihapus');
    }

    /**
     * Export returned items to Excel
     */
    public function export()
    {
        $returned = ReturnedItem::where('staff_id', Auth::id())
            ->with(['borrowed', 'borrowed.item'])
            ->latest()
            ->get();

        $filename = 'Pengembalian Barang.csv';

        return response()->streamDownload(function () use ($returned) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'No',
                'Nama Barang',
                'Kategori',
                'Nama Peminjam',
                'Tanggal Peminjaman',
                'Jam Peminjaman',
                'Tanggal Pengembalian',
                'Jam Pengembalian',
                'Catatan',
            ]);

            foreach ($returned->values() as $index => $r) {
                fputcsv($handle, [
                    $index + 1,
                    $r->borrowed->item->item_name,
                    $r->borrowed->item->category->name,
                    $r->borrowed->name_of_borrower,
                    $r->borrowed->date,
                    $r->borrowed->borrow_time ?? '-',
                    $r->return_date,
                    $r->return_time ?? '-',
                    $r->notes ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
