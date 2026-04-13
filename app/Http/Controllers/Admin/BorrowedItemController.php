<?php

namespace App\Http\Controllers\Admin;
use App\Models\BorrowedItem;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BorrowedItemController extends Controller
{
    public function index(Request $request)
    {
        $item_id = $request->item_id;

        $borrowed = BorrowedItem::with(['item', 'returned'])
            ->where('item_id', $item_id)
            ->get();

        return view('admin.borrowed_items.index', compact('borrowed'));
    }
}
