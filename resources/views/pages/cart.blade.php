
@extends('layouts.store')

@section('title', 'Shopping Cart')
@section('page', 'cart')

@section('content')
<section class="page-banner">
    <div class="container">
        <span class="eyebrow">YOUR SHOPPING BAG</span>
        <h1>Shopping cart</h1>
    </div>
</section>

<section class="section container">

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($cart->items->isEmpty())
        <div class="empty-cart">
            <h2>Your cart is empty</h2>
            <p>Looks like you haven't added anything to your cart yet.</p>
            <a href="{{ route('shop') }}" class="btn btn-primary">Continue Shopping</a>
        </div>
    @else
        <div class="cart-layout">
            <div class="cart-items">

                @foreach ($cart->items as $item)
                    <div class="cart-item">
                        <div class="cart-item-image">
                            <img
                                src="{{ \App\Support\ProductImage::local($item->product->name) ?? ($item->product->image ? asset('storage/' . $item->product->image) : 'https://placehold.co/120x120?text=Product') }}"
                                alt="{{ $item->product->name }}"
                                onerror="this.src='https://placehold.co/120x120?text=Product'"
                            >
                        </div>

                        <div class="cart-item-details">
                            <h3>{{ $item->product->name }}</h3>
                            <p>৳{{ number_format($item->product->price, 2) }}</p>

                            <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                @csrf
                                @method('PATCH')

                                <label for="quantity-{{ $item->id }}">Quantity:</label>

                                <input
                                    type="number"
                                    id="quantity-{{ $item->id }}"
                                    name="quantity"
                                    value="{{ $item->quantity }}"
                                    min="1"
                                    max="{{ $item->product->stock }}"
                                    required
                                >

                                <button type="submit" class="btn btn-secondary">
                                    Update
                                </button>
                            </form>

                            <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger">
                                    Remove
                                </button>
                            </form>
                        </div>

                        <div class="cart-item-subtotal">
                            ৳{{ number_format($item->product->price * $item->quantity, 2) }}
                        </div>
                    </div>
                @endforeach

            </div>

            <div class="cart-summary">
                <h2>Order Summary</h2>

                @php
                    $subtotal = $cart->items->sum(
                        fn ($item) => $item->product->price * $item->quantity
                    );
                @endphp

                <div class="summary-row">
                    <span>Subtotal</span>
                    <span>৳{{ number_format($subtotal, 2) }}</span>
                </div>

                <div class="summary-row">
                    <span>Delivery</span>
                    <span>Calculated at checkout</span>
                </div>

                <div class="summary-row total">
                    <strong>Total</strong>
                    <strong>৳{{ number_format($subtotal, 2) }}</strong>
                </div>

                <a href="{{ route('checkout') }}" class="btn btn-primary">
                    Proceed to Checkout
                </a>

                <a href="{{ route('shop') }}" class="continue-shopping">
                    Continue Shopping
                </a>
            </div>
        </div>
    @endif

</section>
@endsection
