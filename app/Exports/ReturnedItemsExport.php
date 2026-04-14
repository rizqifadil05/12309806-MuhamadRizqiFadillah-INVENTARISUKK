<?php

namespace App\Exports;

use App\Models\ReturnedItem;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReturnedItemsExport implements FromView, ShouldAutoSize, WithStyles
{
    public function view(): View
    {
        $returned = ReturnedItem::where('staff_id', Auth::id())
            ->with(['borrowed', 'borrowed.item'])
            ->latest()
            ->get();

        return view('staff.returned_items.export', compact('returned'));
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Memastikan baris ke-1 otomatis di tengah
            1 => ['alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]],
        ];
    }
}
