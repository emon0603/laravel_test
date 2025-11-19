<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        // Database theke shob products fetch kore JSON akare return
        $products = Product::all();
        return response()->json($products);
    }
}
