<?php

namespace App\Actions\Restaurants;

use App\Models\Restaurant;
use Illuminate\Support\Facades\DB;

class CreateRestaurantAction
{
    public function execute(array $data): Restaurant
    {
        return DB::transaction(fn () => Restaurant::create($data)->load('dishes'));
    }
}