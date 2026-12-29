<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Restaurants\CreateRestaurantAction;
use App\Actions\Restaurants\UpdateRestaurantAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\IndexRestaurantRequest;
use App\Http\Requests\Api\V1\StoreRestaurantRequest;
use App\Http\Requests\Api\V1\UpdateRestaurantRequest;
use App\Http\Resources\Api\V1\RestaurantResource;
use App\Models\Restaurant;
use App\Queries\ListRestaurantsQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class RestaurantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(IndexRestaurantRequest $request, ListRestaurantsQuery $query): AnonymousResourceCollection
    {
        return RestaurantResource::collection($query->execute($request));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRestaurantRequest $request, CreateRestaurantAction $action): JsonResponse
    {
        $restaurant = $action->execute($request->validated());

        return response()->json([
            'message' => 'Restaurant created successfully',
            'data'    => new RestaurantResource($restaurant),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Restaurant $restaurant): RestaurantResource
    {
        return new RestaurantResource($restaurant->load('dishes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRestaurantRequest $request, Restaurant $restaurant, UpdateRestaurantAction $action): JsonResponse
    {
        $restaurant = $action->execute($restaurant, $request->validated());

        return response()->json([
            'message' => 'Restaurant updated successfully',
            'data'    => new RestaurantResource($restaurant),
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    //     public function destroy(Restaurant $restaurant): JsonResponse
//     {
//         $restaurant->delete();

    //         return response()->json(null, 204);
//     }

    public function destroy($id)
    {
        $restaurant = Restaurant::find($id);

        if (!$restaurant) {
            return response()->json(['message' => 'Restaurant not found'], 404);
        }

        $restaurant->delete();

        return response()->json(['message' => 'Restaurant deleted successfully']);
    }

}
