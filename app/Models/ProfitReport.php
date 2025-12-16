<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfitReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_name',
        'report_date',
        'start_date',
        'end_date',
        'item_profits',
        'total_revenue',
        'total_cost',
        'total_profit',
        'total_items_sold',
        'total_items_purchased',
        'total_purchase_cost',
        'unique_items_count',
    ];

    protected $casts = [
        'report_date' => 'date',
        'start_date' => 'date',
        'end_date' => 'date',
        'item_profits' => 'array',
        'total_revenue' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'total_profit' => 'decimal:2',
        'total_items_sold' => 'integer',
        'total_items_purchased' => 'integer',
        'total_purchase_cost' => 'decimal:2',
        'unique_items_count' => 'integer',
    ];
}

