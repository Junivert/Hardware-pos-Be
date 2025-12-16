<?php

namespace App\Http\Controllers;

use App\Models\Settings;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class SettingsController extends Controller
{
    /**
     * Format settings response
     */
    private function formatSettingsResponse($user, $settings): array
    {
        return [
            'admin' => [
                'name' => $user->name,
                'email' => $user->username,
            ],
            'store' => [
                'name' => $settings->store_name ?? 'ABC Construction Hardware',
                'address' => $settings->store_address ?? '123 Builder Street, Construction City',
                'phone' => $settings->store_phone ?? '+1234567890',
                'email' => $settings->store_email ?? 'store@hardwarestore.com',
                'logo' => $settings->store_logo ?? '',
            ],
            'inventory' => [
                'autoGenerateSKU' => $settings->auto_generate_sku ?? true,
                'trackSerialNumbers' => $settings->track_serial_numbers ?? false,
                'enableBatchTracking' => $settings->enable_batch_tracking ?? true,
                'defaultLowStockThreshold' => $settings->default_low_stock_threshold ?? 10,
            ],
            'units' => $settings->units ?? [
                'primary' => ['Pieces', 'Bags', 'Load', 'Truck'],
                'volume' => ['Cubic Meter', 'Cubic Yard'],
                'weight' => ['Kg', 'Ton', 'Lbs']
            ],
            'tax' => [
                'defaultRate' => floatval($settings->default_tax_rate ?? 12),
                'includeTaxInPrice' => $settings->include_tax_in_price ?? false,
                'taxLabel' => $settings->tax_label ?? 'VAT',
            ],
            'receipt' => [
                'header' => $settings->receipt_header ?? 'Thank you for your business',
                'footer' => $settings->receipt_footer ?? 'All sales are final',
                'showLogo' => $settings->show_logo_on_receipt ?? true,
                'printDuplicates' => $settings->print_duplicate_receipts ?? false,
            ],
            'notifications' => [
                'lowStock' => $settings->low_stock_alerts ?? true,
                'dailyReport' => $settings->daily_report ?? true,
                'backupReminder' => $settings->backup_reminder ?? true,
            ],
            'security' => [
                'requirePinForVoid' => $settings->require_pin_for_void ?? true,
                'sessionTimeout' => $settings->session_timeout ?? 30,
                'enableActivityLog' => $settings->enable_activity_log ?? true,
            ],
            'pos' => [
                'quickSaleMode' => $settings->quick_sale_mode ?? false,
                'autoPrintReceipt' => $settings->auto_print_receipt ?? true,
                'confirmBeforeDelete' => $settings->confirm_before_delete ?? true,
            ],
        ];
    }

    /**
     * Get settings for the authenticated user
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        
        $settings = Settings::where('user_id', $user->id)->first();
        
        if (!$settings) {
            // Create default settings if none exist
            $settings = Settings::create([
                'user_id' => $user->id,
                'units' => [
                    'primary' => ['Pieces', 'Bags', 'Load', 'Truck'],
                    'volume' => ['Cubic Meter', 'Cubic Yard'],
                    'weight' => ['Kg', 'Ton', 'Lbs']
                ]
            ]);
        }
        
        return response()->json($this->formatSettingsResponse($user, $settings));
    }

    /**
     * Update settings for the authenticated user
     */
    public function update(Request $request): JsonResponse
    {
        $user = $request->user();
        
        $settings = Settings::where('user_id', $user->id)->first();
        
        if (!$settings) {
            $settings = Settings::create(['user_id' => $user->id]);
        }
        
        $data = $request->all();
        
        // Update store information
        if (isset($data['store'])) {
            $settings->store_name = $data['store']['name'] ?? $settings->store_name;
            $settings->store_address = $data['store']['address'] ?? $settings->store_address;
            $settings->store_phone = $data['store']['phone'] ?? $settings->store_phone;
            $settings->store_email = $data['store']['email'] ?? $settings->store_email;
            $settings->store_logo = $data['store']['logo'] ?? $settings->store_logo;
        }
        
        // Update inventory settings
        if (isset($data['inventory'])) {
            $settings->auto_generate_sku = $data['inventory']['autoGenerateSKU'] ?? $settings->auto_generate_sku;
            $settings->track_serial_numbers = $data['inventory']['trackSerialNumbers'] ?? $settings->track_serial_numbers;
            $settings->enable_batch_tracking = $data['inventory']['enableBatchTracking'] ?? $settings->enable_batch_tracking;
            $settings->default_low_stock_threshold = $data['inventory']['defaultLowStockThreshold'] ?? $settings->default_low_stock_threshold;
        }
        
        // Update units
        if (isset($data['units'])) {
            $settings->units = $data['units'];
        }
        
        // Update tax settings
        if (isset($data['tax'])) {
            $settings->default_tax_rate = $data['tax']['defaultRate'] ?? $settings->default_tax_rate;
            $settings->include_tax_in_price = $data['tax']['includeTaxInPrice'] ?? $settings->include_tax_in_price;
            $settings->tax_label = $data['tax']['taxLabel'] ?? $settings->tax_label;
        }
        
        // Update receipt settings
        if (isset($data['receipt'])) {
            $settings->receipt_header = $data['receipt']['header'] ?? $settings->receipt_header;
            $settings->receipt_footer = $data['receipt']['footer'] ?? $settings->receipt_footer;
            $settings->show_logo_on_receipt = $data['receipt']['showLogo'] ?? $settings->show_logo_on_receipt;
            $settings->print_duplicate_receipts = $data['receipt']['printDuplicates'] ?? $settings->print_duplicate_receipts;
        }
        
        // Update notifications
        if (isset($data['notifications'])) {
            $settings->low_stock_alerts = $data['notifications']['lowStock'] ?? $settings->low_stock_alerts;
            $settings->daily_report = $data['notifications']['dailyReport'] ?? $settings->daily_report;
            $settings->backup_reminder = $data['notifications']['backupReminder'] ?? $settings->backup_reminder;
        }
        
        // Update security settings
        if (isset($data['security'])) {
            $settings->require_pin_for_void = $data['security']['requirePinForVoid'] ?? $settings->require_pin_for_void;
            $settings->session_timeout = $data['security']['sessionTimeout'] ?? $settings->session_timeout;
            $settings->enable_activity_log = $data['security']['enableActivityLog'] ?? $settings->enable_activity_log;
        }
        
        // Update POS settings
        if (isset($data['pos'])) {
            $settings->quick_sale_mode = $data['pos']['quickSaleMode'] ?? $settings->quick_sale_mode;
            $settings->auto_print_receipt = $data['pos']['autoPrintReceipt'] ?? $settings->auto_print_receipt;
            $settings->confirm_before_delete = $data['pos']['confirmBeforeDelete'] ?? $settings->confirm_before_delete;
        }
        
        // Update admin name if provided
        if (isset($data['admin']['name'])) {
            $user->name = $data['admin']['name'];
            $user->save();
        }
        
        $settings->save();
        
        // Refresh user data
        $user->refresh();
        
        return response()->json([
            'message' => 'Settings updated successfully',
            'settings' => $this->formatSettingsResponse($user, $settings)
        ]);
    }

    /**
     * Change password for the authenticated user
     */
    public function changePassword(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'currentPassword' => 'required|string',
            'newPassword' => 'required|string|min:6',
            'confirmPassword' => 'required|string|same:newPassword',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();

        // Verify current password
        if (!Hash::check($request->currentPassword, $user->password)) {
            return response()->json([
                'message' => 'Current password is incorrect'
            ], 400);
        }

        // Update password
        $user->password = Hash::make($request->newPassword);
        $user->save();

        return response()->json([
            'message' => 'Password changed successfully'
        ]);
    }

    /**
     * Change username for the authenticated user
     */
    public function changeUsername(Request $request): JsonResponse
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'newUsername' => [
                'required',
                'string',
                'min:3',
                'max:255',
                'unique:users,username,' . $user->id, // Exclude current user from uniqueness check
            ],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Check if the new username is the same as current (no change needed)
        if (strtolower(trim($request->newUsername)) === strtolower(trim($user->username))) {
            return response()->json([
                'message' => 'New username is the same as current username',
                'user' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'name' => $user->name,
                ]
            ], 400);
        }

        // Update username
        $user->username = trim($request->newUsername);
        $user->save();

        return response()->json([
            'message' => 'Username changed successfully',
            'user' => [
                'id' => $user->id,
                'username' => $user->username,
                'name' => $user->name,
            ]
        ]);
    }
}
