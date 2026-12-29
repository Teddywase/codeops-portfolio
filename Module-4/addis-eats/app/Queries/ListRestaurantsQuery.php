<?php

namespace App\Queries;

use App\Http\Requests\Api\V1\IndexRestaurantRequest;
use App\Models\Restaurant;
use App\Support\ApiQuery;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ListRestaurantsQuery
{
    private const ALLOWED_SORTS = ['name', 'area', 'created_at', 'updated_at'];
    private const DEFAULT_SORT  = '-created_at';

    public function execute(IndexRestaurantRequest $request): LengthAwarePaginator
    {
        $query = Restaurant::query()->with('dishes');

        ApiQuery::applySort($query, $request, self::ALLOWED_SORTS, self::DEFAULT_SORT);

        return $query->paginate(ApiQuery::perPage($request, default: 10));
    }
}