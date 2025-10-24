@extends('layouts.app')
@section('title', 'Suppliers')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Suppliers</h2>
  <a href="{{ route('suppliers.create') }}" class="btn btn-primary">+ Add Supplier</a>
</div>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-striped table-bordered shadow-sm">
  <thead class="table-dark">
    <tr>
      <th>ID</th><th>Name</th><th>Company</th><th>Contact</th><th>Actions</th>
    </tr>
  </thead>
  <tbody>
    @forelse($suppliers as $supplier)
      <tr>
        <td>{{ $supplier->id }}</td>
        <td>{{ $supplier->name }}</td>
        <td>{{ $supplier->company }}</td>
        <td>{{ $supplier->contact_number }}</td>
        <td>
          <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-sm btn-warning">Edit</a>
          <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="d-inline">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this supplier?')">Delete</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="5" class="text-center text-muted">No suppliers found.</td></tr>
    @endforelse
  </tbody>
</table>
@endsection
