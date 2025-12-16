<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupplierOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_id',
        'date',
        'total',
        'status',
        'payment_method',
        'expected_delivery',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'expected_delivery' => 'date',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function items()
    {
        return $this->hasMany(SupplierOrderItem::class);
    }
}


