<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items')
            ->when(auth()->check(), function ($query) {
                $query->where('user_id', auth()->id());
            }, function ($query) {
                $query->whereRaw('1 = 0');
            })
            ->latest()
            ->get();

        return view('pages.order-history', compact('orders'));
    }

    public function confirmation(Order $order)
    {
        $isOwner = auth()->check()
            ? $order->user_id === auth()->id()
            : (
                $order->guest_session_id &&
                $order->guest_session_id === session('shopvibe_guest_uuid')
            );

        abort_unless($isOwner, 403);

        $order->load('items', 'payments');

        return view('pages.order-confirmation', compact('order'));
    }
}
