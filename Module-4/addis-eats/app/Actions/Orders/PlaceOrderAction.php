<?php

namespace App\Actions\Orders;

use App\Enum\OrderStatus;
use App\Exceptions\DomainConflictException;
use App\Models\Dish;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class PlaceOrderAction
{
    /**
     * @param  array{restaurant_id:int, delivery_area:string, items:array<int,array{dish_id:int,quantity:int}>}  $data
     */
    public function execute(int $userId, array $data): Order
    {
        return DB::transaction(function () use ($userId, $data) {
            $dishIds = array_column($data['items'], 'dish_id');

            $dishes = Dish::query()
                ->whereKey($dishIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($data['items'] as $item) {
                $dish = $dishes->get($item['dish_id']);

                if (! $dish || (int) $dish->restaurant_id !== (int) $data['restaurant_id']) {
                    throw new DomainConflictException(
                        'dish_restaurant_mismatch',
                        'All dishes must belong to the selected restaurant.',
                    );
                }
            }

            $total = 0;
            $lines = [];

            foreach ($data['items'] as $item) {
                $dish = $dishes->get($item['dish_id']);
                $lineTotal = (int) $dish->price_in_santim * (int) $item['quantity'];
                $total += $lineTotal;

                $lines[] = [
                    'dish_id'    => $dish->id,
                    'quantity'   => (int) $item['quantity'],
                    'unit_price' => (int) $dish->price_in_santim,
                    'line_total' => $lineTotal,
                ];
            }

            $order = Order::create([
                'user_id'       => $userId,
                'restaurant_id' => $data['restaurant_id'],
                'status'        => OrderStatus::Placed,
                'delivery_area' => $data['delivery_area'],
                'total_amount'  => $total,
            ]);

            $order->items()->createMany($lines);

            return $order->load('items', 'restaurant');
        }, attempts: 3);
    }
}