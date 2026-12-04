<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductApiController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Daftar menu kafe berhasil diambil',
            'total_data' => $products->count(),
            'data' => $products,
        ]);
    }
}