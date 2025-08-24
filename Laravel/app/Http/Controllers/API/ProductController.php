<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
    use App\Models\Product;

class ProductController extends Controller
{


public function index()
{
    return response()->json([
        'status' => true,
        'products' => Product::all()
    ]);
}
public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string',
        'description' => 'nullable|string',
        'original_price' => 'required|numeric',
        'discounted_price' => 'required|numeric',
        'image' => 'required|image|mimes:jpeg,png,jpg|max:2048'
    ]);

    // Store image
    $imagePath = $request->file('image')->store('products', 'public');

    // Create product
    $product = Product::create([
        'name' => $request->name,
        'description' => $request->description,
        'original_price' => $request->original_price,
        'discounted_price' => $request->discounted_price,
        'image' => $imagePath
    ]);

    return response()->json(['message' => 'Product created successfully', 'product' => $product], 201);
}


}
