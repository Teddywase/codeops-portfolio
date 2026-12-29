<?php

namespace App\Queries;

use App\Http\Requests\Api\V1\IndexDishRequest;
use App\Models\Dish;
use App\Support\ApiQuery;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ListDishesQuery
{
    private const ALLOWED_SORTS = ['name', 'price_in_santim', 'is_fasting', 'created_at', 'updated_at'];
    private const DEFAULT_SORT  = '-created_at';

    public function execute(IndexDishRequest $request): LengthAwarePaginator
    {
        $query = Dish::query()
            ->with('restaurant:id,name,phone')
            ->filter($request->filters());

        ApiQuery::applySort($query, $request, self::ALLOWED_SORTS, self::DEFAULT_SORT);

        return $query->paginate(ApiQuery::perPage($request));
    }
}