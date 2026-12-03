
<aside class="admin-sidebar">
    <a href="{{ route('admin.dashboard') }}" class="logo admin-logo">
        <span class="logo-icon">✦</span>
        ShopVibe<span class="logo-dot">.</span>
    </a>

    <p class="sidebar-label">MANAGEMENT</p>

    <nav class="admin-nav">
        <a href="{{ route('admin.dashboard') }}">▦ Dashboard</a>
        <a href="{{ route('admin.products') }}">▣ Products</a>
        <a href="{{ route('admin.categories') }}">◫ Categories</a>
        <a href="{{ route('admin.inventory') }}">▤ Inventory</a>
        <a href="{{ route('admin.orders') }}">▧ Orders</a>
        <a href="{{ route('admin.customers') }}">♙ Customers</a>
        <a href="{{ route('admin.reports') }}">◴ Reports</a>
    </nav>

    <div class="sidebar-bottom">
        <a href="{{ route('home') }}">← Visit Store</a>
    </div>
</aside>
