<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AdminRoleStaffExport implements FromView, ShouldAutoSize, WithStyles
{
    public function view(): View
    {
        $users = User::where('role', 'staff')->get();
        return view('admin.users.staff.export', compact('users'));
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]],
        ];
    }
}
