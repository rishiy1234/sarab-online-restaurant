<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Burgers',  'slug' => 'burgers',  'sort_order' => 1],
            ['name' => 'Pizza',    'slug' => 'pizza',    'sort_order' => 2],
            ['name' => 'Chicken',  'slug' => 'chicken',  'sort_order' => 3],
            ['name' => 'Wraps',    'slug' => 'wraps',    'sort_order' => 4],
            ['name' => 'Desserts', 'slug' => 'desserts', 'sort_order' => 5],
            ['name' => 'Pasta',    'slug' => 'pasta',    'sort_order' => 6],
        ];

        foreach ($categories as $cat) {
            Category::updateOrCreate(
                ['slug' => $cat['slug']],
                array_merge($cat, ['is_active' => true])
            );
        }
    }
}
