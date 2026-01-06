@extends('layouts.master')
@section('title', 'Dashboard')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">📊 Admin Dashboard</h2>
    <div class="row g-4">

        <!-- Total Users -->
        <div class="col-md-6">
            <div class="card shadow border-0 rounded-4 text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">👤 Total Users</h5>
                    <p class="card-text fs-3">{{ $totalUsers }}</p>
                </div>
            </div>
        </div>

        <!-- Total Products -->
        <div class="col-md-6">
            <div class="card shadow border-0 rounded-4 text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">📦 Total Products</h5>
                    <p class="card-text fs-3">{{ $totalProducts }}</p>
                </div>
            </div>
        </div>

        <!-- Total Categories -->
        <div class="col-md-6">
            <div class="card shadow border-0 rounded-4 text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">🗂️ Total Categories</h5>
                    <p class="card-text fs-3">{{ $totalCategories }}</p>
                </div>
            </div>
        </div>

        <!-- Total Orders -->
        <div class="col-md-6">
            <div class="card shadow border-0 rounded-4 text-white bg-danger">
                <div class="card-body">
                    <h5 class="card-title">🧾 Total Orders</h5>
                    <p class="card-text fs-3">{{ $totalOrders }}</p>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
