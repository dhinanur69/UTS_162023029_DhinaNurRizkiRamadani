<?php

namespace App\Http\Controllers;

use App\Models\product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = product::with('category')->get();

        return view('product', compact('products'));
    }

        public function store(Request $request)
    {
        $validateData = $request->validate([
            'product_name' => 'required|string|max:255',
            'product_id' => 'required|exists:categories,category_id',
            'product_stock' => 'required|integer',
            'product_price' => 'required|numeric'
        ]);

        product::create($validateData);

        return redirect()->route('product')->with('success', 'Produk berhasil ditambahkan!');
    }
}

