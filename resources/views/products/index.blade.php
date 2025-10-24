@extends('layouts.app')
@section('title', 'Products')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Products</h2>
  <a href="{{ route('products.create') }}" class="btn btn-primary">+ Add Product</a>
</div>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-striped table-bordered shadow-sm">
  <thead class="table-dark">
    <tr>
      <th>ID</th><th>Name</th><th>Price</th><th>Stock</th><th>Supplier</th><th>Actions</th>
    </tr>
  </thead>
  <tbody>
    @forelse($products as $product)
      <tr>
        <td>{{ $product->id }}</td>
        <td>{{ $product->name }}</td>
        <td>₱{{ number_format($product->price, 2) }}</td>
        <td>{{ $product->stock }}</td>
        <td>{{ $product->supplier->name ?? 'N/A' }}</td>
        <td>
          <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning">Edit</a>
          <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?')">Delete</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="6" class="text-center text-muted">No products found.</td></tr>
    @endforelse
  </tbody>
</table>
@endsection
