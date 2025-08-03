<?php

namespace App\Observers;

use App\Models\StockTransfer;
use Illuminate\Support\Facades\Log;
use App\Events\StockTransferStatusChanged;


class StockTransferObserver
{
    public function created(StockTransfer $transfer)
    {
        Log::info('Stock Transfer Created: ' . $transfer->id);
    }

    public function updated(StockTransfer $transfer)
    {
        if ($transfer->isDirty('status')) {
            Log::info("Transfer {$transfer->id} status changed to {$transfer->status}");
            event(new StockTransferStatusChanged($transfer));
        }
    }
}