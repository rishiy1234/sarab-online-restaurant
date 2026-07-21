<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use App\Models\Category;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'category_id' => Category::where('slug', 'burgers')->first()?->id,
                'name' => 'Classic Smash Burger',
                'slug' => 'classic-smash-burger',
                'description' => 'Double smashed patty, cheddar cheese, caramelized onions, house pickles and our legendary special sauce.',
                'price' => 14.99,
                'compare_at_price' => 18.99,
                'calories' => 620,
                'preparation_minutes' => 12,
                'is_vegetarian' => false,
                'is_spicy' => true,
                'is_featured' => true,
                'is_available' => true,
                'sort_order' => 1,
            ],
            [
                'category_id' => Category::where('slug', 'pizza')->first()?->id,
                'name' => 'Margherita Royale',
                'slug' => 'margherita-royale',
                'description' => 'San Marzano tomatoes, fresh buffalo mozzarella, fragrant basil leaves, drizzled with Italian truffle oil.',
                'price' => 19.99,
                'compare_at_price' => 24.99,
                'calories' => 480,
                'preparation_minutes' => 18,
                'is_vegetarian' => true,
                'is_spicy' => false,
                'is_featured' => false,
                'is_available' => true,
                'sort_order' => 2,
            ],
            [
                'category_id' => Category::where('slug', 'chicken')->first()?->id,
                'name' => 'Nashville Hot Chicken',
                'slug' => 'nashville-hot-chicken',
                'description' => 'Extra-crispy fried chicken tossed in our signature fiery Nashville spice blend, served with honey drizzle.',
                'price' => 12.99,
                'compare_at_price' => 16.99,
                'calories' => 710,
                'preparation_minutes' => 15,
                'is_vegetarian' => false,
                'is_spicy' => true,
                'is_featured' => false,
                'is_available' => true,
                'sort_order' => 3,
            ],
            [
                'category_id' => Category::where('slug', 'wraps')->first()?->id,
                'name' => 'Loaded Fajita Wrap',
                'slug' => 'loaded-fajita-wrap',
                'description' => 'Grilled peppers and onions, tender chicken strips, guacamole, pico de gallo, and sour cream wrapped in a warm flour tortilla.',
                'price' => 10.99,
                'compare_at_price' => null,
                'calories' => 520,
                'preparation_minutes' => 10,
                'is_vegetarian' => false,
                'is_spicy' => true,
                'is_featured' => true,
                'is_available' => true,
                'sort_order' => 4,
            ],
            [
                'category_id' => Category::where('slug', 'desserts')->first()?->id,
                'name' => 'Chocolate Lava Cake',
                'slug' => 'chocolate-lava-cake',
                'description' => 'Warm, decadent chocolate cake with a molten center, topped with vanilla ice cream and fresh berries.',
                'price' => 8.99,
                'compare_at_price' => 11.99,
                'calories' => 450,
                'preparation_minutes' => 8,
                'is_vegetarian' => true,
                'is_spicy' => false,
                'is_featured' => false,
                'is_available' => true,
                'sort_order' => 5,
            ],
            [
                'category_id' => Category::where('slug', 'pasta')->first()?->id,
                'name' => 'Seafood Linguine',
                'slug' => 'seafood-linguine',
                'description' => 'Fresh prawns, scallops, and clams tossed in white wine garlic sauce over tender linguine pasta.',
                'price' => 18.99,
                'compare_at_price' => 22.99,
                'calories' => 530,
                'preparation_minutes' => 20,
                'is_vegetarian' => false,
                'is_spicy' => false,
                'is_featured' => false,
                'is_available' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($items as $item) {
            if ($item['category_id']) {
                MenuItem::updateOrCreate(
                    ['name' => $item['name']],
                    $item
                );
            }
        }
    }
}
