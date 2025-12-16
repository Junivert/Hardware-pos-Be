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
        Schema::table('profit_reports', function (Blueprint $table) {
            $table->integer('total_items_purchased')->nullable()->default(0)->after('total_items_sold');
            $table->decimal('total_purchase_cost', 15, 2)->nullable()->default(0)->after('total_cost');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profit_reports', function (Blueprint $table) {
            $table->dropColumn(['total_items_purchased', 'total_purchase_cost']);
        });
    }
};
