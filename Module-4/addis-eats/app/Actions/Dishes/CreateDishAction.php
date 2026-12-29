<?php

namespace App\Actions\Dishes;

use App\Models\Dish;
use Illuminate\Support\Facades\DB;
class CreateDishAction
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function execute(array $data): Dish
    {
        return DB::transaction(function () use ($data) {
            $dish = Dish::create($data);

            // Multi-step persistence (audit logs, pivot syncs, etc.) goes here.
            // Example: AuditLog::record('dish.created', $dish);

            return $dish->load('restaurant');
        });
    }
}
