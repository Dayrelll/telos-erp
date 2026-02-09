<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OrderController extends Controller
{
    public function index()
    {
        return Inertia::render('Orders/Index', [
            'orders' => Order::with('product')->latest()->get(),
            'products' => Product::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($data['product_id']);

        $unitPrice = $product->price;
        $total = $unitPrice * $data['quantity'];

        Order::create([
            'customer_name' => $data['customer_name'],
            'product_id' => $product->id,
            'quantity' => $data['quantity'],
            'unit_price' => $unitPrice,
            'total' => $total,
        ]);

        return redirect()->back()->with('success', 'Pedido criado');
    }
}
