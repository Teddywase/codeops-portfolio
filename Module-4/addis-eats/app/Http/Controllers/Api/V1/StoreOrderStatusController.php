<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Orders\TransitionOrderStatusAction;
use App\Enum\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\UpdateOrderStatusRequest;
use App\Http\Resources\Api\V1\OrderResource;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class StoreOrderStatusController extends Controller
{
    public function __invoke(UpdateOrderStatusRequest $request, Order $order, TransitionOrderStatusAction $action,
    ): JsonResponse {
        Gate::authorize('updateStatus', $order);

        $order = $action->execute($order, OrderStatus::from($request->validated('status')));

        return response()->json([
            'message' => 'Order status updated.',
            'data' => new OrderResource($order),
        ]);
    }
}
