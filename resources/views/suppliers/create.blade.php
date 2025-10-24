@extends('layouts.app')
@section('title', 'Add Supplier')
@section('content')
<div class="card p-4 shadow-sm">
  <h3>Add New Supplier</h3>
  <form action="{{ route('suppliers.store') }}" method="POST">
    @csrf
    <div class="mb-3">
      <label>Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Company</label>
      <input type="text" name="company" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Contact Number</label>
      <input type="text" name="contact_number" class="form-control" required>
    </div>
    <button class="btn btn-primary">Save</button>
    <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Cancel</a>
  </form>
</div>
@endsection
