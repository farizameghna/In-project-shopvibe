<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Cart;
use App\Models\GuestSession;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $cartCount = 0;
            $cart = null;

            // Registered customer: load only their own cart.
            if (auth()->check()) {
                $cart = Cart::where('user_id', auth()->id())->first();
            } else {
                // Guest customer: load their cart using their unique UUID.
                $guestUuid = session('shopvibe_guest_uuid');

                if ($guestUuid) {
                    $guestSession = GuestSession::where('uuid', $guestUuid)
                        ->where(function ($query) {
                            $query->whereNull('expires_at')
                                ->orWhere('expires_at', '>', now());
                        })
                        ->first();

                    if ($guestSession) {
                        $cart = Cart::where(
                            'guest_session_id',
                            $guestSession->id
                        )->first();
                    }
                }
            }

            if ($cart) {
                $cartCount = $cart->items()->sum('quantity');
            }

            $view->with('cartCount', $cartCount);
        });
    }
}
