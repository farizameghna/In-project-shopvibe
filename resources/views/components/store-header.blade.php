
<header class="site-header">
    <div class="container header-container">

        <!-- Logo -->
        <a href="{{ route('home') }}" class="logo">
            <span class="logo-icon">✦</span>
            <span>ShopVibe<span class="logo-dot">.</span></span>
        </a>

        <!-- Main navigation -->
        <nav class="main-nav">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('shop') }}">Shop</a>
        </nav>

        <!-- Header actions -->
        <div class="header-actions">
            <a href="{{ route('account') }}" class="header-link">
                Account
            </a>

            @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="header-link">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="header-link">
                    Login
                </a>
            @endauth

            <a href="{{ route('cart') }}" class="cart-link">
                <span class="cart-icon">🛒</span>
                <span>Cart</span>
                <span class="cart-count">{{ $cartCount ?? 0 }}</span>
            </a>
        </div>

    </div>
</header>
