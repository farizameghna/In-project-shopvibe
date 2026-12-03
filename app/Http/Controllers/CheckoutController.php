<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\InventoryMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = app(CartController::class)->getCart();
        $cart->load('items.product');

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        return view('pages.checkout', compact('cart'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'delivery_address' => ['required', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $cart = app(CartController::class)->getCart();
        $cart->load('items.product');

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        $order = DB::transaction(function () use ($cart, $validated) {
            $subtotal = 0;
            $orderLines = [];

            foreach ($cart->items as $item) {
                $product = $item->product()->lockForUpdate()->first();

                if (!$product || !$product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'A product in your cart is no longer available.',
                    ]);
                }

                if ($item->quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'cart' => "Insufficient stock for {$product->name}. Please update your cart.",
                    ]);
                }

                $unitPrice = $product->discount_price ?? $product->price;
                $lineTotal = $unitPrice * $item->quantity;
                $subtotal += $lineTotal;

                $orderLines[] = [
                    'product' => $product,
                    'quantity' => $item->quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ];
            }

            $deliveryFee = 60;
            $total = $subtotal + $deliveryFee;

            $order = Order::create([
                'user_id' => auth()->id(),
                'guest_session_id' => auth()->check() ? null : $cart->guest_session_id,
                'order_number' => 'SV-' . strtoupper(Str::random(10)),
                'status' => 'pending',
                'subtotal' => $subtotal,
                'discount' => 0,
                'delivery_fee' => $deliveryFee,
                'total' => $total,
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'delivery_address' => $validated['delivery_address'],
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($orderLines as $line) {
                $product = $line['product'];
                $previousStock = $product->stock;
                $newStock = $previousStock - $line['quantity'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'sku' => $product->sku,
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['unit_price'],
                    'line_total' => $line['line_total'],
                ]);

                $product->update(['stock' => $newStock]);

                InventoryMovement::create([
                    'product_id' => $product->id,
                    'user_id' => auth()->id(),
                    'type' => 'sale',
                    'quantity' => -$line['quantity'],
                    'previous_stock' => $previousStock,
                    'new_stock' => $newStock,
                    'reference' => $order->order_number,
                    'note' => 'Stock reduced after customer order.',
                ]);
            }

            Payment::create([
                'order_id' => $order->id,
                'method' => 'cod',
                'status' => 'pending',
                'amount' => $total,
            ]);

            $cart->items()->delete();

            return $order;
        });

        return redirect()->route('orders.confirmation', $order->id)
            ->with('success', 'Your order has been placed successfully.');
    }
}
