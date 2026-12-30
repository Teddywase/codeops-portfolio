<?php

namespace App\Policies;

use App\Enum\UserRole;
use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        if ($user->role === UserRole::Admin) {
            return true;
        }

        // Customer who placed the order
        if ((int) $order->user_id === (int) $user->id) {
            return true;
        }

        // Owning restaurant owner
        if ($user->role === UserRole::RestaurantOwner && $order->restaurant_id !== null) {
            return (int) $user->restaurant_id === (int) $order->restaurant_id;
        }

        return false;
    }

    public function updateStatus(User $user, Order $order): bool
    {
        if ($user->role === UserRole::Admin) {
            return true;
        }

        return $user->role === UserRole::RestaurantOwner
            && $order->restaurant_id !== null
            && (int) $user->restaurant_id === (int) $order->restaurant_id;
    }
}