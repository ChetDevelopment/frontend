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
        Product::create(
            [
                'name' => request()->name,
                'desc' => request()->desc,
            ]
        );
    }

    public function edit($id)
    {
        $product = Product::find($id);
        return view('products.edit', compact('product'));
    }

    public function update($id)
    {
        $product = Product::find($id);
        $product->update(
            [
                'name' => request()->name,
                'desc' => request()->desc,
            ]
        );
        return redirect('/products');
    }

    public function destroy($id)
    {
        $product = Product::find($id);
        $product->delete();
        return redirect('/products');
    }
}
