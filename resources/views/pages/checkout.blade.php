
@extends('layouts.store')

@section('title', 'Checkout')
@section('page', 'checkout')

@section('content')
<section class="page-banner">
    <div class="container">
        <span class="eyebrow">ALMOST THERE</span>
        <h1>Checkout</h1>
    </div>
</section>

<section class="section container checkout-page">
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="cart-layout">
        <div>
            <h2>Delivery Information</h2>

            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="customer_name">Full name</label>
                    <input id="customer_name" name="customer_name" type="text"
                        value="{{ old('customer_name', auth()->user()->name ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label for="customer_phone">Phone number</label>
                    <input id="customer_phone" name="customer_phone" type="tel"
                        value="{{ old('customer_phone', auth()->user()->phone ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label for="delivery_address">Delivery address</label>
                    <textarea id="delivery_address" name="delivery_address" rows="4"
                        required>{{ old('delivery_address', auth()->user()->address ?? '') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="notes">Order notes (optional)</label>
                    <textarea id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>
                </div>

                <h3>Payment Method</h3>
                <p>Cash on Delivery</p>
                <p>Your payment will be collected when your order is delivered.</p>

                <button type="submit" class="btn btn-primary">
                    Place Order
                </button>
            </form>
        </div>

        <div class="cart-summary">
            <h2>Order Summary</h2>

            @php
                $subtotal = $cart->items->sum(function ($item) {
                    $price = $item->product->discount_price ?? $item->product->price;
                    return $price * $item->quantity;
                });
                $deliveryFee = 60;
            @endphp

            @foreach ($cart->items as $item)
                @php
                    $price = $item->product->discount_price ?? $item->product->price;
                @endphp
                <div class="summary-row">
                    <span>{{ $item->product->name }} × {{ $item->quantity }}</span>
                    <span>৳{{ number_format($price * $item->quantity, 2) }}</span>
                </div>
            @endforeach

            <div class="summary-row">
                <span>Subtotal</span>
                <span>৳{{ number_format($subtotal, 2) }}</span>
            </div>

            <div class="summary-row">
                <span>Delivery</span>
                <span>৳{{ number_format($deliveryFee, 2) }}</span>
            </div>

            <div class="summary-row total">
                <strong>Total</strong>
                <strong>৳{{ number_format($subtotal + $deliveryFee, 2) }}</strong>
            </div>
        </div>
    </div>
</section>
@endsection
