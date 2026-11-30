<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\Restaurant;
use App\Models\Dish;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create the Roles
        $adminRole = Role::create(['name' => 'admin']);
        $customerRole = Role::create(['name' => 'customer']);
        $ownerRole = Role::create(['name' => 'owner']);

        // 2. Create an Admin User
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role_id' => $adminRole->id,
        ]);

        // 3. Create a Customer User
        User::factory()->create([
            'name' => 'Test Customer',
            'email' => 'customer@example.com',
            'role_id' => $customerRole->id,
        ]);

        Restaurant::factory()->count(5)->create();

        Restaurant::all()->each(function ($restaurant) {
            Dish::factory(5)->create([
                'restaurant_id' => $restaurant->id,
                'area' => $restaurant->area,
            ]);
        });
    }
}
