<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        return Sale::with('items.product')
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date'              => 'required|date',
            'time'              => 'nullable|string',
            'subtotal'          => 'required|numeric',
            'discountAmount'    => 'required|numeric',
            'discountType'      => 'nullable|string',
            'discountValue'     => 'nullable|string',
            'total'             => 'required|numeric',
            'cash'              => 'required|numeric',
            'change'            => 'required|numeric',
            'items'             => 'required|integer',
            'lineItems'         => 'required|array|min:1',
            'lineItems.*.id'    => 'required|exists:products,id',
            'lineItems.*.name'  => 'required|string',
            'lineItems.*.quantity' => 'required|integer|min:1',
            'lineItems.*.price' => 'required|numeric|min:0',
        ]);

        $sale = null;

        DB::transaction(function () use (&$sale, $data) {
            $sale = Sale::create([
                'date'            => $data['date'],
                'time'            => $data['time'] ?? null,
                'subtotal'        => $data['subtotal'],
                'discount_amount' => $data['discountAmount'],
                'discount_type'   => $data['discountType'] ?? null,
                'discount_value'  => $data['discountValue'] ?? null,
                'total'           => $data['total'],
                'cash'            => $data['cash'],
                'change'          => $data['change'],
                'items'           => $data['items'],
            ]);

            // Batch process all line items for better performance
            $saleItems = [];
            $productUpdates = [];
            
            foreach ($data['lineItems'] as $item) {
                // Prepare sale items for bulk insert
                $saleItems[] = [
                    'sale_id'    => $sale->id,
                    'product_id' => $item['id'],
                    'name'       => $item['name'],
                    'quantity'   => $item['quantity'],
                    'price'      => $item['price'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                // Collect product stock updates
                $productUpdates[$item['id']] = $item['quantity'];
            }

            // Bulk insert all sale items
            DB::table('sale_items')->insert($saleItems);

            // Efficiently update product stocks in a single query per product
            foreach ($productUpdates as $productId => $quantity) {
                Product::where('id', $productId)->decrement('stock', $quantity);
            }
            
            // Broadcast stock update event for real-time synchronization
            // This ensures the frontend inventory system gets immediate updates
            broadcast(new \App\Events\ProductStockUpdated($productUpdates));
        });

        return $sale->load('items.product');
    }
}