<?php

namespace App\Http\Controllers;

use App\Models\ProfitReport;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\SupplierOrder;
use App\Models\SupplierOrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfitReportController extends Controller
{
    public function index()
    {
        return ProfitReport::orderByDesc('report_date')
            ->orderByDesc('created_at')
            ->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'report_name' => 'nullable|string|max:255',
            'report_date' => 'required|date',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'item_profits' => 'required|array',
            'total_revenue' => 'required|numeric|min:0',
            'total_cost' => 'required|numeric|min:0',
            'total_profit' => 'required|numeric',
            'total_items_sold' => 'required|integer|min:0',
            'total_items_purchased' => 'nullable|integer|min:0',
            'total_purchase_cost' => 'nullable|numeric|min:0',
            'unique_items_count' => 'required|integer|min:0',
        ]);

        $report = ProfitReport::create($data);
        return response()->json($report, 201);
    }

    public function calculateProfit(Request $request)
    {
        // Increase execution time and memory for large datasets
        set_time_limit(120); // 2 minutes
        ini_set('memory_limit', '512M');
        
        try {
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');
            
            // Validate dates
            if ($startDate && $endDate && $startDate > $endDate) {
                return response()->json([
                    'error' => 'Start date must be before end date',
                    'item_profits' => [],
                    'summary' => [
                        'total_revenue' => 0,
                        'total_cost' => 0,
                        'total_purchase_cost' => 0,
                        'total_profit' => 0,
                        'total_items_sold' => 0,
                        'total_items_purchased' => 0,
                        'unique_items_count' => 0,
                        'profit_margin_percent' => 0,
                    ],
                ], 400);
            }

            // Use optimized queries with joins instead of eager loading all relationships
            // This is much faster for large datasets
            
            // Get sales items with product info in one optimized query
            // Use whereBetween for better index usage instead of whereDate
            $salesItemsQuery = DB::table('sale_items')
                ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
                ->leftJoin('products', 'sale_items.product_id', '=', 'products.id')
                ->select(
                    'sale_items.product_id',
                    'sale_items.name as item_name',
                    'sale_items.quantity',
                    'sale_items.price as selling_price',
                    'products.name as product_name',
                    'products.category',
                    'products.cost_price'
                )
                ->whereNotNull('sale_items.product_id')
                ->where('sale_items.quantity', '>', 0)
                ->where('sale_items.price', '>', 0);
            
            if ($startDate) {
                $salesItemsQuery->where('sales.date', '>=', $startDate);
            }
            if ($endDate) {
                $salesItemsQuery->where('sales.date', '<=', $endDate);
            }

            $salesItems = $salesItemsQuery->get();

            // Get purchase items with product info in one optimized query
            // Include ALL purchases regardless of status - they are costs
            $purchaseItemsQuery = DB::table('supplier_order_items')
                ->join('supplier_orders', 'supplier_order_items.supplier_order_id', '=', 'supplier_orders.id')
                ->leftJoin('products', 'supplier_order_items.product_id', '=', 'products.id')
                ->select(
                    'supplier_order_items.product_id',
                    'supplier_order_items.quantity',
                    'supplier_order_items.price as purchase_price',
                    'products.name as product_name',
                    'products.category',
                    'supplier_orders.date as order_date'
                )
                ->whereNotNull('supplier_order_items.product_id')
                ->where('supplier_order_items.quantity', '>', 0)
                ->where('supplier_order_items.price', '>', 0);
            
            if ($startDate) {
                $purchaseItemsQuery->where('supplier_orders.date', '>=', $startDate);
            }
            if ($endDate) {
                $purchaseItemsQuery->where('supplier_orders.date', '<=', $endDate);
            }

            $purchaseItems = $purchaseItemsQuery->get();

        // Aggregate profit data by product
        $itemProfits = [];
        $totalRevenue = 0;
        $totalCost = 0;
        $totalPurchaseCost = 0;
        $totalItemsSold = 0;
        $totalItemsPurchased = 0;
        $uniqueItems = [];

        // Process sales items (already fetched efficiently)
        foreach ($salesItems as $saleItem) {
            $productId = $saleItem->product_id ?? null;
            $sellingPrice = (float)($saleItem->selling_price ?? 0);
            $quantity = (int)($saleItem->quantity ?? 0);
            
            if (!$productId || $sellingPrice <= 0 || $quantity <= 0) {
                continue;
            }
            
            // Get cost price from product, default to 70% of selling price if not set
            $costPrice = ($saleItem->cost_price !== null) 
                ? (float)$saleItem->cost_price 
                : ($sellingPrice * 0.7);
            
            $revenue = $sellingPrice * $quantity;
            $cost = $costPrice * $quantity;
            $profit = $revenue - $cost;

            // Get product name - prefer from sale item, fallback to product, then to unknown
            $productName = $saleItem->item_name ?? $saleItem->product_name ?? 'Unknown Product';
            $category = $saleItem->category ?? 'Uncategorized';
            
            if (!isset($itemProfits[$productId])) {
                $itemProfits[$productId] = [
                    'product_id' => $productId,
                    'product_name' => $productName,
                    'category' => $category,
                    'quantity_sold' => 0,
                    'quantity_purchased' => 0,
                    'unit_selling_price' => $sellingPrice,
                    'unit_cost_price' => $costPrice,
                    'unit_purchase_price' => 0,
                    'total_revenue' => 0,
                    'total_cost' => 0,
                    'total_purchase_cost' => 0,
                    'total_profit' => 0,
                    'profit_margin_percent' => 0,
                ];
                $uniqueItems[] = $productId;
            }

            $itemProfits[$productId]['quantity_sold'] += $quantity;
            $itemProfits[$productId]['total_revenue'] += $revenue;
            $itemProfits[$productId]['total_cost'] += $cost;
            $itemProfits[$productId]['total_profit'] += $profit;
            
            $totalRevenue += $revenue;
            $totalCost += $cost;
            $totalItemsSold += $quantity;
        }

        // Process purchase items (already fetched efficiently)
        // This ensures ALL purchased items appear in the report for the selected month
        foreach ($purchaseItems as $purchaseItem) {
            $productId = $purchaseItem->product_id ?? null;
            $purchasePrice = (float)($purchaseItem->purchase_price ?? 0);
            $quantity = (int)($purchaseItem->quantity ?? 0);
            
            // Skip if missing required data
            if (!$productId || $purchasePrice <= 0 || $quantity <= 0) {
                continue;
            }
            
            $purchaseCost = $purchasePrice * $quantity;

            // Get product name - prefer from product, then to unknown
            $productName = $purchaseItem->product_name ?? 'Unknown Product';
            $productCategory = $purchaseItem->category ?? 'Uncategorized';

            // Initialize item if not exists (in case item was purchased but not sold)
            if (!isset($itemProfits[$productId])) {
                $itemProfits[$productId] = [
                    'product_id' => $productId,
                    'product_name' => $productName,
                    'category' => $productCategory,
                    'quantity_sold' => 0,
                    'quantity_purchased' => 0,
                    'unit_selling_price' => 0,
                    'unit_cost_price' => 0,
                    'unit_purchase_price' => $purchasePrice,
                    'total_revenue' => 0,
                    'total_cost' => 0,
                    'total_purchase_cost' => 0,
                    'total_profit' => 0,
                    'profit_margin_percent' => 0,
                ];
                if (!in_array($productId, $uniqueItems)) {
                    $uniqueItems[] = $productId;
                }
            }

            // Accumulate purchase data
            $itemProfits[$productId]['quantity_purchased'] += $quantity;
            $itemProfits[$productId]['total_purchase_cost'] += $purchaseCost;
            
            // Update unit purchase price - calculate weighted average if multiple purchases
            if ($itemProfits[$productId]['quantity_purchased'] > 0) {
                $itemProfits[$productId]['unit_purchase_price'] = 
                    $itemProfits[$productId]['total_purchase_cost'] / $itemProfits[$productId]['quantity_purchased'];
            } else {
                $itemProfits[$productId]['unit_purchase_price'] = $purchasePrice;
            }
            
            $totalPurchaseCost += $purchaseCost;
            $totalItemsPurchased += $quantity;
        }

        // Calculate profit margin for each item and include purchase costs in total cost
        // Use array_map for better performance
        $itemProfitsArray = [];
        foreach ($itemProfits as $productId => $item) {
            // Add purchase cost to total cost for profit calculation
            $item['total_cost'] += $item['total_purchase_cost'];
            
            // Recalculate profit after including purchase costs
            $item['total_profit'] = $item['total_revenue'] - $item['total_cost'];
            
            // Calculate profit margin
            if ($item['total_revenue'] > 0) {
                $item['profit_margin_percent'] = ($item['total_profit'] / $item['total_revenue']) * 100;
            } else if ($item['total_purchase_cost'] > 0) {
                // Item was purchased but not sold - show as negative margin
                $item['profit_margin_percent'] = -100;
            }
            
            $itemProfitsArray[] = $item;
        }

        // Add total purchase cost to overall total cost
        $totalCost += $totalPurchaseCost;

        // Sort by profit (descending) - only if we have items
        if (!empty($itemProfitsArray)) {
            usort($itemProfitsArray, function($a, $b) {
                return $b['total_profit'] <=> $a['total_profit'];
            });
        }

        $totalProfit = $totalRevenue - $totalCost;

        // Return response immediately
        return response()->json([
            'item_profits' => $itemProfitsArray,
            'summary' => [
                'total_revenue' => round($totalRevenue, 2),
                'total_cost' => round($totalCost, 2),
                'total_purchase_cost' => round($totalPurchaseCost, 2),
                'total_profit' => round($totalProfit, 2),
                'total_items_sold' => $totalItemsSold,
                'total_items_purchased' => $totalItemsPurchased,
                'unique_items_count' => count($uniqueItems),
                'profit_margin_percent' => $totalRevenue > 0 ? round(($totalProfit / $totalRevenue) * 100, 2) : 0,
            ],
            'date_range' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ]);
        } catch (\Exception $e) {
            \Log::error('Profit Report Calculation Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);
            
            return response()->json([
                'error' => 'Failed to calculate profit report',
                'message' => $e->getMessage(),
                'item_profits' => [],
                'summary' => [
                    'total_revenue' => 0,
                    'total_cost' => 0,
                    'total_purchase_cost' => 0,
                    'total_profit' => 0,
                    'total_items_sold' => 0,
                    'total_items_purchased' => 0,
                    'unique_items_count' => 0,
                    'profit_margin_percent' => 0,
                ],
                'date_range' => [
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                ], 
            ], 500);
        }
    }

    public function show($id)
    {
        $report = ProfitReport::findOrFail($id);
        return response()->json($report);
    }
}

