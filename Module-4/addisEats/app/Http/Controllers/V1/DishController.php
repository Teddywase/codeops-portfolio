<?php

namespace App\Http\Controllers\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\DishResource;
use App\Models\Dish;
use Illuminate\Http\Request;

class DishController extends Controller
{
    public function index(Request $request)
    {

        // return response()->json($result);
        $query = Dish::with('restaurant');
        // $dishes = Dish::all();
        // 2. Apply the Fasting Scope (if the parameter exists)
        if ($request->has('fasting')) {
            // We use $request->boolean() to safely convert "1", "true", "0", "false" to a boolean
            $query->fasting($request->boolean('fasting'));
        }

        // 3. Apply the Area Scope
        if ($request->has('area')) {
            $query->inArea($request->query('area'));
        }

        // 4. Apply the Max Price Scope
        if ($request->has('max_price')) {
            $query->maxPrice((int) $request->query('max_price'));
        }

        // 5. Paginate the results (15 per page) and return the Resource
        $dishes = $query->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'Dishes retrieved successfully.',
                DishResource::collection($dishes),
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'restaurant_id' => 'required|exists:restaurants,id',
            'price_in_santim' => 'required|integer',
            'is_fasting' => 'boolean',
            'area' => 'required|string',
        ]);

        $dish = Dish::create($validated);
        return response()->json($dish, 201);
    }

    public function show(Dish $dish)
    {
        $dish->load('restaurant');
        return new DishResource($dish);
    }

    public function update(Request $request, Dish $dish)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'restaurant_id' => 'sometimes|exists:restaurants,id',
            'price_in_santim' => 'sometimes|integer|min:0',
            'is_fasting' => 'sometimes|boolean',
            'area' => 'sometimes|string|max:255',
        ]);

        $dish->update($validated);

        return new DishResource($dish);
    }


    public function destroy(Dish $dish)
    {
        $dish->delete();

        // Standard REST practice for delete: 204 No Content
        return response()->noContent();
    }

}