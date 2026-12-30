<?php

namespace App\Actions\Orders;

use App\Enum\OrderStatus;
use App\Exceptions\DomainConflictException;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class TransitionOrderStatusAction
{
    public function execute(Order $order, OrderStatus $next): Order
    {
        return DB::transaction(function () use ($order, $next) {
            $current = $order->status;

            if (! $current->canTransitionTo($next)) {
                throw new DomainConflictException(
                    'invalid_status_transition',
                    "Cannot transition from {$current->value} to {$next->value}.",
                );
            }

            $order->update(['status' => $next]);

            return $order->fresh();
        }, attempts: 3);
    }
}