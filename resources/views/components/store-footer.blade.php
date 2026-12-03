
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <a href="{{ route('home') }}" class="logo footer-logo">
                <span class="logo-icon">✦</span>
                ShopVibe<span class="logo-dot">.</span>
            </a>

            <p class="footer-description">
                Bringing freshness, quality and convenience
                to your everyday shopping.
            </p>
        </div>

        <div>
            <h4>Explore</h4>
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('shop') }}">Shop</a>
            <a href="{{ route('cart') }}">Cart</a>
        </div>

        <div>
            <h4>Customer</h4>
            <a href="{{ route('account') }}">My Account</a>
            <a href="{{ route('orders') }}">My Orders</a>
            <a href="{{ route('login') }}">Login</a>
        </div>

        <div>
            <h4>Contact</h4>
            <p>Dhaka, Bangladesh</p>
            <p>support@shopvibe.demo</p>
            <p>+880 1700-000000</p>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            © 2026 ShopVibe. University Project Demo.
        </div>
    </div>
</footer>
