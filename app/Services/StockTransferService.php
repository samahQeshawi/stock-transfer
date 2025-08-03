<?php

namespace App\Services;
use App\Models\StockTransfer;
use App\Models\StockTransferProduct;
use App\Events\StockTransferCreated;
use Illuminate\Auth\Access\AuthorizationException;


class StockTransferService
{

    public function create(array $data): StockTransfer
    {
        
        $transfer = StockTransfer::create([
          'delivery_integration_id' => $data['delivery_integration_id'] ?? null,
          'warehouse_from_id' => $data['warehouse_from_id'],
          'warehouse_to_id' => $data['warehouse_to_id'],
          'notes' => $data['notes'] ?? null,
          'created_by' => auth()->id(),
        ]);

        foreach ($data['products'] as $product) {

            $transfer->products()->create($product);
        
        }
        event(new StockTransferCreated($transfer));
        return $transfer;
    }


    public function changeStatus(StockTransfer $transfer, string $newStatus): void
    {
        $user = auth()->user();
        $current = $transfer->status;

        $allowed = [
            'new' => ['preparing' => 'sending'],
            'preparing' => ['ready' => 'sending'],
            'ready' => ['shipping' => 'sending'],
            'shipping' => ['received' => 'shipping'],
            'received' => ['completed' => 'receiving'],
            'new' => ['cancelled' => 'sending'],
            'preparing' => ['cancelled' => 'sending'],
            'ready' => ['cancelled' => 'sending'],
            'shipping' => ['returning' => 'receiving'],
            'received' => ['returning' => 'receiving'],
            'completed' => ['returning' => 'receiving'],
        ];

        $userRole = $user->role; // تأكد أن المستخدم يحتوي role

        $validRoles = [
            'sending' => ['sending-warehouse'],
            'receiving' => ['receiving-warehouse'],
            'shipping' => ['shipping-integration'],
        ];

        $nextStep = $allowed[$current][$newStatus] ?? null;
        if (! $nextStep || ! in_array($userRole, $validRoles[$nextStep] ?? [])) {
            throw new AuthorizationException("You are not authorized to change status from $current to $newStatus");
        }

        $transfer->update(['status' => $newStatus]);
    }

    public function cancelOrReturn(StockTransfer $transfer, string $action): void
    {
        $user = auth()->user();
        $current = $transfer->status;
        $role = $user->role;

        if ($action === 'cancel') {
            if (!in_array($current, ['new', 'preparing', 'ready']) || $role !== 'sending-warehouse') {
                throw new AuthorizationException("Only sending warehouse can cancel when status is new/preparing/ready");
            }
            $transfer->update(['status' => 'cancelled']);
        }

        if ($action === 'return') {
            if (!in_array($current, ['shipping', 'received', 'completed']) || $role !== 'receiving-warehouse') {
                throw new AuthorizationException("Only receiving warehouse can return when status is shipping/received/completed");
            }
            $transfer->update(['status' => 'returning']);
        }
    }

}

