<?php

namespace App\Actions\Dishes;

use App\Models\Dish;
use Illuminate\Support\Facades\DB;
class UpdateDishAction
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function execute(Dish $dish, array $data): Dish
    {
        return DB::transaction(function () use ($dish, $data) {
            $dish->update($data);

            // Multi-step persistence (audit logs, pivot syncs, etc.) goes here.

            return $dish->load('restaurant');
        });
    }
}
