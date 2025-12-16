<?php

namespace App\Listeners;

use App\Events\ProductStockUpdated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class UpdateProductStock
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  \App\Events\ProductStockUpdated  $event
     * @return void
     */
    public function handle(ProductStockUpdated $event)
    {
        // This listener could be used to perform additional actions when stock is updated
        // For example, sending notifications for low stock items
        \Log::info('Product stock updated', ['updates' => $event->productUpdates]);
    }
}