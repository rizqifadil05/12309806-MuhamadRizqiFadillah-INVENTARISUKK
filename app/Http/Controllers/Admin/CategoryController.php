<?php

namespace App\Http\Controllers\Admin;
use App\Models\ItemCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{

    public function index()
    {
        $categories = ItemCategory::withCount('items')->get();

        return view('admin.categories.index', compact('categories'));
    }

    
    public function create()
    {
        return view('admin.categories.create');
    }

    // STORE
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'division' => 'required|string|in:TEFA,SARPRAS',
        ], [
            'name.required' => 'Nama kategori harus diisi',
            'division.required' => 'Divisi harus dipilih',
        ]);

        ItemCategory::create($validated);

        return redirect('/admin/categories')->with('success', 'Kategori berhasil ditambahkan');
    }

    
    public function edit($id)
    {
        $category = ItemCategory::findOrFail($id);

        return view('admin.categories.edit', compact('category'));
    }

    
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'division' => 'required|string|in:TEFA,SARPRAS',
        ], [
            'name.required' => 'Nama kategori harus diisi',
            'division.required' => 'Divisi harus dipilih',
        ]);

        $category = ItemCategory::findOrFail($id);
        $category->update($validated);

        return redirect('/admin/categories')->with('success', 'Kategori berhasil diperbarui');
    }

    
    public function destroy($id)
    {
        ItemCategory::destroy($id);

        return back();
    }

    
    public function export()
    {
        $categories = ItemCategory::withCount('items')->get();

        $csv = "Nama,Divisi,Jumlah Item\n";

        foreach ($categories as $c) {
            $csv .= "{$c->name},{$c->division},{$c->items_count}\n";
        }

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename=categories.csv');
    }
}
