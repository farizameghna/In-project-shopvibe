
@extends('layouts.store')

@section('title', 'My Orders')
@section('page', 'orders')

@section('content')
<section class="page-banner">
    <div class="container">
        <span class="eyebrow">YOUR SHOPVIBE PURCHASES</span>
        <h1>My Orders</h1>
    </div>
</section>

<section class="section container">
    @if ($orders->isEmpty())
        <div class="empty-cart">
            <h2>No orders yet</h2>
            <p>Your orders will appear here after checkout.</p>
            <a href="{{ route('shop') }}" class="btn btn-primary">Start Shopping</a>
        </div>
    @else
        @foreach ($orders as $order)
            <div class="cart-summary" style="margin-bottom: 20px;">
                <h2>Order {{ $order->order_number }}</h2>
                <p>Date: {{ $order->created_at->format('d M Y, h:i A') }}</p>
                <p>Status: <strong>{{ ucfirst($order->status) }}</strong></p>

                @foreach ($order->items as $item)
                    <div class="summary-row">
                        <span>{{ $item->product_name }} × {{ $item->quantity }}</span>
                        <span>৳{{ number_format($item->line_total, 2) }}</span>
                    </div>
                @endforeach

                <div class="summary-row total">
                    <strong>Order Total</strong>
                    <strong>৳{{ number_format($order->total, 2) }}</strong>
                </div>
            </div>
        @endforeach
    @endif
</section>
@endsection
