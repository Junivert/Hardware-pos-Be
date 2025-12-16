<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Store Information
            $table->string('store_name')->nullable();
            $table->text('store_address')->nullable();
            $table->string('store_phone')->nullable();
            $table->string('store_email')->nullable();
            $table->string('store_logo')->nullable();
            
            // Inventory Settings
            $table->boolean('auto_generate_sku')->default(true);
            $table->boolean('track_serial_numbers')->default(false);
            $table->boolean('enable_batch_tracking')->default(true);
            $table->integer('default_low_stock_threshold')->default(10);
            
            // Units (stored as JSON)
            $table->json('units')->nullable();
            
            // Tax Settings
            $table->decimal('default_tax_rate', 5, 2)->default(12.00);
            $table->boolean('include_tax_in_price')->default(false);
            $table->string('tax_label')->default('VAT');
            
            // Receipt Settings
            $table->text('receipt_header')->nullable();
            $table->text('receipt_footer')->nullable();
            $table->boolean('show_logo_on_receipt')->default(true);
            $table->boolean('print_duplicate_receipts')->default(false);
            
            // Notifications
            $table->boolean('low_stock_alerts')->default(true);
            $table->boolean('daily_report')->default(true);
            $table->boolean('backup_reminder')->default(true);
            
            // Security Settings
            $table->boolean('require_pin_for_void')->default(true);
            $table->integer('session_timeout')->default(30);
            $table->boolean('enable_activity_log')->default(true);
            
            // POS Settings
            $table->boolean('quick_sale_mode')->default(false);
            $table->boolean('auto_print_receipt')->default(true);
            $table->boolean('confirm_before_delete')->default(true);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
