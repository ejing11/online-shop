@extends('layouts.app')
@section('title', 'Edit Product')
@section('content')
<div class="card p-4 shadow-sm">
  <h3>Edit Product</h3>
  <form action="{{ route('products.update', $product) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
      <label>Name</label>
      <input type="text" name="name" value="{{ $product->name }}" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Price</label>
      <input type="number" name="price" step="0.01" value="{{ $product->price }}" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Stock</label>
      <input type="number" name="stock" value="{{ $product->stock }}" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Supplier</label>
      <select name="supplier_id" class="form-select" required>
        @foreach($suppliers as $supplier)
          <option value="{{ $supplier->id }}" {{ $supplier->id == $product->supplier_id ? 'selected' : '' }}>
            {{ $supplier->name }}
          </option>
        @endforeach
      </select>
    </div>
    <button class="btn btn-warning">Update</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
  </form>
</div>
@endsection
