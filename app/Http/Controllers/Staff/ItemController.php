<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\ItemStock;

class ItemController extends Controller
{
    public function index()
    {
        $items = ItemStock::with('category')
            ->withCount('borrowed')
            ->get();

        return view('staff.items.index', compact('items'));
    }
}
