<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index()
    {
        $categories = Category::with([
            'products' => function ($query) {
                $query->where('status', true)
                    ->with('variants');
            }
        ])->get();

        return view('products.index', compact('categories'));
    }
}