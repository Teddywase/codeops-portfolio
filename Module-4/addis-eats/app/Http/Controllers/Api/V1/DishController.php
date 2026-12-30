<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Dishes\CreateDishAction;
use App\Actions\Dishes\UpdateDishAction;
use App\Http\Requests\Api\V1\IndexDishRequest;
use App\Http\Requests\Api\V1\StoreDishRequest;
use App\Http\Requests\Api\V1\UpdateDishRequest;
use App\Models\Dish;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\DishResource;
use App\Queries\ListDishesQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class DishController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(IndexDishRequest $request, ListDishesQuery $query): AnonymousResourceCollection
    {
        return DishResource::collection($query->execute($request));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDishRequest $request, CreateDishAction $action): JsonResponse
    {
        Gate::authorize('create', Dish::class);
        $dish = $action->execute($request->validated());

        return response()->json([
            'message' => 'Dish created successfully.',
            'data' => new DishResource($dish),
        ], 201);
    }

    /**
     * Display the specified resource.
     */

    public function show(Dish $dish)
    {
        $dish->load('restaurant');
        return new DishResource($dish);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDishRequest $request, Dish $dish, UpdateDishAction $action): JsonResponse
    {
        Gate::authorize('update', $dish);
        
        $dish = $action->execute($dish, $request->validated());

        return response()->json([
            'message' => 'Dish updated successfully',
            'data' => new DishResource($dish),
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $dish = Dish::find($id);

        if (!$dish) {
            return response()->json(['message' => 'Dish not found'], 404);
        }

        $dish->delete();

        return response()->json(['message' => 'Dish deleted successfully']);
    }
}
