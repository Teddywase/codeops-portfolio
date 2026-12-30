<?php

namespace App\Actions\Payments;

use App\Events\PaymentConfirmed;
use App\Models\Order;
use App\Models\PaymentTransaction;
use Illuminate\Support\Facades\DB;

class ConfirmPaymentAction
{
    /**
     * @param  array{gateway:string, reference:string, amount:int, order_id:int}  $payload
     */
    public function execute(array $payload): PaymentTransaction
    {
        return DB::transaction(function () use ($payload) {
            $existing = PaymentTransaction::query()
                ->where('reference', $payload['reference'])
                ->lockForUpdate()
                ->first();

            if ($existing && $existing->status === 'paid') {
                return $existing; // idempotent early return
            }

            $order = Order::query()
                ->whereKey($payload['order_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $payload['amount'] !== (int) $order->total_amount) {
                abort(409, 'Payment amount does not match order total.');
            }

            $transaction = $existing ?? PaymentTransaction::create([
                'order_id'  => $order->id,
                'gateway'   => $payload['gateway'],
                'reference' => $payload['reference'],
                'amount'    => $payload['amount'],
                'status'    => 'pending',
            ]);

            $transaction->update([
                'status'       => 'paid',
                'processed_at' => now(),
            ]);

            DB::afterCommit(fn () => PaymentConfirmed::dispatch($transaction));

            return $transaction;
        }, attempts: 3);
    }
}