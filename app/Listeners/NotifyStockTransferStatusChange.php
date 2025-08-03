<?php

namespace App\Listeners;

use App\Events\StockTransferStatusChanged;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class NotifyStockTransferStatusChange implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(StockTransferStatusChanged $event): void
    {
        Log::info('StockTransfer #' . $event->transfer->id . ' status changed to: ' . $event->transfer->status);
        // Send Notification or Email...
    }
}