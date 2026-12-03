<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' => 'Invalid email or password.',
                ])
                ->onlyInput('email');
        }

        // Prevent inactive accounts from accessing the system.
        if (!Auth::user()->is_active) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors([
                    'email' => 'Your account is currently inactive. Please contact support.',
                ])
                ->onlyInput('email');
        }

        // Do not carry the guest cart identity into the customer account.
        $request->session()->forget([
            'shopvibe_cart_id',
            'shopvibe_guest_uuid',
        ]);

        $request->session()->regenerate();

        return redirect()
            ->route('account')
            ->with('success', 'Welcome back!');
    }

    // Registration
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = new User([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Every newly registered account starts as a customer.
        $user->role = 'customer';
        $user->save();

        // Start with the new customer's own account cart.
        $request->session()->forget([
            'shopvibe_cart_id',
            'shopvibe_guest_uuid',
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()
            ->route('account')
            ->with('success', 'Your account has been created successfully!');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        // Remove all cart identity references from the old session.
        $request->session()->forget([
            'shopvibe_cart_id',
            'shopvibe_guest_uuid',
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'You have logged out successfully.');
    }
}
