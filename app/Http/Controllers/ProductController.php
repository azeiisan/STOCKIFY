<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\Category;
use App\Models\Unit;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['supplier','category','unit'])->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create', [
            'suppliers' => Supplier::all(),
            'categories' => Category::all(),
            'units' => Unit::all(),
        ]);
    }

    public function store(Request $request)
    {
        Product::create($request->all());
        return redirect()->route('products.index')->with('success','Product berhasil ditambah');
    }

    public function edit(Product $product)
    {
        return view('products.edit', [
            'product' => $product,
            'suppliers' => Supplier::all(),
            'categories' => Category::all(),
            'units' => Unit::all(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $product->update($request->all());
        return redirect()->route('products.index')->with('success','Product diupdate');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success','Product dihapus');
    }
}