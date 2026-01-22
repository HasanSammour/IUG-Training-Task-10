<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // ! From Task 06 
        // * Bonus: Eager loading with suppliers and count

        // ! From Task 07 : Add user to eager loading // check for Admin so we load all products
        // Admin: See ALL products with owner info
        // * we change it to base query Then sorting and paginate will be add alone below
        //  * //
        // ! From Task 09: Base query with eager loading
        $query = Product::with(['category', 'suppliers', 'user'])
            ->withCount('suppliers');

        // Apply user filter (non-admin only)
        if (!auth()->user()->isAdmin()) {
            $query->where('user_id', auth()->id());
        }

        // ! From Task 09 
        // 1. SEARCH : using product name or description
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        // 2. CATEGORY FILTER
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        // 3. SUPPLIER FILTER
        if ($request->has('supplier') && $request->supplier != '') {
            $query->whereHas('suppliers', function ($q) use ($request) {
                $q->where('suppliers.id', $request->supplier);
            });
        }

        // 4. SORTING
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            default: // 'newest'
                $query->latest();
        }

        // Get filtered data
        $products = $query->paginate(10)->withQueryString();

        // Data for filters
        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('products.index', compact('products', 'categories', 'suppliers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // ! Task 07 Bonus: Prevent admin from accessing create form
        if (auth()->user()->isAdmin()) {
            abort(403, 'Admins cannot create products');
        }
        // ! From Task 05 : Load all categories and suppliers
        $categories = Category::withCount('products')->orderBy('name')->paginate(5);
        $suppliers = Supplier::orderBy('name')->get();

        return view('products.create', compact('categories', 'suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     * ! Updated with Request form class
     */
    public function store(StoreProductRequest $request)
    {
        // ! From Tak 10: Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        // Create the product
        $product = Product::create($request->validated() + [
            // ! From Task 07
            'user_id' => auth()->id(), // Auto assign logged-in user id
            'image_path' => $imagePath // ! from task 10 :: create product with an image
        ]);

        // Attach suppliers with pivot data
        $suppliersData = [];
        foreach ($request->suppliers as $supplierId => $data) {
            if ($data['selected'] ?? false) {
                $suppliersData[$supplierId] = [
                    'cost_price' => $data['cost_price'],
                    'lead_time_days' => $data['lead_time_days']
                ];
            }
        }

        $product->suppliers()->attach($suppliersData);

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        // ! From Task 07: Authorize show action  
        $this->authorize('view', $product);
        // ! From Task 06: Eager load category and suppliers for Selected Product by The route
        // ! From Task 07 : Add user to eager loading
        $product->load(['category', 'suppliers', 'user']);
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        // ! From Task 07: Authorize edit action  
        $this->authorize('update', $product); // Will fail for admin

        // ! From Task 06: Load all categories and suppliers to use in edit form
        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        // Load product with suppliers for editing
        // ! From Task 07: Load product with user for editing
        $product->load('suppliers', 'user');

        return view('products.edit', compact('product', 'categories', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     * ! Updated with Request form class
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        // ! From Task 07: Authorize update action         
        $this->authorize('update', $product);

        // ! From Tak 10: Handle image upload
        $data = $request->validated();

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image_path && Storage::disk('public')->exists($product->image_path)) {
                Storage::disk('public')->delete($product->image_path);
            }

            // Store new image
            $data['image_path'] = $request->file('image')->store('products', 'public');
        }

        // ! From Task 07
        // Update the product {User ID remains unchanged} 
        $product->update($data);

        // Sync suppliers with pivot data
        $suppliersData = [];
        foreach ($request->suppliers as $supplierId => $data) {
            if ($data['selected'] ?? false) {
                $suppliersData[$supplierId] = [
                    'cost_price' => $data['cost_price'],
                    'lead_time_days' => $data['lead_time_days']
                ];
            }
        }

        $product->suppliers()->sync($suppliersData);

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        // ! From Task 07: Authorize destroy action         
        $this->authorize('delete', $product);

        // ! From Task 10: Delete image if exists
        if ($product->image_path && Storage::disk('public')->exists($product->image_path)) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();
        return redirect()->route('products.index')
            ->with('success', 'Product deleted Successfully!');
    }

    // ! from Task05: Show products by category
    public function showCategoryProducts(Category $category)
    {
        // ! From Task 07 
        // * Redirect or show deprecated message
        return view('categories.products', compact('category'));
    }
}