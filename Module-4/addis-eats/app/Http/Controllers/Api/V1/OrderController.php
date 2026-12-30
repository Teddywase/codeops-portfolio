<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Orders\PlaceOrderAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\IndexOrderRequest;
use App\Http\Requests\Api\V1\StoreOrderRequest;
use App\Http\Requests\Api\V1\UpdateOrderStatusRequest;
use App\Http\Resources\Api\V1\OrderResource;
use App\Models\Order;
use App\Queries\ListOrdersQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;


class OrderController extends Controller
{
    public function index(IndexOrderRequest $request, ListOrdersQuery $query): AnonymousResourceCollection
    {
        return OrderResource::collection($query->execute($request, $request->user()));
    }

    public function show(Order $order): OrderResource
    {
        Gate::authorize('view', $order);

        return new OrderResource($order->load(['restaurant:id,name', 'user:id,name']));
    }

    public function status(Order $order): JsonResponse
    {
        Gate::authorize('view', $order);

        return response()->json(['status' => $order->status]);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): JsonResponse
    {
        Gate::authorize('updateStatus', $order);

        $order->update(['status' => $request->validated('status')]);

        return response()->json(['message' => 'Order status updated', 'data' => $order->fresh()]);
    }

    public function store(StoreOrderRequest $request, PlaceOrderAction $action): JsonResponse
    {
        $order = $action->execute($request->user()->id, $request->validated());

        return response()->json([
            'message' => 'Order placed successfully.',
            'data' => new OrderResource($order),
        ], 201);
    }
}
