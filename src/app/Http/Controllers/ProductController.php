<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use Inertia\Inertia;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return Inertia::render('Products/Index', [
            'products' => Product::with('supplier')->get(),
            'suppliers' => Supplier::all(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'reference' => 'required',
            'name' => 'required',
            'color' => 'required',
            'price' => 'required|numeric|min:0',
        ]);

        Product::create($request->all());

        return back();
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'reference' => 'required',
            'name' => 'required',
            'color' => 'required',
            'price' => 'required|numeric|min:0',
        ]);

        $product->update($request->all());

        return back();
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back();
    }
}

