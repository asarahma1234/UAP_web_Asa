<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // Mengambil semua data iphone terbaru
        $products = Product::latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'List Data Iphone',
            'data'    => $products
        ], 200);
    }
}
