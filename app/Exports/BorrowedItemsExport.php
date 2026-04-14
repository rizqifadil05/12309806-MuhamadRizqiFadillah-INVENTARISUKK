<?php

namespace App\Exports;

use App\Models\BorrowedItem;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BorrowedItemsExport implements FromView, ShouldAutoSize, WithStyles
{
    public function view(): View
    {
        $borrowed = BorrowedItem::where('staff_id', Auth::id())
            ->with(['item', 'returned'])
            ->latest()
            ->get();

        return view('staff.borrowed_items.export', compact('borrowed'));
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Memastikan baris ke-1 otomatis di tengah
            1 => ['alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]],
        ];
    }
}
