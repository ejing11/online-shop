@extends('layouts.app')
@section('title', 'Edit Supplier')
@section('content')
<div class="card p-4 shadow-sm">
  <h3>Edit Supplier</h3>
  <form action="{{ route('suppliers.update', $supplier) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
      <label>Name</label>
      <input type="text" name="name" value="{{ $supplier->name }}" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Company</label>
      <input type="text" name="company" value="{{ $supplier->company }}" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Contact Number</label>
      <input type="text" name="contact_number" value="{{ $supplier->contact_number }}" class="form-control" required>
    </div>
    <button class="btn btn-warning">Update</button>
    <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Cancel</a>
  </form>
</div>
@endsection
