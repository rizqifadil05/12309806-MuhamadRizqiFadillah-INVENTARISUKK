<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ItemCategory;
use App\Models\ItemStock;

class ItemController extends Controller
{
    
    public function index()
    {
        $items = ItemStock::with('category')
            ->withCount('borrowed')
            ->get();

        return view('admin.items.index', compact('items'));
    }

    
    public function create()
    {
        $categories = ItemCategory::all();
        return view('admin.items.create', compact('categories'));
    }

    
    public function store(Request $request)
    {
        $data = $request->only([
            'category_id',
            'item_name',
            'total_stock',
            'total_repaired',
            'total_borrowed'
        ]);

        // Set default values if empty
        $data['total_repaired'] = $data['total_repaired'] ?? 0;
        $data['total_borrowed'] = $data['total_borrowed'] ?? 0;

        ItemStock::create($data);

        return redirect('/admin/items');
    }

    
    public function edit($id)
    {
        $item = ItemStock::findOrFail($id);
        $categories = ItemCategory::all();

        return view('admin.items.edit', compact('item', 'categories'));
    }

    
    public function update(Request $request, $id)
    {
        $item = ItemStock::findOrFail($id);

        $item->update($request->only([
            'category_id',
            'item_name',
            'total_stock',
            'total_repaired',
            'total_borrowed'
        ]));

        return redirect('/admin/items');
    }

    
    public function destroy($id)
    {
        ItemStock::destroy($id);
        return back();
    }

    
    public function export()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\AdminItemsExport, 'Data_Barang.xlsx');
    }
}
