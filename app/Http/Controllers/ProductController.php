<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
{
    return view('index');
}
public function store(Request $request)
{
    $request->validate([
        'product_name' => 'required',
        'quantity' => 'required|numeric',
        'price' => 'required|numeric'
    ]);

    $products = [];

    if (Storage::exists('products.json')) {
        $products = json_decode(
            Storage::get('products.json'),
            true
        );
    }

    $products[] = [
        'product_name' => $request->product_name,
        'quantity' => $request->quantity,
        'price' => $request->price,
        'submitted_at' => now()->toDateTimeString()
    ];

    Storage::put(
        'products.json',
        json_encode($products, JSON_PRETTY_PRINT)
    );

    return response()->json([
        'success' => true
    ]);
}
public function products()
{
    $products = [];

    if (Storage::exists('products.json')) {

        $products = json_decode(
            Storage::get('products.json'),
            true
        );
    }
    usort($products, function ($a, $b) {
    return strtotime($b['submitted_at']) - strtotime($a['submitted_at']);
});

    return response()->json($products);
}
}
