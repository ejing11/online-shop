@extends('layouts.app')
@section('title', 'Edit Order')
@section('content')
<div class="card p-4 shadow-sm">
  <h3>Edit Order</h3>
  <form action="{{ route('orders.update', $order) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
      <label>Product</label>
      <select name="product_id" class="form-select" required>
        @foreach($products as $product)
          <option value="{{ $product->id }}" {{ $product->id == $order->product_id ? 'selected' : '' }}>
            {{ $product->name }}
          </option>
        @endforeach
      </select>
    </div>
    <div class="mb-3">
      <label>Supplier</label>
      <select name="supplier_id" class="form-select" required>
        @foreach($suppliers as $supplier)
          <option value="{{ $supplier->id }}" {{ $supplier->id == $order->supplier_id ? 'selected' : '' }}>
            {{ $supplier->name }}
          </option>
        @endforeach
      </select>
    </div>
    <div class="mb-3">
      <label>Quantity</label>
      <input type="number" name="quantity" value="{{ $order->quantity }}" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Order Date</label>
      <input type="date" name="order_date" value="{{ $order->order_date }}" class="form-control" required>
    </div>
    <button class="btn btn-warning">Update</button>
    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Cancel</a>
  </form>
</div>
@endsection
