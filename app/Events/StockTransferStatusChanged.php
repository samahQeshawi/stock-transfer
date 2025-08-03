<?php

namespace App\Events;

use App\Models\StockTransfer;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StockTransferStatusChanged
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public StockTransfer $transfer;

    public function __construct(StockTransfer $transfer)
    {
        $this->transfer = $transfer;
    }
}