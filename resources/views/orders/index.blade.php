@extends('layouts.app')
@section('title', 'Orders')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Orders</h2>
  <a href="{{ route('orders.create') }}" class="btn btn-primary">+ Add Order</a>
</div>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-striped table-bordered shadow-sm">
  <thead class="table-dark">
    <tr>
      <th>ID</th><th>Product</th><th>Supplier</th><th>Quantity</th><th>Order Date</th><th>Actions</th>
    </tr>
  </thead>
  <tbody>
    @forelse($orders as $order)
      <tr>
        <td>{{ $order->id }}</td>
        <td>{{ $order->product->name ?? 'N/A' }}</td>
        <td>{{ $order->supplier->name ?? 'N/A' }}</td>
        <td>{{ $order->quantity }}</td>
        <td>{{ $order->order_date }}</td>
        <td>
          <a href="{{ route('orders.edit', $order) }}" class="btn btn-sm btn-warning">Edit</a>
          <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this order?')">Delete</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="6" class="text-center text-muted">No orders found.</td></tr>
    @endforelse
  </tbody>
</table>
@endsection
