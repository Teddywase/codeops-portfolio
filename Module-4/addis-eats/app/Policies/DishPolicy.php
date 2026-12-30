<?php

namespace App\Policies;

use App\Enum\UserRole;
use App\Models\Dish;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DishPolicy
{
   public function create(User $user): bool
    {
        return $user->role === UserRole::Admin
            || $user->role === UserRole::RestaurantOwner;
    }

    public function update(User $user, Dish $dish): bool
    {
        if ($user->role === UserRole::Admin) {
            return true;
        }

        return $user->role === UserRole::RestaurantOwner
            && (int) $user->restaurant_id === (int) $dish->restaurant_id;
    }

    public function delete(User $user, Dish $dish): bool
    {
        return $this->update($user, $dish);
    }
}
