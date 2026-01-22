<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    // !from Task 08
    public function index()
    {
        $suppliers = Supplier::withCount('products')
            ->with(['products' => function($query) {
                $query->with('category')->latest()->take(2);
            }])
            ->orderBy('products_count', 'desc')
            ->paginate(12);
        
        $totalSuppliers = Supplier::count();
        $totalProductsLinked = Supplier::withCount('products')->get()->sum('products_count');
        
        return view('suppliers.index', compact('suppliers', 'totalSuppliers', 'totalProductsLinked'));
    }
}