@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="text-center">
    <h1 class="fw-bold mb-3">Welcome to the Online Shop Inventory System</h1>
    <p class="lead">Easily manage your products, suppliers, and orders in one place.</p>
    <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">View Products</a>
</div>
@endsection
