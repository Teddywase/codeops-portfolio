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

        // $query = Dish::with('restaurant');

        // if ($request->has('fasting')) {
        //     $query->where('is_fasting', $request->boolean('fasting'));
        // }

        // if ($request->has('area')) {
        //     $query->where('area', $request->area);
        // }

        // $dishes = $query->paginate(15);

        // return DishResource::collection($dishes);

        // Get all dishes
        // Get all dishes
        $dishes = Dish::all();

        // Choose Collection method (defaults to 'all')
        $method = $request->query('method', 'all');

        // Get the current page from the URL (e.g., ?page=2)
        $page = $request->query('page', 1);

        // Match expression
        $result = match ($method) {
            'all' => $dishes,

            'filter' => $dishes->filter(fn($dish) => $dish->price_in_santim < 40000)->values(),

            'map' => $dishes->map(fn($dish) => [
                'name' => $dish->name,
                'price' => $dish->price_in_santim,
                'new_price' => $dish->price_in_santim * 1.10
            ])->values(),

            'pluck' => $dishes->pluck('name'),

            'sum' => ['total' => $dishes->sum('price_in_santim')],

            'sort' => $dishes->sortBy('price_in_santim')->values(),

            'group' => $dishes->groupBy('restaurant_id'),

            'first' => $dishes->first(),

            'contains' => ['has_tibs' => $dishes->contains('name', 'Tibs')],

            'each' => (function () use ($dishes) {
                    $result = [];
                    $dishes->each(fn($dish) => $result[] = $dish->name);
                    return $result;
                })(),

            default => ['message' => 'Invalid collection method', 'status' => 400],
        };

        // Handle the invalid method error
        if (isset($result['status']) && $result['status'] === 400) {
            return response()->json($result, 400);
        }

        if ($result instanceof \Illuminate\Support\Collection) {
            $result = $result->forPage($page, 10)->values();
        }

        return response()->json($result);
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

}