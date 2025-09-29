@extends('layouts.app')

@section('content')
<div class="row">
    <!-- Total Products -->
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Products</h5>
                <p class="card-text display-6">{{ $totalProducts }}</p>
            </div>
        </div>
    </div>

    <!-- Total Orders -->
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Orders</h5>
                <p class="card-text display-6">{{ $totalOrders }}</p>
            </div>
        </div>
    </div>

    <!-- Total Users -->
    <div class="col-md-4">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Users</h5>
                <p class="card-text display-6">{{ $totalUsers }}</p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Welcome to Abang Adik Store Admin Dashboard</h5>
            </div>
            <div class="card-body">
                <p>Gunakan menu di atas untuk mengelola produk, pesanan, dan pengguna.</p>
            </div>
        </div>
    </div>
</div>
@endsection
