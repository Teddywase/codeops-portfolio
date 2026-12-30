<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Payments\ConfirmPaymentAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    public function __invoke(Request $request, ConfirmPaymentAction $action): JsonResponse
    {
        $payload = $request->validate([
            'order_id'  => ['required', 'integer', 'exists:orders,id'],
            'gateway'   => ['required', 'string'],
            'reference' => ['required', 'string'],
            'amount'    => ['required', 'integer', 'min:0'],
        ]);

        $transaction = $action->execute($payload);

        return response()->json([
            'message' => 'Payment processed.',
            'data'    => [
                'reference' => $transaction->reference,
                'status'    => $transaction->status,
            ],
        ]);
    }
}
