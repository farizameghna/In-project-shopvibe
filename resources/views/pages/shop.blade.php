
@extends('layouts.store')

@section('title', 'Shop')
@section('page', 'shop')

@section('content')

<section class="page-banner">
    <div class="container">
        <span class="eyebrow">EXPLORE SHOPVIBE</span>
        <h1>Shop groceries</h1>
        <p>Discover fresh products for every day.</p>
    </div>
</section>

<section class="section container">

    <!-- Search, Category Filters and Sorting -->
    <form method="GET" action="{{ route('shop') }}">

        <div class="shop-toolbar">

            <div class="category-filters">

                <a href="{{ route('shop', ['search' => request('search'), 'sort' => request('sort')]) }}"
                   class="{{ !request('category') ? 'active' : '' }}">
                    All
                </a>

                @foreach($categories as $category)

                    <a href="{{ route('shop', [
                        'category' => $category->slug,
                        'search' => request('search'),
                        'sort' => request('sort')
                    ]) }}"
                       class="{{ request('category') == $category->slug ? 'active' : '' }}">
                        {{ $category->name }}
                    </a>

                @endforeach

            </div>

            <select name="sort"
                    id="sort-products"
                    onchange="this.form.submit()">

                <option value="default" {{ request('sort', 'default') == 'default' ? 'selected' : '' }}>
                    Sort: Recommended
                </option>

                <option value="low" {{ request('sort') == 'low' ? 'selected' : '' }}>
                    Price: Low to High
                </option>

                <option value="high" {{ request('sort') == 'high' ? 'selected' : '' }}>
                    Price: High to Low
                </option>

                <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>
                    Name: A-Z
                </option>

            </select>

        </div>

        <div class="shop-search">

            <input
                type="search"
                name="search"
                id="shop-search"
                placeholder="Search products..."
                value="{{ request('search') }}"
            >

            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif

            <button type="submit" class="btn btn-primary">
                Search
            </button>

        </div>

    </form>

    <!-- Success and Error Messages -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <!-- Product Count -->
    <p class="muted">
        {{ $products->count() }}
        {{ $products->count() == 1 ? 'product' : 'products' }}
        found
    </p>

    <!-- Product Grid -->
    <div class="product-grid" id="laravel-shop-products">

        @forelse($products as $product)

            @php
                $productImages = [

                    // VEGETABLES
                    'potato' => 'https://images.unsplash.com/photo-1518977676601-b53f82aba655?w=600&auto=format&fit=crop&q=80',
                    'tomato' => 'https://images.unsplash.com/photo-1546094096-0df4bcaaa337?w=600&auto=format&fit=crop&q=80',
                    'onion' => 'https://images.unsplash.com/photo-1508747703725-719777637510?w=600&auto=format&fit=crop&q=80',
                    'carrot' => 'https://images.unsplash.com/photo-1445282768818-728615cc910a?w=600&auto=format&fit=crop&q=80',
                    'cucumber' => 'https://images.unsplash.com/photo-1604977042946-1eecc30f269e?w=600&auto=format&fit=crop&q=80',
                    'broccoli' => 'https://images.unsplash.com/photo-1459411621453-7b03977f4bfc?w=600&auto=format&fit=crop&q=80',
                    'spinach' => 'https://images.unsplash.com/photo-1576045057995-568f588f82fb?w=600&auto=format&fit=crop&q=80',
                    'cabbage' => 'https://images.unsplash.com/photo-1594282486552-05b4d80fbb9f?w=600&auto=format&fit=crop&q=80',
                    'chilli' => 'https://images.unsplash.com/photo-1588252303782-cb80119abd6d?w=600&auto=format&fit=crop&q=80',
                    'capsicum' => 'https://images.unsplash.com/photo-1563565375-f3fdfdbefa83?w=600&auto=format&fit=crop&q=80',
                    'radish' => 'https://images.unsplash.com/photo-1598170845058-32b9d6a5da37?w=600&auto=format&fit=crop&q=80',
                    'beans' => 'https://images.unsplash.com/photo-1567375698348-5d9d5ae99de0?w=600&auto=format&fit=crop&q=80',
                    'pumpkin' => 'https://images.unsplash.com/photo-1506917728037-b6af01a7d403?w=600&auto=format&fit=crop&q=80',

                    // FRUITS
                    'lemon' => asset('images/products/lemon.jpg'),
                    'apple' => 'https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?w=600&auto=format&fit=crop&q=80',
                    'banana' => 'https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?w=600&auto=format&fit=crop&q=80',
                    'orange' => 'https://images.unsplash.com/photo-1547514701-42782101795e?w=600&auto=format&fit=crop&q=80',
                    'mango' => 'https://images.unsplash.com/photo-1553279768-865429fa0078?w=600&auto=format&fit=crop&q=80',
                    'grape' => 'https://images.unsplash.com/photo-1537640538966-79f369143f8f?w=600&auto=format&fit=crop&q=80',
                    'watermelon' => 'https://images.unsplash.com/photo-1563114773-84221bd62daa?w=600&auto=format&fit=crop&q=80',
                    'pineapple' => 'https://images.unsplash.com/photo-1550258987-190a2d41a8ba?w=600&auto=format&fit=crop&q=80',
                    'papaya' => 'https://images.unsplash.com/photo-1517282009859-f000ec3b26fe?w=600&auto=format&fit=crop&q=80',
                    'guava' => 'https://images.unsplash.com/photo-1536511132770-e5058c7e8c46?w=600&auto=format&fit=crop&q=80',

                    // DAIRY AND EGGS
                    'milk' => 'https://images.unsplash.com/photo-1563636619-e9143da7973b?w=600&auto=format&fit=crop&q=80',
                    'cheese' => 'https://images.unsplash.com/photo-1486297678162-eb2a19b0a32d?w=600&auto=format&fit=crop&q=80',
                    'butter' => 'https://images.unsplash.com/photo-1589985270826-4b7bb135bc9d?w=600&auto=format&fit=crop&q=80',
                    'yogurt' => 'https://images.unsplash.com/photo-1488477181946-6428a0291777?w=600&auto=format&fit=crop&q=80',
                    'egg' => 'https://images.unsplash.com/photo-1506976785307-8732e854ad03?w=600&auto=format&fit=crop&q=80',
                    'cream' => 'https://images.unsplash.com/photo-1550583724-b2692b85b150?w=600&auto=format&fit=crop&q=80',

                    // MEAT AND FISH
                    'chicken' => 'https://images.unsplash.com/photo-1604503468506-a8da13d82791?w=600&auto=format&fit=crop&q=80',
                    'beef' => 'https://images.unsplash.com/photo-1607623814075-e51df1bdc82f?w=600&auto=format&fit=crop&q=80',
                    'fish' => 'https://images.unsplash.com/photo-1510130387422-82bed34b37e9?w=600&auto=format&fit=crop&q=80',
                    'mutton' => 'https://images.unsplash.com/photo-1603048297172-c92544798d5a?w=600&auto=format&fit=crop&q=80',

                    // BAKERY
                    'sandwich bread' => asset('images/products/sandwich-bread.jpg'),
                    'white bread' => asset('images/products/white-bread.jpg'),
                    'burger buns' => asset('images/products/burger-buns.jpg'),
                    'vanilla cake' => asset('images/products/vanilla-cake.jpg'),
                    'bread' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=600&auto=format&fit=crop&q=80',
                    'bun' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=600&auto=format&fit=crop&q=80',
                    'cake' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=600&auto=format&fit=crop&q=80',
                    'biscuit' => 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?w=600&auto=format&fit=crop&q=80',
                    'cookie' => 'https://loremflickr.com/600/600/chocolate,cookies?lock=104',
                    'croissant' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=600&auto=format&fit=crop&q=80',

                    // SNACKS
                    'chips' => asset('images/products/potato-chips.jpg'),
                    'chocolate' => 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?auto=format&fit=crop&w=600&h=600&q=80',
                    'nuts' => 'https://images.unsplash.com/photo-1508061253366-f7da158b6d46?w=600&auto=format&fit=crop&q=80',
                    'popcorn' => 'https://images.unsplash.com/photo-1578849278619-e73505e9610f?w=600&auto=format&fit=crop&q=80',
                    'snack' => 'https://images.unsplash.com/photo-1621939514649-280e2aa2f1cd?w=600&auto=format&fit=crop&q=80',

                    // HOUSEHOLD PRODUCTS
                    'dishwashing sponge' => asset('images/products/dishwashing-sponge.jpg'),
                    'dishwashing liquid' => asset('images/products/dishwashing-liquid.jpg'),
                    'laundry detergent' => asset('images/products/laundry-detergent.jpg'),
                    'facial tissue' => asset('images/products/facial-tissue.jpg'),
                    'paper towel' => asset('images/products/paper-towel.jpg'),
                    'liquid handwash' => asset('images/products/liquid-handwash.jpg'),
                    'toothpaste' => asset('images/products/toothpaste.jpg'),

                    'floor cleaner' => 'https://images.unsplash.com/photo-1563453392212-326f5e854473?w=600&auto=format&fit=crop&q=80',
                    'toilet cleaner' => 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?w=600&auto=format&fit=crop&q=80',
                    'tissue' => 'https://images.unsplash.com/photo-1583947215259-38e31be8751f?w=600&auto=format&fit=crop&q=80',
                    'garbage bag' => 'https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?auto=format&fit=crop&w=600&h=600&q=80',
                    'handwash' => 'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?w=600&auto=format&fit=crop&q=80',
                    'soap' => 'https://images.unsplash.com/photo-1600857544200-b2f666a9a2ec?w=600&auto=format&fit=crop&q=80',
                    'sponge' => 'https://images.unsplash.com/photo-1583947215259-38e31be8751f?w=600&auto=format&fit=crop&q=80',
                    'room freshener' => 'https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?w=600&auto=format&fit=crop&q=80',
                ];

                $productName = strtolower($product->name);

if ($localImage = \App\Support\ProductImage::local($product->name)) {
    $imageUrl = $localImage;
} else {
    $imageUrl = $product->image
        ? asset('storage/' . $product->image)
        : null;
}

                if (!$imageUrl) {
                    $productName = strtolower($product->name);
                    $keywords = array_keys($productImages);

                    usort($keywords, function ($a, $b) {
                        return strlen($b) <=> strlen($a);
                    });

                    foreach ($keywords as $keyword) {
                        if (str_contains($productName, $keyword)) {
                            $imageUrl = $productImages[$keyword];
                            break;
                        }
                    }
                }
            @endphp

            <article class="product-card">

                <!-- Product Image -->
                <a href="{{ route('product', $product->id) }}"
                   class="product-image-link">

                    @if($imageUrl)

                        <img
                            src="{{ $imageUrl }}"
                            alt="{{ $product->name }}"
                            loading="lazy"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                        >

                        <div class="product-image-placeholder" style="display:none;">
                            <span>🛒</span>
                            <strong>{{ $product->name }}</strong>
                        </div>

                    @else

                        <div class="product-image-placeholder">
                            <span>🛒</span>
                            <strong>{{ $product->name }}</strong>
                        </div>

                    @endif

                </a>

                <!-- Product Details -->
                <div class="product-card-content">

                    <span class="eyebrow">
                        {{ $product->category->name ?? 'General' }}
                    </span>

                    <h3>
                        <a href="{{ route('product', $product->id) }}">
                            {{ $product->name }}
                        </a>
                    </h3>

                    <p class="product-price">

                        ৳{{ number_format($product->discount_price ?? $product->price, 2) }}

                        @if($product->discount_price)
                            <del>৳{{ number_format($product->price, 2) }}</del>
                        @endif

                        <span>/ {{ $product->unit }}</span>

                    </p>

                    <!-- Stock Status -->
                    <p class="muted">

                        @if($product->stock > 0)
                            <span class="stock-available">In stock</span>
                        @else
                            <span class="stock-unavailable">Out of stock</span>
                        @endif

                    </p>

                    <!-- Add to Cart -->
                    @if($product->stock > 0)

                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf

                            <input type="hidden"
                                   name="product_id"
                                   value="{{ $product->id }}">

                            <input type="hidden"
                                   name="quantity"
                                   value="1">

                            <button type="submit" class="btn btn-primary">
                                + Add to Cart
                            </button>
                        </form>

                    @else

                        <button type="button" class="btn btn-primary" disabled>
                            Out of Stock
                        </button>

                    @endif

                </div>

            </article>

        @empty

            <div class="empty-products">
                <h3>No products found</h3>
                <p>Try a different search or category.</p>

                <a href="{{ route('shop') }}" class="btn btn-primary">
                    View All Products
                </a>
            </div>

        @endforelse

    </div>

</section>

@endsection
