<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // ! From Task 08 
    public function index()
    {
        $categories = Category::withCount('products')
            ->with(['products' => function($query) {
                $query->latest()->take(3);
            }])
            ->orderBy('products_count', 'desc')
            ->paginate(12);
        
        $totalCategories = Category::count();
        $totalProductsInCategories = Category::withCount('products')->get()->sum('products_count');
        
        return view('categories.index', compact('categories', 'totalCategories', 'totalProductsInCategories'));
    }
}