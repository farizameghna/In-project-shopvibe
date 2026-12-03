<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Product;

class ShopVibeProductsSeeder extends Seeder
{
    public function run(): void
    {
        // Create categories if they do not already exist.
        $categories = [
            'vegetables' => 'Vegetables',
            'fruits' => 'Fruits',
            'dairy' => 'Dairy',
            'bakery' => 'Bakery',
            'household' => 'Household',
        ];

        foreach ($categories as $slug => $name) {
            Category::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'is_active' => true,
                ]
            );
        }

        // Product list:
        // name, SKU, category, price, stock, unit
        $products = [
            // VEGETABLES
            ['Fresh Cucumber', 'SV-VEG-013', 'vegetables', 45, 100, 'kg'],
            ['Green Cabbage', 'SV-VEG-014', 'vegetables', 40, 80, 'piece'],
            
            
            ['Green Chilli', 'SV-VEG-017', 'vegetables', 100, 60, 'kg'],
            ['Fresh Spinach', 'SV-VEG-018', 'vegetables', 30, 50, 'bundle'],
            ['Green Capsicum', 'SV-VEG-019', 'vegetables', 120, 40, 'kg'],
            ['Fresh Radish', 'SV-VEG-020', 'vegetables', 40, 60, 'kg'],
            ['Green Beans', 'SV-VEG-021', 'vegetables', 70, 50, 'kg'],
            ['Fresh Pumpkin', 'SV-VEG-022', 'vegetables', 45, 60, 'kg'],

            // FRUITS
            ['Fresh Apple', 'SV-FRU-013', 'fruits', 280, 60, 'kg'],
            ['Fresh Banana', 'SV-FRU-014', 'fruits', 100, 100, 'dozen'],
            ['Fresh Orange', 'SV-FRU-015', 'fruits', 220, 60, 'kg'],
            ['Sweet Mango', 'SV-FRU-016', 'fruits', 180, 80, 'kg'],
            ['Fresh Grapes', 'SV-FRU-017', 'fruits', 350, 40, 'kg'],
            ['Red Watermelon', 'SV-FRU-018', 'fruits', 55, 50, 'kg'],
            ['Fresh Pineapple', 'SV-FRU-019', 'fruits', 60, 50, 'piece'],
            ['Ripe Papaya', 'SV-FRU-020', 'fruits', 70, 50, 'kg'],
            ['Fresh Guava', 'SV-FRU-021', 'fruits', 90, 60, 'kg'],
            ['Fresh Lemon', 'SV-FRU-022', 'fruits', 80, 70, 'dozen'],

            // DAIRY
            ['Fresh Milk', 'SV-DAI-013', 'dairy', 90, 100, 'liter'],
            ['Salted Butter', 'SV-DAI-014', 'dairy', 180, 50, 'pack'],
            ['Cheddar Cheese', 'SV-DAI-015', 'dairy', 350, 40, 'pack'],
            ['Plain Yogurt', 'SV-DAI-016', 'dairy', 120, 60, 'cup'],
            ['Fresh Cream', 'SV-DAI-017', 'dairy', 160, 40, 'pack'],
            ['Farm Fresh Eggs', 'SV-DAI-018', 'dairy', 150, 80, 'dozen'],

            // BAKERY
            ['White Bread', 'SV-BAK-013', 'bakery', 60, 60, 'loaf'],
            ['Brown Bread', 'SV-BAK-014', 'bakery', 75, 50, 'loaf'],
            ['Sandwich Bread', 'SV-BAK-015', 'bakery', 85, 50, 'loaf'],
            ['Fresh Burger Buns', 'SV-BAK-016', 'bakery', 70, 40, 'pack'],
            ['Butter Croissant', 'SV-BAK-017', 'bakery', 90, 35, 'piece'],
            ['Chocolate Cookies', 'SV-BAK-018', 'bakery', 120, 50, 'pack'],
            ['Vanilla Cake', 'SV-BAK-019', 'bakery', 450, 20, 'piece'],

            // HOUSEHOLD
            ['Dishwashing Liquid', 'SV-HOU-001', 'household', 120, 60, 'bottle'],
            ['Laundry Detergent', 'SV-HOU-002', 'household', 180, 60, 'pack'],
            ['Floor Cleaner', 'SV-HOU-003', 'household', 160, 40, 'bottle'],
            ['Toilet Cleaner', 'SV-HOU-004', 'household', 140, 40, 'bottle'],
            ['Facial Tissue Box', 'SV-HOU-005', 'household', 80, 80, 'box'],
            ['Paper Towels', 'SV-HOU-006', 'household', 100, 50, 'pack'],
            ['Garbage Bags', 'SV-HOU-007', 'household', 90, 50, 'pack'],
            ['Liquid Handwash', 'SV-HOU-008', 'household', 110, 60, 'bottle'],
            ['Bathing Soap', 'SV-HOU-009', 'household', 55, 100, 'piece'],
            ['Toothpaste', 'SV-HOU-010', 'household', 130, 60, 'tube'],
            ['Dishwashing Sponge', 'SV-HOU-011', 'household', 40, 80, 'piece'],
            ['Room Freshener', 'SV-HOU-012', 'household', 220, 35, 'bottle'],
        ];

        foreach ($products as $item) {
            [$name, $sku, $categorySlug, $price, $stock, $unit] = $item;

            $category = Category::where('slug', $categorySlug)->firstOrFail();

            $productSlug = Str::slug($name);

            // Find by SKU first, then by slug.
            $product = Product::where('sku', $sku)->first();

            if (!$product) {
                $product = Product::where('slug', $productSlug)->first();
            }

            if (!$product) {
                $product = new Product();
            }

            // Explicitly assign all product fields.
            $product->forceFill([
                'category_id' => $category->id,
                'name' => $name,
                'slug' => $productSlug,
                'sku' => $sku,
                'description' => $name . ' - quality product available at ShopVibe.',
                'price' => $price,
                'discount_price' => null,
                'stock' => $stock,
                'unit' => $unit,
                'image' => null,
                'is_active' => true,
                'is_featured' => false,
            ]);

            $product->save();
        }

        $this->command->info('ShopVibe products added successfully!');
    }
}
