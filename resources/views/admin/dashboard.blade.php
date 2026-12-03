
@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page', 'admin-dashboard')

@section('content')
<div class="admin-topbar">
    <div>
        <span class="eyebrow">OVERVIEW</span>
        <h1>Dashboard</h1>
        <p>Welcome to ShopVibe management.</p>
    </div>

    <a href="{{ route('home') }}" class="btn btn-primary">View Store</a>
</div>

<div class="admin-stats">
    <div class="stat-card">
        <span>Total Sales</span>
        <h2>৳45,850</h2>
        <small>Demo data</small>
    </div>

    <div class="stat-card">
        <span>Total Orders</span>
        <h2>128</h2>
        <small>Demo data</small>
    </div>

    <div class="stat-card">
        <span>Products</span>
        <h2>540</h2>
        <small>Demo data</small>
    </div>

    <div class="stat-card">
        <span>Customers</span>
        <h2>320</h2>
        <small>Demo data</small>
    </div>
</div>

<div class="admin-panel">
    <div class="panel-heading">
        <h2>Sales overview</h2>
        <span class="muted">Sample data</span>
    </div>

    <div class="chart-bars">
        <div class="chart-column"><span style="height:35%"></span><small>Jan</small></div>
        <div class="chart-column"><span style="height:55%"></span><small>Feb</small></div>
        <div class="chart-column"><span style="height:45%"></span><small>Mar</small></div>
        <div class="chart-column"><span style="height:70%"></span><small>Apr</small></div>
        <div class="chart-column"><span style="height:60%"></span><small>May</small></div>
        <div class="chart-column"><span style="height:85%"></span><small>Jun</small></div>
        <div class="chart-column"><span style="height:75%"></span><small>Jul</small></div>
    </div>
</div>

<div class="admin-panel">
    <div class="panel-heading">
        <h2>Quick access</h2>
    </div>

    <div class="quick-links">
        <a href="{{ route('admin.products') }}">Manage products →</a>
        <a href="{{ route('admin.orders') }}">Manage orders →</a>
        <a href="{{ route('admin.inventory') }}">Manage inventory →</a>
        <a href="{{ route('admin.reports') }}">View reports →</a>
    </div>
</div>
@endsection
