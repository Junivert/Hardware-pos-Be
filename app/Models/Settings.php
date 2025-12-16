<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Settings extends Model
{
    protected $fillable = [
        'user_id',
        'store_name',
        'store_address',
        'store_phone',
        'store_email',
        'store_logo',
        'auto_generate_sku',
        'track_serial_numbers',
        'enable_batch_tracking',
        'default_low_stock_threshold',
        'units',
        'default_tax_rate',
        'include_tax_in_price',
        'tax_label',
        'receipt_header',
        'receipt_footer',
        'show_logo_on_receipt',
        'print_duplicate_receipts',
        'low_stock_alerts',
        'daily_report',
        'backup_reminder',
        'require_pin_for_void',
        'session_timeout',
        'enable_activity_log',
        'quick_sale_mode',
        'auto_print_receipt',
        'confirm_before_delete',
    ];

    protected $casts = [
        'auto_generate_sku' => 'boolean',
        'track_serial_numbers' => 'boolean',
        'enable_batch_tracking' => 'boolean',
        'default_low_stock_threshold' => 'integer',
        'units' => 'array',
        'default_tax_rate' => 'decimal:2',
        'include_tax_in_price' => 'boolean',
        'show_logo_on_receipt' => 'boolean',
        'print_duplicate_receipts' => 'boolean',
        'low_stock_alerts' => 'boolean',
        'daily_report' => 'boolean',
        'backup_reminder' => 'boolean',
        'require_pin_for_void' => 'boolean',
        'session_timeout' => 'integer',
        'enable_activity_log' => 'boolean',
        'quick_sale_mode' => 'boolean',
        'auto_print_receipt' => 'boolean',
        'confirm_before_delete' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
