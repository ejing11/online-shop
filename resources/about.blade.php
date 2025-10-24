@extends('layouts.app')

@section('title', 'About')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="fw-bold mb-3">About This Project</h2>
        <p>This Laravel web application was developed as part of a class project to demonstrate the fundamentals of Laravel, including database design, MVC structure, and Bootstrap integration.</p>

        <h4 class="mt-4">Features</h4>
        <ul>
            <li>CRUD operations for Products, Suppliers, and Orders</li>
            <li>Bootstrap-based UI with navigation</li>
            <li>Factory and Seeder data generation</li>
            <li>Relational database using MySQL</li>
        </ul>

        <p class="mt-3"><strong>Developer:</strong> Michael John C. Alarde</p>
    </div>
</div>
@endsection
