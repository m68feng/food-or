<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the FoodHub demo data.
     */
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            FoodItemSeeder::class,
            AdminUserSeeder::class,
        ]);
    }
}
