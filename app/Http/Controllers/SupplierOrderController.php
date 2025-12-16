<?php

namespace App\Http\Controllers;

use App\Models\SupplierOrder;
use App\Models\SupplierOrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierOrderController extends Controller
{
    public function index()
    {
        return SupplierOrder::with(['supplier', 'items.product'])
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'supplier_id'        => 'required|exists:suppliers,id',
            'date'               => 'required|date',
            'total'              => 'required|numeric',
            'status'             => 'required|string',
            'payment_method'     => 'nullable|string',
            'expected_delivery'  => 'nullable|date',
            'notes'              => 'nullable|string',
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity'   => 'required|integer|min:1',
            'items.*.price'      => 'required|numeric|min:0',
            'items.*.subtotal'   => 'required|numeric|min:0',
        ]);

        $order = null;

        DB::transaction(function () use (&$order, $data) {
            $order = SupplierOrder::create([
                'supplier_id'       => $data['supplier_id'],
                'date'              => $data['date'],
                'total'             => $data['total'],
                'status'            => $data['status'],
                'payment_method'    => $data['payment_method'] ?? null,
                'expected_delivery' => $data['expected_delivery'] ?? null,
                'notes'             => $data['notes'] ?? null,
            ]);

            foreach ($data['items'] as $item) {
                $order->items()->create([
                    'product_id' => $item['product_id'],
                    'quantity'   => $item['quantity'],
                    'price'      => $item['price'],
                    'subtotal'   => $item['subtotal'],
                ]);
            }
        });

        return $order->load(['supplier', 'items.product']);
    }

    public function updateStatus(Request $request, SupplierOrder $supplierOrder)
    {
        $data = $request->validate([
            'status' => 'required|string',
        ]);

        $supplierOrder->update(['status' => $data['status']]);

        return $supplierOrder->refresh();
    }
}


