<?php

namespace Database\Seeders;

use App\Models\FoodItem;
use Illuminate\Database\Seeder;

class FoodItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['pizza', 'Margherita Classic',       'Hand-tossed dough, San Marzano tomato sauce, fresh mozzarella and basil.', 9.99,  '🍕'],
            ['pizza', 'Pepperoni Feast',          'Loaded with double pepperoni, mozzarella and a hint of oregano.',          12.99, '🍕'],
            ['pizza', 'BBQ Chicken Ranch',        'Grilled chicken, smoky BBQ sauce, red onion and ranch drizzle.',           13.49, '🍕'],
            ['pizza', 'Veggie Supreme',           'Bell peppers, mushrooms, olives, onion and sweet corn on a thin crust.',   11.49, '🍕'],
            ['burgers', 'Classic Cheeseburger',   'Flame-grilled beef patty, cheddar, lettuce, tomato and secret sauce.',     7.49,  '🍔'],
            ['burgers', 'Double Smash Burger',    'Two smashed patties, double cheese, pickles and caramelized onion.',       9.99,  '🍔'],
            ['burgers', 'Crispy Chicken Burger',  'Buttermilk-fried chicken thigh, slaw, mayo and brioche bun.',              8.49,  '🍔'],
            ['burgers', 'Truffle Mushroom Burger','Beef patty, sautéed mushrooms, swiss cheese and truffle mayo.',            10.49, '🍔'],
            ['noodles', 'Chicken Ramen',          'Rich chicken broth, egg noodles, soft egg, corn and spring onion.',        10.49, '🍜'],
            ['noodles', 'Spicy Miso Ramen',       'Fiery miso broth, chili oil, ground pork and a soft-boiled egg.',          11.49, '🍜'],
            ['noodles', 'Beef Pad Thai',          'Wok-tossed rice noodles, beef, peanuts, bean sprouts and lime.',           11.99, '🍜'],
            ['noodles', 'Veggie Chow Mein',       'Stir-fried noodles with seasonal vegetables in soy-garlic sauce.',         9.49,  '🍜'],
            ['desserts', 'Chocolate Lava Cake',   'Warm molten chocolate center with a scoop of vanilla ice cream.',          5.99,  '🍰'],
            ['desserts', 'New York Cheesecake',   'Classic baked cheesecake with strawberry compote.',                        5.49,  '🍰'],
            ['desserts', 'Tiramisu Cup',          'Espresso-soaked ladyfingers layered with mascarpone cream.',               6.49,  '🍰'],
            ['drinks', 'Fresh Lemonade',          'Hand-squeezed lemons, mint leaves and crushed ice.',                       3.49,  '🥤'],
            ['drinks', 'Iced Caramel Latte',      'Double espresso, cold milk and house-made caramel syrup.',                 4.49,  '🥤'],
            ['drinks', 'Mango Smoothie',          'Fresh mango blended with yogurt and a touch of honey.',                    4.99,  '🥤'],
            ['drinks', 'Craft Cola',              'Ice-cold artisanal cola with real cane sugar.',                            1.99,  '🥤'],
        ];

        $categoryIds = \App\Models\Category::query()->pluck('id', 'slug');

        foreach ($items as [$slug, $name, $description, $price, $emoji]) {
            FoodItem::create([
                'category_id' => $categoryIds[$slug],
                'name'        => $name,
                'description' => $description,
                'price'       => $price,
                'image'       => $emoji,
                'is_available' => true,
            ]);
        }
    }
}
