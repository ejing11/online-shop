<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index() {
        $orders = Order::with(['product', 'supplier'])->get();
        return view('orders.index', compact('orders'));
    }

    public function create() {
        $products = Product::all();
        $suppliers = Supplier::all();
        return view('orders.create', compact('products', 'suppliers'));
    }

    public function store(Request $request) {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'quantity' => 'required|integer|min:1',
            'order_date' => 'required|date',
        ]);

        Order::create($request->all());
        return redirect()->route('orders.index')->with('success', 'Order created successfully!');
    }

    public function edit(Order $order) {
        $products = Product::all();
        $suppliers = Supplier::all();
        return view('orders.edit', compact('order', 'products', 'suppliers'));
    }

    public function update(Request $request, Order $order) {
        $order->update($request->all());
        return redirect()->route('orders.index')->with('success', 'Order updated successfully!');
    }

    public function destroy(Order $order) {
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Order deleted successfully!');
    }
}
