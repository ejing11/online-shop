@extends('layouts.app')

@section('title', 'About Us')

@section('content')
<div class="container py-5">
  <h2 class="fw-bold text-center mb-4">About This Application</h2>
  <p class="lead text-center">
    The <strong>Online Shop Inventory System</strong> is a simple Laravel web app designed to manage products, suppliers, and orders efficiently.
    It demonstrates the use of <em>Laravel fundamentals</em> such as MVC structure, Blade templating, database relationships, and Bootstrap integration.
  </p>

  <div class="row mt-5 text-center">
    <div class="col-md-4">
      <h5 class="fw-bold text-primary">Products</h5>
      <p>Track all available items in your shop with name, price, and stock count.</p>
    </div>
    <div class="col-md-4">
      <h5 class="fw-bold text-success">Suppliers</h5>
      <p>Manage suppliers providing your products and maintain contact information.</p>
    </div>
    <div class="col-md-4">
      <h5 class="fw-bold text-warning">Orders</h5>
      <p>Monitor incoming product orders, including quantity and order dates.</p>
    </div>
  </div>
</div>
@endsection
