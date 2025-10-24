@extends('layouts.app')
@section('title', 'Add Product')
@section('content')
<div class="card p-4 shadow-sm">
  <h3>Add New Product</h3>
  <form action="{{ route('products.store') }}" method="POST">
    @csrf
    <div class="mb-3">
      <label>Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Price</label>
      <input type="number" name="price" step="0.01" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Stock</label>
      <input type="number" name="stock" class="form-control" required>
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
    <button class="btn btn-primary">Save</button>
    <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
  </form>
</div>
@endsection
