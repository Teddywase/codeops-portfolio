<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\IndexDishRequest;
use App\Models\Dish;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\DishResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DishController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(IndexDishRequest $request): JsonResponse
    {
        $dishes = Dish::query()
            ->with('restaurant')
            ->filter($request->filters())
            ->paginate($request->input('per_page', 15));

        return response()->json([
            'success' => true,
            'message' => 'Dishes retrieved successfully.',
            DishResource::collection($dishes),
        ], 200);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'restaurant_id' => 'required|exists:restaurants,id',
            'price_in_santim' => 'required|integer',
            'is_fasting' => 'boolean',
        ]);

        $dish = Dish::create($validated);
        return response()->json([
            'message' => 'Dish created successfully.',
            'data' => $dish,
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
    public function update(Request $request, $id)
    {
        $dish = Dish::find($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'restaurant_id' => 'sometimes|exists:restaurants,id',
            'price_in_santim' => 'sometimes|integer|min:0',
            'is_fasting' => 'sometimes|boolean',
        ]);

        $dish->update($validated);

        
        return response()->json([
            'message' => 'Dish updated successfully',
            'data' => $dish->fresh()
        ], 201);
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
