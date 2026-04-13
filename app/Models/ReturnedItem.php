<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnedItem extends Model
{
    protected $fillable = [
        'staff_id',
        'borrowed_item_id',
        'return_date',
        'return_time',
        'notes',
    ];

    public function borrowed()
    {
        return $this->belongsTo(BorrowedItem::class, 'borrowed_item_id');
    }

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }
}
