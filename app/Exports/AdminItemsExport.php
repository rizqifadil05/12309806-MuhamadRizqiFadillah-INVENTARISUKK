<?php

namespace App\Exports;

use App\Models\ItemStock;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AdminItemsExport implements FromView, ShouldAutoSize, WithStyles
{
    public function view(): View
    {
        $items = ItemStock::with('category')->withCount('borrowed')->get();
        return view('admin.items.export', compact('items'));
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]],
        ];
    }
}
