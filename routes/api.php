<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SupplierOrderController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ProfitReportController;

Route::post('/login', [LoginController::class, 'login']);

// Logout endpoint for API
Route::middleware('auth:sanctum')->post('/logout', function (\Illuminate\Http\Request $request) {
    // Revoke the token that was used to authenticate the current request
    $request->user()->currentAccessToken()->delete();
    
    return response()->json([
        'message' => 'Logged out successfully'
    ]);
});

// CSRF token endpoint - returns the CSRF token value
Route::get('/csrf-token', function (\Illuminate\Http\Request $request) {
    return response()->json([
        'csrf_token' => csrf_token()
    ]);
});

// One-time user creation endpoint (remove after creating user)
// Access: GET http://127.0.0.1:8000/api/create-default-user
Route::get('/create-default-user', function () {
    try {
        $username = 'admin';
        $password = 'admin123';
        
        // Check if user already exists
        $existingUser = \App\Models\User::where('username', $username)->first();
        if ($existingUser) {
            return response()->json([
                'success' => false,
                'message' => 'User already exists!',
                'username' => $username,
                'password' => $password,
                'note' => 'You can use these credentials to login'
            ]);
        }
        
        // Create the user
        $user = \App\Models\User::create([
            'username' => $username,
            'name' => 'Administrator',
            'email' => 'admin@hardwarepos.com',
            'password' => \Illuminate\Support\Facades\Hash::make($password),
            'role' => 'admin',
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'User created successfully!',
            'credentials' => [
                'username' => $username,
                'password' => $password,
                'role' => 'admin'
            ],
            'note' => 'Please save these credentials. You can remove this route after logging in.'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error creating user: ' . $e->getMessage()
        ], 500);
    }
});
Route::apiResource('products', ProductController::class);
Route::get('/products/categories', [ProductController::class, 'categories'])->withoutMiddleware(['auth:sanctum']);
Route::apiResource('suppliers', SupplierController::class)->only([
	'index', 'store', 'update', 'destroy',
]);

Route::get('/supplier-orders', [SupplierOrderController::class, 'index']);
Route::post('/supplier-orders', [SupplierOrderController::class, 'store']);
Route::put('/supplier-orders/{supplierOrder}/status', [SupplierOrderController::class, 'updateStatus']);

Route::get('/sales', [SaleController::class, 'index']);
Route::post('/sales', [SaleController::class, 'store']);

// Profit Reports routes
Route::get('/profit-reports', [ProfitReportController::class, 'index']);
Route::post('/profit-reports', [ProfitReportController::class, 'store']);
Route::get('/profit-reports/{id}', [ProfitReportController::class, 'show']);
Route::post('/profit-reports/calculate', [ProfitReportController::class, 'calculateProfit']);
Route::get('/profit-reports/test-purchases', function(\Illuminate\Http\Request $request) {
    $startDate = $request->input('start_date');
    $endDate = $request->input('end_date');
    
    $query = \Illuminate\Support\Facades\DB::table('supplier_order_items')
        ->join('supplier_orders', 'supplier_order_items.supplier_order_id', '=', 'supplier_orders.id')
        ->leftJoin('products', 'supplier_order_items.product_id', '=', 'products.id')
        ->select(
            'supplier_order_items.product_id',
            'supplier_order_items.quantity',
            'supplier_order_items.price as purchase_price',
            'products.name as product_name',
            'supplier_orders.date as order_date'
        );
    
    if ($startDate) {
        $query->whereDate('supplier_orders.date', '>=', $startDate);
    }
    if ($endDate) {
        $query->whereDate('supplier_orders.date', '<=', $endDate);
    }
    
    $purchases = $query->get();
    
    return response()->json([
        'count' => $purchases->count(),
        'purchases' => $purchases->take(10),
        'date_range' => ['start' => $startDate, 'end' => $endDate]
    ]);
});

// Temporary debug route to list users (only available when APP_DEBUG=true)
if (env('APP_DEBUG')) {
	Route::get('/_debug/users', function () {
		return \App\Models\User::select('id', 'name', 'email')->get();
	});
}

// Protected route to return the authenticated user (uses Sanctum token)
Route::middleware('auth:sanctum')->get('/user', function (\Illuminate\Http\Request $request) {
	return $request->user();
});

// Settings routes (protected)
Route::middleware('auth:sanctum')->group(function () {
	Route::get('/settings', [SettingsController::class, 'index']);
	Route::put('/settings', [SettingsController::class, 'update']);
	Route::post('/settings/change-password', [SettingsController::class, 'changePassword']);
	Route::post('/settings/change-username', [SettingsController::class, 'changeUsername']);
});