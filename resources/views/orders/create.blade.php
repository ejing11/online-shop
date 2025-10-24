@extends('layouts.app')
@section('title', 'Add Order')
@section('content')
<div class="card p-4 shadow-sm">
  <h3>Add New Order</h3>
  <form action="{{ route('orders.store') }}" method="POST">
    @csrf
    <div class="mb-3">
      <label>Product</label>
      <select name="product_id" class="form-select" required>
        <option value="">Select Product</option>
        @foreach($products as $product)
          <option value="{{ $product->id }}">{{ $product->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="mb-3">
      <label>Supplier</label>
      <select name="supplier_id" class="form-select" required>
        <option value="">Select Supplier</option>
        @foreach($suppliers as $supplier)
          <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="mb-3">
      <label>Quantity</label>
      <input type="number" name="quantity" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Order Date</label>
      <input type="date" name="order_date" class="form-control" required>
    </div>
    <button class="btn btn-primary">Save</button>
    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Cancel</a>
  </form>
</div>
@endsection
