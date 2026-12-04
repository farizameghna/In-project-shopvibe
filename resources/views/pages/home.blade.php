
@extends('layouts.store')

@section('title', 'Home')
@section('page', 'home')

@section('content')

{{-- HERO SECTION --}}
<section class="hero">
    <div class="container hero-inner">
        <div class="hero-content">
            <span class="eyebrow">YOUR DAILY DOSE OF FRESHNESS</span>

            <h1>Good food.<br>Good mood.<br><em>Good life.</em></h1>

            <p>
                Discover fresh groceries, delicious essentials
                and everyday favorites, all in one place.
            </p>

            <div class="hero-buttons">
                <a href="{{ route('shop') }}" class="btn btn-primary">Shop Now →</a>
                <a href="{{ route('shop') }}#categories" class="btn btn-outline">Explore Categories</a>
            </div>

            <div class="hero-trust">
                <span>✓ Fresh products</span>
                <span>✓ Quality checked</span>
                <span>✓ Easy shopping</span>
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-circle">
                <img
                    src="https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=900&q=85"
                    alt="Fresh colorful vegetables"
                >
            </div>

            <div class="hero-floating-card">
                <span>🥬</span>
                <div>
                    <strong>Fresh every day</strong>
                    <small>Quality you can trust</small>
                </div>
            </div>
        </div>
    </div>
</section>


{{-- BENEFITS SECTION --}}
<section class="benefits-section">
    <div class="container benefit-grid">

        <div class="benefit">
            <span>🚚</span>
            <div>
                <strong>Fast Delivery</strong>
                <small>Convenient doorstep delivery</small>
            </div>
        </div>

        <div class="benefit">
            <span>🥬</span>
            <div>
                <strong>Fresh Products</strong>
                <small>Quality checked groceries</small>
            </div>
        </div>

        <div class="benefit">
            <span>💳</span>
            <div>
                <strong>Easy Shopping</strong>
                <small>Simple shopping experience</small>
            </div>
        </div>

        <div class="benefit">
            <span>💚</span>
            <div>
                <strong>Great Value</strong>
                <small>Everyday affordable prices</small>
            </div>
        </div>

    </div>
</section>


{{-- CATEGORY SECTION --}}
<section class="section container" id="categories">
    <div class="section-heading">
        <div>
            <span class="eyebrow">EXPLORE OUR STORE</span>
            <h2>Shop by category</h2>
        </div>

        <a href="{{ route('shop') }}" class="text-link">View all →</a>
    </div>

    <div class="category-grid">

        <a href="{{ route('shop', ['category' => 'vegetables']) }}" class="category-card">
            <img
                src="https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=500&q=80"
                alt="Vegetables"
            >
            <h3>Vegetables</h3>
            <span>Fresh daily</span>
        </a>

        <a href="{{ route('shop', ['category' => 'fruits']) }}" class="category-card">
            <img
                src="https://images.unsplash.com/photo-1619566636858-adf3ef46400b?auto=format&fit=crop&w=500&q=80"
                alt="Fruits"
            >
            <h3>Fruits</h3>
            <span>Nature's goodness</span>
        </a>

        <a href="{{ route('shop', ['category' => 'dairy']) }}" class="category-card">
            <img
                src="https://images.unsplash.com/photo-1628088062854-d1870b4553da?auto=format&fit=crop&w=500&q=80"
                alt="Dairy"
            >
            <h3>Dairy</h3>
            <span>Everyday essentials</span>
        </a>

        <a href="{{ route('shop', ['category' => 'meat']) }}" class="category-card">
            <img
                src="https://images.unsplash.com/photo-1607623814075-e51df1bdc82f?auto=format&fit=crop&w=500&q=80"
                alt="Meat"
            >
            <h3>Meat</h3>
            <span>Protein essentials</span>
        </a>

        <a href="{{ route('shop', ['category' => 'bakery']) }}" class="category-card">
            <img
                src="https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=500&q=80"
                alt="Bakery"
            >
            <h3>Bakery</h3>
            <span>Freshly baked</span>
        </a>

        <a href="{{ route('shop', ['category' => 'snacks']) }}" class="category-card">
            <img
                src="{{ asset('images/products/potato-chips.jpg') }}"
                alt="Potato Chips"
            >
            <h3>Snacks</h3>
            <span>Little treats</span>
        </a>

    </div>
</section>


{{-- PROMOTIONAL SECTION --}}
<section class="promo-section">
    <div class="container promo-inner">
        <div>
            <span class="eyebrow">SHOP SMARTER</span>

            <h2>
                Everyday essentials.<br>
                Better shopping.
            </h2>

            <p>Discover our handpicked grocery favorites.</p>

            <a href="{{ route('shop') }}" class="btn btn-white">
                Explore the shop →
            </a>
        </div>

        <div class="promo-decoration">✦</div>
    </div>
</section>


{{-- FEATURED PRODUCTS SECTION --}}
<section class="section container">
    <div class="section-heading">
        <div>
            <span class="eyebrow">OUR FAVORITES</span>
            <h2>Featured products</h2>
        </div>

        <a href="{{ route('shop') }}" class="text-link">Shop all →</a>
    </div>

    <div class="product-grid" id="laravel-featured-products">

        @forelse($featuredProducts as $product)

            @php
                // Map each featured product to its image file.
                $featuredImages = [
                    'Fresh Tomato' => 'fresh-tomato.jpg',
                    'Banana' => 'banana.jpg',
                    'Fresh Milk' => 'fresh-milk.jpg',
                    'Chicken Breast' => 'chicken-breast.jpg',
                    'Fresh Apple' => 'fresh-apple.jpg',
                    'Orange' => 'orange.jpg',
                    'Potato Chips' => 'potato-chips.jpg',
                    'Fresh Bread' => 'white-bread.jpg',
                ];

                // Use the mapped image, or fall back to the database image.
                $imageFile = $featuredImages[$product->name] ?? null;

                if (!$imageFile && ($localUrl = \App\Support\ProductImage::local($product->name))) {
                    $imageFile = basename($localUrl);
                }

                $imageFile = $imageFile ?? $product->image;

                // Verify that the image exists in the public folder.
                $imagePath = $imageFile
                    ? public_path('images/products/' . $imageFile)
                    : null;

                $imageExists = $imagePath && file_exists($imagePath);

                $remoteUrl = $imageExists ? null : \App\Support\ProductImage::remote($product->name);
            @endphp

            <article class="product-card">

                {{-- PRODUCT IMAGE --}}
                <a
                    href="{{ route('product', $product->id) }}"
                    class="featured-product-image"
                >

                    @if($imageExists)

                        <img
                            src="{{ asset('images/products/' . $imageFile) }}"
                            alt="{{ $product->name }}"
                            loading="lazy"
                        >

                    @elseif($remoteUrl)

                        <img
                            src="{{ $remoteUrl }}"
                            alt="{{ $product->name }}"
                            loading="lazy"
                        >

                    @else

                        <div class="product-image-placeholder">
                            {{ $product->name }}
                        </div>

                    @endif

                </a>

                {{-- PRODUCT INFORMATION --}}
                <div class="product-card-content">

                    <span class="eyebrow">
                        {{ $product->category->name ?? 'General' }}
                    </span>

                    <h3>
                        <a href="{{ route('product', $product->id) }}">
                            {{ $product->name }}
                        </a>
                    </h3>

                    <p>
                        ৳{{ number_format($product->discount_price ?? $product->price, 2) }}

                        @if($product->discount_price)
                            <del>
                                ৳{{ number_format($product->price, 2) }}
                            </del>
                        @endif
                    </p>

                    <p class="muted">
                        {{ $product->stock > 0 ? 'In stock' : 'Out of stock' }}
                    </p>

                </div>

            </article>

        @empty

            <p>No featured products available yet.</p>

        @endforelse

    </div>
</section>


{{-- NEWSLETTER SECTION --}}
<section class="newsletter-section">
    <div class="container newsletter-inner">

        <div>
            <h2>Stay fresh with ShopVibe</h2>
            <p>Get special offers and grocery inspiration.</p>
        </div>

        <form
            class="newsletter-form"
            onsubmit="event.preventDefault(); alert('Thank you for subscribing! This is a demo.');"
        >
            <input
                type="email"
                required
                placeholder="Enter your email"
            >

            <button class="btn btn-primary">
                Subscribe
            </button>
        </form>

    </div>
</section>

@endsection
