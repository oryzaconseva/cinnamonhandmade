<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfflineSale extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'item_name',
        'quantity',
        'price',
        'total_price',
        'transaction_date',
        'notes',
    ];

    // Kita ubah format tanggal otomatis biar rapi
    protected $casts = [
        'transaction_date' => 'date',
    ];
}
