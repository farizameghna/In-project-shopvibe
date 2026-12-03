<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ShopVibeSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Vegetables',
                'slug' => 'vegetables',
                'description' => 'Fresh everyday vegetables.',
            ],
            [
                'name' => 'Fruits',
                'slug' => 'fruits',
                'description' => 'Fresh seasonal fruits.',
            ],
            [
                'name' => 'Dairy',
                'slug' => 'dairy',
                'description' => 'Milk and dairy products.',
            ],
            [
                'name' => 'Meat',
                'slug' => 'meat',
                'description' => 'Fresh meat and poultry.',
            ],
            [
                'name' => 'Bakery',
                'slug' => 'bakery',
                'description' => 'Fresh bakery products.',
            ],
            [
                'name' => 'Snacks',
                'slug' => 'snacks',
                'description' => 'Snacks and treats.',
            ],
        ];

        foreach ($categories as $data) {
            Category::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'is_active' => true,
                ]
            );
        }

        $products = [
            [
                'category' => 'vegetables',
                'name' => 'Fresh Potato',
                'sku' => 'SV-001',
                'price' => 35,
                'unit' => 'kg',
                'stock' => 100,
            ],
            [
                'category' => 'vegetables',
                'name' => 'Fresh Tomato',
                'sku' => 'SV-002',
                'price' => 50,
                'unit' => 'kg',
                'stock' => 80,
            ],
            [
                'category' => 'vegetables',
                'name' => 'Fresh Onion',
                'sku' => 'SV-003',
                'price' => 60,
                'unit' => 'kg',
                'stock' => 100,
            ],
            [
                'category' => 'vegetables',
                'name' => 'Fresh Carrot',
                'sku' => 'SV-004',
                'price' => 80,
                'unit' => 'kg',
                'stock' => 50,
            ],
            [
                'category' => 'fruits',
                'name' => 'Banana',
                'sku' => 'SV-005',
                'price' => 120,
                'unit' => 'dozen',
                'stock' => 60,
            ],
            [
                'category' => 'fruits',
                'name' => 'Fresh Apple',
                'sku' => 'SV-006',
                'price' => 220,
                'unit' => 'kg',
                'stock' => 40,
            ],
            [
                'category' => 'fruits',
                'name' => 'Orange',
                'sku' => 'SV-007',
                'price' => 180,
                'unit' => 'kg',
                'stock' => 50,
            ],
            [
                'category' => 'dairy',
                'name' => 'Fresh Milk',
                'sku' => 'SV-008',
                'price' => 90,
                'unit' => 'liter',
                'stock' => 50,
            ],
            [
                'category' => 'dairy',
                'name' => 'Farm Eggs',
                'sku' => 'SV-009',
                'price' => 140,
                'unit' => 'dozen',
                'stock' => 60,
            ],
            [
                'category' => 'meat',
                'name' => 'Chicken Breast',
                'sku' => 'SV-010',
                'price' => 320,
                'unit' => 'kg',
                'stock' => 40,
            ],
            [
                'category' => 'bakery',
                'name' => 'Fresh Bread',
                'sku' => 'SV-011',
                'price' => 70,
                'unit' => 'piece',
                'stock' => 30,
            ],
            [
                'category' => 'snacks',
                'name' => 'Potato Chips',
                'sku' => 'SV-012',
                'price' => 50,
                'unit' => 'pack',
                'stock' => 80,
            ],
        ];

        foreach ($products as $data) {
            $category = Category::where('slug', $data['category'])->firstOrFail();

            Product::updateOrCreate(
                ['sku' => $data['sku']],
                [
                    'category_id' => $category->id,
                    'name' => $data['name'],
                    'slug' => strtolower(
                        str_replace(' ', '-', $data['name'])
                    ),
                    'description' => 'Quality ' . $data['name']
                        . ' from ShopVibe.',
                    'price' => $data['price'],
                    'discount_price' => null,
                    'stock' => $data['stock'],
                    'unit' => $data['unit'],
                    'image' => null,
                    'is_active' => true,
                    'is_featured' => false,
                ]
            );
        }

        User::updateOrCreate(
            ['email' => 'admin@shopvibe.com'],
            [
                'name' => 'ShopVibe Admin',
                'password' => 'ChangeMe123!',
                'role' => 'admin',
                'phone' => '01700000000',
                'address' => 'ShopVibe Administration',
                'is_active' => true,
            ]
        );
    }
}