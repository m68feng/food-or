<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Pizza',    'pizza',    '🍕'],
            ['Burgers',  'burgers',  '🍔'],
            ['Noodles',  'noodles',  '🍜'],
            ['Desserts', 'desserts', '🍰'],
            ['Drinks',   'drinks',   '🥤'],
        ] as [$name, $slug, $icon]) {
            Category::create(['name' => $name, 'slug' => $slug, 'icon' => $icon]);
        }
    }
}
