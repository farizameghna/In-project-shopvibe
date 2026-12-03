<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\GuestSession;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CartController extends Controller
{
    /**
     * Find or create the current visitor's cart.
     */
    public function getCart(): Cart
    {
        // Registered customer: use only their personal cart.
        if (auth()->check()) {
            session()->forget([
                'shopvibe_guest_uuid',
                'shopvibe_cart_id',
            ]);

            return Cart::firstOrCreate(
                ['user_id' => auth()->id()],
                ['guest_session_id' => null]
            );
        }

        // Guest customer: recover their unique guest identity.
        $guestUuid = session('shopvibe_guest_uuid');
        $guestSession = null;

        if ($guestUuid) {
            $guestSession = GuestSession::where('uuid', $guestUuid)
                ->where(function ($query) {
                    $query->whereNull('expires_at')
                        ->orWhere('expires_at', '>', now());
                })
                ->first();
        }

        // Preserve an existing guest cart during the transition
        // from the old cart-ID system to the new guest identity.
        if (!$guestSession) {
            $oldCartId = session('shopvibe_cart_id');

            if ($oldCartId) {
                $oldCart = Cart::whereNull('user_id')
                    ->with('guestSession')
                    ->find($oldCartId);

                if ($oldCart && $oldCart->guestSession) {
                    $guestSession = $oldCart->guestSession;
                }
            }
        }

        // Create a new identity if this is a new guest.
        if (!$guestSession) {
            $guestSession = GuestSession::create([
                'uuid' => (string) Str::uuid(),
                'expires_at' => now()->addDays(30),
            ]);
        }

        session([
            'shopvibe_guest_uuid' => $guestSession->uuid,
        ]);

        // Keep the guest's cart separate from every other cart.
        $cart = Cart::firstOrCreate(
            ['guest_session_id' => $guestSession->id],
            ['user_id' => null]
        );

        // The old cart ID is no longer needed.
        session()->forget('shopvibe_cart_id');

        return $cart;
    }

    /**
     * Display the shopping cart.
     */
    public function index()
    {
        $cart = $this->getCart();
        $cart->load('items.product');

        return view('pages.cart', compact('cart'));
    }

    /**
     * Add a product to the cart.
     */
    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $product = Product::where('is_active', true)
            ->findOrFail($validated['product_id']);

        $quantity = $validated['quantity'] ?? 1;

        $cart = $this->getCart();

        $item = $cart->items()
            ->where('product_id', $product->id)
            ->first();

        $newQuantity = $quantity + ($item?->quantity ?? 0);

        if ($newQuantity > $product->stock) {
            return back()->with(
                'error',
                'Requested quantity exceeds available stock.'
            );
        }

        $cart->items()->updateOrCreate(
            ['product_id' => $product->id],
            ['quantity' => $newQuantity]
        );

        return back()->with(
            'success',
            $product->name . ' added to your cart.'
        );
    }

    /**
     * Update an item's quantity.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = $this->getCart();

        // Only update an item belonging to the current visitor's cart.
        $item = $cart->items()
            ->with('product')
            ->findOrFail($id);

        if ($validated['quantity'] > $item->product->stock) {
            return back()->with(
                'error',
                'Requested quantity exceeds available stock.'
            );
        }

        $item->update([
            'quantity' => $validated['quantity'],
        ]);

        return back()->with('success', 'Cart updated successfully.');
    }

    /**
     * Remove an item from the cart.
     */
    public function remove($id)
    {
        $cart = $this->getCart();

        // Only remove an item from the current visitor's cart.
        $cart->items()->whereKey($id)->delete();

        return back()->with('success', 'Product removed from your cart.');
    }
}
