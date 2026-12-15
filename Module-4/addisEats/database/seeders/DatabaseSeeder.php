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
            'name' => 'Admin',
            'role_id' => $adminRole->id,
        ]);

        // 3. Create a Customer User
        User::factory()->create([
            'name' => 'Customer',
            'role_id' => $customerRole->id,
        ]);

        // 4. Create an Owner user
        User::factory()->create([
            'name' => 'Owner',
            'role_id' => $ownerRole->id,
        ]);

        $owners = User::factory()->count(5)->create([
            'role_id' => $ownerRole->id,
        ]);

        // 5. Create one restaurant per owner, using the owner's ID
        $owners->each(function ($owner) {
            Restaurant::factory()->create([
                'user_id' => $owner->id,
            ]);
        });

        // 6. Seed dishes for each restaurant
        Restaurant::all()->each(function (Restaurant $restaurant) {
            Dish::factory()->count(5)->create([
                'restaurant_id' => $restaurant->id,
            ]);
        });
    }
}
