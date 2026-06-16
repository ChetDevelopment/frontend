<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('id')->get();
        // dd($products);

        return view('products.list', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store()
    {
        $validated = request()->validate([
            'name' => 'required',
            'desc' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'size' => 'required',
        ]);

        Product::create($validated);

        return redirect('/products');
    }

    public function edit($id)
    {
        $product = Product::find($id);
        return view('products.edit', compact('product'));
    }

    public function update($id)
    {
        $validated = request()->validate([
            'name' => 'required',
            'desc' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'size' => 'required',
        ]);

        $product = Product::find($id);
        $product->update($validated);
        return redirect('/products');
    }

    public function destroy($id)
    {
        $product = Product::find($id);
        $product->delete();

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect('/products');
    }
}
