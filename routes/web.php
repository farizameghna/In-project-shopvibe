<?php
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Models\Product;
use App\Models\Category;

// Home
Route::get('/', function () {

    $categories = Category::where('is_active', true)
        ->orderBy('name')
        ->get();

    $featuredProducts = Product::with('category')
        ->where('is_active', true)
        ->where('is_featured', true)
        ->latest()
        ->take(8)
        ->get();

    if ($featuredProducts->isEmpty()) {
        $featuredProducts = Product::with('category')
            ->where('is_active', true)
            ->latest()
            ->take(8)
            ->get();
    }

    return view('pages.home', compact('categories', 'featuredProducts'));

})->name('home');

// Shop
Route::get('/shop', [ProductController::class, 'index'])
    ->name('shop');

Route::get('/product/{id}', [ProductController::class, 'show'])
    ->name('product');

// Cart
Route::get('/cart', [CartController::class, 'index'])
    ->name('cart');

Route::post('/cart/add', [CartController::class, 'add'])
    ->name('cart.add');

Route::patch('/cart/update/{id}', [CartController::class, 'update'])
    ->name('cart.update');

Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])
    ->name('cart.remove');
    

// TEMPORARY: Recover the original guest cart
Route::get('/recover-guest-cart', function () {
    if (auth()->check()) {
        return response()->json([
            'success' => false,
            'message' => 'Please log out before recovering a guest cart.',
        ], 403);
    }

    $cart = \App\Models\Cart::with('guestSession')
        ->find(1);

    if (!$cart || !$cart->guestSession) {
        return response()->json([
            'success' => false,
            'message' => 'Original guest cart or guest identity not found.',
        ], 404);
    }

    session()->forget('shopvibe_cart_id');

    session([
        'shopvibe_guest_uuid' => $cart->guestSession->uuid,
    ]);

    return redirect()
        ->route('cart')
        ->with('success', 'Your original guest cart has been recovered.');
});




// Checkout
Route::get('/checkout', [CheckoutController::class, 'index'])
    ->name('checkout');

Route::post('/checkout', [CheckoutController::class, 'store'])
    ->name('checkout.store');

// Login page
Route::get('/login', function () {
    return view('pages.login');
})->middleware('guest')->name('login');

// Login form submission
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest')
    ->name('login.submit');

// Registration page
Route::get('/register', function () {
    return view('pages.register');
})->middleware('guest')->name('register');

// Registration form submission
Route::post('/register', [AuthController::class, 'register'])
    ->middleware('guest')
    ->name('register.submit');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Customer account
Route::get('/account', function () {
    return view('pages.account');
})->middleware('auth')->name('account');

// Customer order history
Route::get('/orders', [OrderController::class, 'index'])
    ->middleware('auth')
    ->name('orders');

// Order confirmation
Route::get('/order-confirmation/{order}', [OrderController::class, 'confirmation'])
    ->name('orders.confirmation');

// Admin routes
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        Route::get('/', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::get('/products', function () {
            return view('admin.resource', ['resource' => 'Products']);
        })->name('products');

        Route::get('/categories', function () {
            return view('admin.resource', ['resource' => 'Categories']);
        })->name('categories');

        Route::get('/inventory', function () {
            return view('admin.resource', ['resource' => 'Inventory']);
        })->name('inventory');

        Route::get('/orders', function () {
            return view('admin.resource', ['resource' => 'Orders']);
        })->name('orders');

        Route::get('/customers', function () {
            return view('admin.resource', ['resource' => 'Customers']);
        })->name('customers');

        Route::get('/reports', function () {
            return view('admin.reports');
        })->name('reports');
    });
