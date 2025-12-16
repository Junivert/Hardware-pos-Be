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
        // Add index on sales.date for faster date range queries
        Schema::table('sales', function (Blueprint $table) {
            $table->index('date', 'idx_sales_date');
        });
        
        // Add index on supplier_orders.date for faster date range queries
        Schema::table('supplier_orders', function (Blueprint $table) {
            $table->index('date', 'idx_supplier_orders_date');
        });
        
        // Add index on sale_items.sale_id for faster joins
        Schema::table('sale_items', function (Blueprint $table) {
            $table->index('sale_id', 'idx_sale_items_sale_id');
            $table->index('product_id', 'idx_sale_items_product_id');
        });
        
        // Add index on supplier_order_items.supplier_order_id for faster joins
        Schema::table('supplier_order_items', function (Blueprint $table) {
            $table->index('supplier_order_id', 'idx_supplier_order_items_order_id');
            $table->index('product_id', 'idx_supplier_order_items_product_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropIndex('idx_sales_date');
        });
        
        Schema::table('supplier_orders', function (Blueprint $table) {
            $table->dropIndex('idx_supplier_orders_date');
        });
        
        Schema::table('sale_items', function (Blueprint $table) {
            $table->dropIndex('idx_sale_items_sale_id');
            $table->dropIndex('idx_sale_items_product_id');
        });
        
        Schema::table('supplier_order_items', function (Blueprint $table) {
            $table->dropIndex('idx_supplier_order_items_order_id');
            $table->dropIndex('idx_supplier_order_items_product_id');
        });
    }
};
