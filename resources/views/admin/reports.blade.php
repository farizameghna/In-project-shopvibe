
@extends('layouts.admin')

@section('title', 'Reports')
@section('page', 'admin-reports')

@section('content')
<div class="admin-topbar">
    <div>
        <span class="eyebrow">ANALYTICS</span>
        <h1>Reports</h1>
        <p>Store performance overview.</p>
    </div>
</div>

<div class="admin-stats">
    <div class="stat-card"><span>Revenue</span><h2>৳45,850</h2></div>
    <div class="stat-card"><span>Orders</span><h2>128</h2></div>
    <div class="stat-card"><span>Average order</span><h2>৳358</h2></div>
    <div class="stat-card"><span>Products</span><h2>540</h2></div>
</div>

<div class="admin-panel">
    <h2>Revenue performance</h2>
    <div class="chart-bars">
        <div class="chart-column"><span style="height:35%"></span><small>Jan</small></div>
        <div class="chart-column"><span style="height:55%"></span><small>Feb</small></div>
        <div class="chart-column"><span style="height:45%"></span><small>Mar</small></div>
        <div class="chart-column"><span style="height:70%"></span><small>Apr</small></div>
        <div class="chart-column"><span style="height:60%"></span><small>May</small></div>
        <div class="chart-column"><span style="height:85%"></span><small>Jun</small></div>
    </div>
</div>

<div class="admin-panel">
    <h2>Report summary</h2>
    <p>Orders, sales and product metrics shown here are sample values.</p>
    <button class="btn btn-primary" onclick="window.print()">Print report</button>
</div>
@endsection
