<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'time',
        'subtotal',
        'discount_amount',
        'discount_type',
        'discount_value',
        'total',
        'cash',
        'change',
        'items',
    ];

    protected $casts = [
        'date'            => 'date',
        'subtotal'        => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total'           => 'decimal:2',
        'cash'            => 'decimal:2',
        'change'          => 'decimal:2',
        'items'           => 'integer',
    ];

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }
}


