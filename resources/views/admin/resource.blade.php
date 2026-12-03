
@extends('layouts.admin')

@section('title', $resource)
@section('page', 'admin-resource')

@section('content')
<div class="admin-topbar">
    <div>
        <span class="eyebrow">SHOPVIBE MANAGEMENT</span>
        <h1>{{ $resource }}</h1>
        <p>Manage your {{ strtolower($resource) }}.</p>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline">← Dashboard</a>
</div>

<div class="admin-panel">
    <div class="panel-heading">
        <h2>{{ $resource }} overview</h2>
    </div>

    <div class="resource-toolbar">
        <input type="search" placeholder="Search {{ strtolower($resource) }}..." class="resource-search">
        <button class="btn btn-primary" onclick="alert('This is a frontend demonstration. Backend functionality is not connected.')">
            + Add {{ rtrim($resource, 's') }}
        </button>
    </div>

    <div class="resource-demo">
        <div class="resource-icon">▦</div>
        <h3>{{ $resource }} management</h3>
        <p>
            This section represents the {{ strtolower($resource) }}
            management module of ShopVibe.
        </p>
        <p class="muted">
            The management interface will be connected to Laravel and MySQL
            during the backend development stage.
        </p>
    </div>
</div>
@endsection
