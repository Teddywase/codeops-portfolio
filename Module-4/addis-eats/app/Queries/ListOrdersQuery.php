<?php

namespace App\Queries;

use App\Http\Requests\Api\V1\IndexOrderRequest;
use App\Models\Order;
use App\Models\User;
use App\Support\ApiQuery;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ListOrdersQuery
{

    public function execute(IndexOrderRequest $request, User $user): LengthAwarePaginator
    {
        $query = Order::query()
            ->visibleTo($user)          // role-based row scoping
            ->with(['restaurant:id,name', 'user:id,name']);

        ApiQuery::applySort($query, $request, ['created_at', 'status', 'total'], '-created_at');

        return $query->paginate(ApiQuery::perPage($request));
    }
}