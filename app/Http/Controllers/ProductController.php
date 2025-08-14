<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // Show all products
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    // Show create form
    public function create()
    {
        return view('products.create');
    }

    // Store new product
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'qty' => 'required|integer',
            'price' => 'required|numeric',
            'description' => 'required'
        ]);

        Product::create($request->all());

        return redirect()->route('product.index')
                         ->with('success', 'Product created successfully!');
    }

    // Show edit form
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // Update product
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required',
            'qty' => 'required|integer',
            'price' => 'required|numeric',
            'description' => 'required'
        ]);

        $product->update($request->all());

        return redirect()->route('product.index')
                         ->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product){
        $product -> delete();
        return redirect()->route('product.index')
                         ->with('success', 'Product delete successfully!');
    }
}
