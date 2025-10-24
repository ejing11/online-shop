@extends('layouts.app')

@section('title', 'Online Shop Inventory System')

@section('content')
<div class="text-center py-5">
  <h1 class="fw-bold text-primary mb-3">Welcome to Online Shop Inventory System</h1>
  <p class="lead text-muted">Easily manage products, suppliers, and orders — all in one place.</p>

  <div class="mt-4">
    <a href="{{ route('products.index') }}" class="btn btn-lg btn-primary me-2">View Products</a>
    <a href="{{ route('suppliers.index') }}" class="btn btn-lg btn-success me-2">View Suppliers</a>
    <a href="{{ route('orders.index') }}" class="btn btn-lg btn-warning">View Orders</a>
  </div>
</div>
@endsection
