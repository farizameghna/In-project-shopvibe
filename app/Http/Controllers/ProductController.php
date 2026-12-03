<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $productsQuery = Product::with('category')
            ->where('is_active', true);

        // Search products
        if ($request->filled('search')) {
            $search = trim($request->search);

            $productsQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        // Filter products by category slug
        if ($request->filled('category')) {
            $categorySlug = strtolower(trim($request->category));

            $category = Category::where('slug', $categorySlug)->first();

            if ($category) {
                $productsQuery->where('category_id', $category->id);
            } else {
                $productsQuery->whereRaw('1 = 0');
            }
        }

        // Sort products
        if ($request->input('sort') === 'low') {
            $productsQuery->orderByRaw('COALESCE(discount_price, price) ASC');
        } elseif ($request->input('sort') === 'high') {
            $productsQuery->orderByRaw('COALESCE(discount_price, price) DESC');
        } elseif ($request->input('sort') === 'name') {
            $productsQuery->orderBy('name');
        } else {
            $productsQuery->latest();
        }

        $products = $productsQuery->get();

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('pages.shop', compact('products', 'categories'));
    }

    public function show($id)
    {
        $product = Product::with('category')
            ->where('is_active', true)
            ->findOrFail($id);

        return view('pages.product', compact('product'));
    }
}
