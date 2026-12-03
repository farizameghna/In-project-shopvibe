
@extends('layouts.store')

@section('title', 'Order Confirmation')
@section('page', 'order-confirmation')

@section('content')
<section class="page-banner">
    <div class="container">
        <span class="eyebrow">THANK YOU FOR SHOPPING WITH US</span>
        <h1>Order Confirmed!</h1>
    </div>
</section>

<section class="section container">
    <div class="cart-summary">
        <h2>Your order has been received.</h2>
        <p>Order number: <strong>{{ $order->order_number }}</strong></p>
        <p>Status: <strong>{{ ucfirst($order->status) }}</strong></p>
        <p>Payment: Cash on Delivery</p>

        <hr>

        @foreach ($order->items as $item)
            <div class="summary-row">
                <span>{{ $item->product_name }} × {{ $item->quantity }}</span>
                <span>৳{{ number_format($item->line_total, 2) }}</span>
            </div>
        @endforeach

        <div class="summary-row">
            <span>Subtotal</span>
            <span>৳{{ number_format($order->subtotal, 2) }}</span>
        </div>

        <div class="summary-row">
            <span>Delivery</span>
            <span>৳{{ number_format($order->delivery_fee, 2) }}</span>
        </div>

        <div class="summary-row total">
            <strong>Total</strong>
            <strong>৳{{ number_format($order->total, 2) }}</strong>
        </div>

        <p><strong>Delivery address:</strong> {{ $order->delivery_address }}</p>
        <p><strong>Contact:</strong> {{ $order->customer_phone }}</p>

        <a href="{{ route('shop') }}" class="btn btn-primary">Continue Shopping</a>
        @auth
            <a href="{{ route('orders') }}" class="btn btn-secondary">My Orders</a>
        @endauth
    </div>
</section>
@endsection
