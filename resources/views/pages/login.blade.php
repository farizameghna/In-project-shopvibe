
@extends('layouts.store')

@section('title', 'Login')
@section('page', 'login')

@section('content')
<section class="auth-section">
    <div class="auth-card">
        <span class="eyebrow">WELCOME BACK</span>
        <h1>Login to ShopVibe</h1>
        <p>Access your shopping experience.</p>

        <form id="login-form" action="{{ route('login.submit') }}" method="POST">
            @csrf

            <label for="login-email">Email address</label>
            <input
                type="email"
                id="login-email"
                name="email"
                value="{{ old('email') }}"
                placeholder="you@example.com"
                autocomplete="email"
                required
            >
            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror

            <label for="login-password">Password</label>
            <input
                type="password"
                id="login-password"
                name="password"
                placeholder="Enter password"
                autocomplete="current-password"
                required
            >
            @error('password')
                <p class="form-error">{{ $message }}</p>
            @enderror

            <button type="submit" class="btn btn-primary btn-full">
                Login
            </button>
        </form>

        <p class="auth-switch">
            Don't have an account?
            <a href="{{ route('register') }}">Create one</a>
        </p>
    </div>
</section>
@endsection
