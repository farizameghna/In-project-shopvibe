
@extends('layouts.store')

@section('title', 'Create Account')
@section('page', 'register')

@section('content')

<section class="page-banner">
    <div class="container">
        <span class="eyebrow">JOIN SHOPVIBE</span>
        <h1>Create Your Account</h1>
        <p>Enjoy a smarter and easier grocery shopping experience.</p>
    </div>
</section>

<section class="section container">

    <div class="auth-container">

        <div class="auth-card">

            <h2>Create an account</h2>
            <p class="muted">Enter your details to get started.</p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('register.submit') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Enter your full name"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="At least 8 characters"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm Password</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Enter your password again"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary btn-full">
                    Create Account
                </button>

            </form>

            <p class="auth-switch">
                Already have an account?
                <a href="{{ route('login') }}">Login here</a>
            </p>

        </div>

    </div>

</section>

@endsection
