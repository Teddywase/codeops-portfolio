<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyPaymentWebhookSignature
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $secret = config('services.telebirr.webhook_secret');
        $signature = $request->header('X-Webhook-Signature');

        if (!$secret || !$signature || !hash_equals($secret, $signature)) {
            return response()->json([
                'error' => ['code' => 'invalid_signature', 'message' => 'Invalid webhook signature.'],
            ], 401);
        }

        return $next($request);
    }
}
