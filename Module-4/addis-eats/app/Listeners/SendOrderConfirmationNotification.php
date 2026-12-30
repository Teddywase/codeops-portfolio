<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendOrderConfirmationNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public int $tries = 3;

    public array $backoff = [10, 60];

    public function handle(OrderPlaced $event): void
    {
        // Placeholder for real notification (SMS/email/push).
        Log::info('Order confirmation sent', [
            'order_id' => $event->order->id,
        ]);
    }

    public function failed(OrderPlaced $event, Throwable $exception): void
    {
        Log::error('Order confirmation failed', [
            'order_id'  => $event->order->id,
            'exception' => $exception->getMessage(),
        ]);
    }
}