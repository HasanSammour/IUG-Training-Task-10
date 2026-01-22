@extends('layouts.app')

@section('title', 'All Products')

@section('breadcrumb')
    @if(request()->has('page'))
        <li class="breadcrumb-item"><a href="{{ route('products.index') }}"><i class="fas fa-boxes"></i> Products</a></li>
        <li class="breadcrumb-item active">Page {{ request()->get('page') }}</li>
    @else
        <li class="breadcrumb-item active"><i class="fas fa-boxes"></i> Products</li>
    @endif
@endsection

@section('content')
<div class="fade-in">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="page-title">
                <i class="fas fa-boxes me-2"></i>Products Management
            </h2>
        </div>
        @if(!auth()->user()->isAdmin())
            <a href="{{ route('products.create') }}" class="btn btn-primary add_new">
                <i class="fas fa-plus me-1"></i>Add New Product
            </a>
        @endif
    </div>
    
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3 col-6 mb-3">
            <div class="card text-center slide-in">
                <div class="card-body">
                    <i class="fas fa-box text-primary fa-2x mb-2"></i>
                    <h3>{{ $products->total() }}</h3>
                    <p class="text-muted mb-0">Total Products</p>
                    <small class="text-primary">
                        Number Of products in system
                    </small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card text-center slide-in" style="animation-delay: 0.1s">
                <div class="card-body">
                    <i class="fas fa-truck text-warning fa-2x mb-2"></i>
                    <h3>{{ $products->sum('suppliers_count') }}</h3>
                    <p class="text-muted mb-0">Supplier Links</p>
                    <small class="text-warning">
                        Number Of Suppliers in This page
                    </small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card text-center slide-in" style="animation-delay: 0.2s">
                <div class="card-body">
                    <i class="fas fa-dollar-sign text-success fa-2x mb-2"></i>
                    <h3>${{ number_format($products->avg('price'), 2) }}</h3>
                    <p class="text-muted mb-0">Avg Price</p>
                    <small class="text-success">
                        Average Price in This page
                    </small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card text-center slide-in" style="animation-delay: 0.3s">
                <div class="card-body">
                    <i class="fas fa-star text-warning fa-2x mb-2"></i>
                    <h3>{{ $products->max('suppliers_count')  > 0 ? $products->max('suppliers_count'): 0 }} </h3>
                    <p class="text-muted mb-0">Most Suppliers</p>
                    <small class="text-warning">
                        Max per product
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Box Under Statistics -->
    <div class="col-12 mb-4 fade-in">
        <div class="alert alert-danger d-flex align-items-center border-danger">
            <i class="fas fa-exclamation-circle fa-2x me-3 text-danger"></i>
            <div>
                <strong>Note:</strong> All statistics above update in real-time based on your current search filters, category selection, supplier filter, and sorting preferences.
                <small class="d-block mt-1 text-muted">
                    <i class="fas fa-filter me-1"></i>
                    To see total system-wide statistics, clear all filters using the "Reset All" button.
                </small>
            </div>
        </div>
    </div>

    
    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card fade-in">
                <div class="card-body py-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge bg-primary me-2">
                                <i class="fas fa-filter me-1"></i>10 per page
                            </span>
                        </div>
                        <div>
                            <span class="text-muted">
                                <i class="fas fa-clock me-1"></i>
                                Page loaded in {{ round((microtime(true) - LARAVEL_START) * 1000, 2) }}ms
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========== TASK 09: FILTER TOOLBAR ========== -->
    <div class="card mb-4 fade-in">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-filter me-2"></i>Advanced Filters & Search
                </h5>
                <small class="opacity-75">Task 09: Products Listing Pro</small>
            </div>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('products.index') }}" id="filterForm">
                <div class="row g-3">
                    <!-- Search -->
                    <div class="col-md-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-search me-1 text-primary"></i>Search
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" 
                                   class="form-control" 
                                   name="search" 
                                   placeholder="Search products..."
                                   value="{{ request('search') }}">
                        </div>
                        <small class="text-muted mt-1 d-block">
                            Search using name & description
                        </small>
                    </div>

                    <!-- Category Filter -->
                    <div class="col-md-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-tags me-1 text-info"></i>Category
                        </label>
                        <select class="form-select" name="category">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                    {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }} 
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Supplier Filter -->
                    <div class="col-md-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-truck me-1 text-warning"></i>Supplier
                        </label>
                        <select class="form-select" name="supplier">
                            <option value="">All Suppliers</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" 
                                    {{ request('supplier') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Sort -->
                    <div class="col-md-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-sort me-1 text-success"></i>Sort By
                        </label>
                        <select class="form-select" name="sort">
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>
                                <i class="fas fa-clock me-1"></i>Newest First
                            </option>
                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>
                                <i class="fas fa-history me-1"></i>Oldest First
                            </option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>
                                <i class="fas fa-dollar-sign me-1"></i>Price: Low to High
                            </option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>
                                <i class="fas fa-dollar-sign me-1"></i>Price: High to Low
                            </option>
                            <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>
                                <i class="fas fa-sort-alpha-down me-1"></i>Name: A to Z
                            </option>
                            <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>
                                <i class="fas fa-sort-alpha-down-alt me-1"></i>Name: Z to A
                            </option>
                        </select>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="row mt-4">
                    <div class="col-md-8">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter me-2"></i>Apply Filters
                            </button>
                            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-redo me-2"></i>Reset All
                            </a>

                            <!-- Active Filters Badges -->
                            @if(request()->has('search') && request('search') != '')
                                <span class="badge bg-primary d-flex align-items-center">
                                    Search: "{{ request('search') }}"
                                    <a href="{{ route('products.index', array_merge(request()->except('search'), ['page' => 1])) }}" 
                                       class="text-white ms-2" style="text-decoration: none;">
                                        <i class="fas fa-times"></i>
                                    </a>
                                </span>
                            @endif

                            @if(request()->has('category') && request('category') != '')
                                @php $cat = $categories->where('id', request('category'))->first(); @endphp
                                @if($cat)
                                    <span class="badge bg-info d-flex align-items-center">
                                        Category: {{ $cat->name }}
                                        <a href="{{ route('products.index', array_merge(request()->except('category'), ['page' => 1])) }}" 
                                           class="text-white ms-2" style="text-decoration: none;">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    </span>
                                @endif
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            {{ $products->total() }} total products • 
                            {{ $products->count() }} showing
                        </small>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- ========== END FILTER TOOLBAR ========== --> 


    <!-- Products Table -->
    <div class="card fade-in">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>Products List
                @if($products->total() > 10)
                    <small class="text-light">(Page {{ $products->currentPage() }} of {{ $products->lastPage() }})</small>
                @endif
            </h5>
            @if($products->total() > 0)
            <div class="text-light">
                <i class="fas fa-chart-bar me-1"></i>
                {{ $products->count() }} shown
            </div>
            @endif
        </div>
        <div class="card-body">
            @if($products->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th width="5%">ID</th>
                                <th width="8%">Image</th>
                                <th width="20%">Name</th>
                                @if(auth()->user()->isAdmin())
                                    <th width="12%">Owner</th>
                                @endif
                                <th width="10%">Price</th>
                                <th width="15%">Category</th>
                                <th width="20%">Suppliers</th>
                                <th width="10%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                            <tr class="slide-in" style="animation-delay: {{ $loop->index * 0.05 }}s">
                                <td>
                                    <span class="badge bg-secondary">#{{ $product->id }}</span>
                                </td>
                                <td class="price-tag">
                                    <div class="d-flex justify-content-center">
                                        <img src="{{ $product->image_url }}" 
                                             alt="{{ $product->name }}" 
                                             class="rounded" 
                                             style="width: 60px; height: 60px; object-fit: cover;">
                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-box text-primary me-2"></i>
                                        <div>
                                            <strong>{{ $product->name }}</strong>
                                            <div class="text-muted small">
                                                <i class="fas fa-calendar me-1"></i>
                                                {{ $product->created_at->format('M d, Y') }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                {{-- Show owner for admin --}}
                                @if(auth()->user()->isAdmin())
                                <td>
                                    <span class="badge bg-info">
                                        <i class="fas fa-user me-1"></i>{{ $product->user->name }}
                                    </span>
                                </td>
                                @endif
                                <td class="price-tag">
                                    <span class="badge bg-success fs-6">
                                        ${{ number_format($product->price, 2) }}
                                    </span>
                                </td>
                                <td>
                                    @if($product->category)
                                        <span class="category-badge {{ 'category-' . strtolower(str_replace([' ', '&'], ['-', ''], $product->category->name)) }}">
                                            <i class="fas fa-tag me-1"></i>{{ $product->category->name }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-times me-1"></i>No Category
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($product->suppliers_count > 0)
                                        <div class="suppliers-list">
                                            @foreach($product->suppliers->take(2) as $supplier)
                                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning mb-1 me-1 d-block" 
                                                      style="max-width: 150px;"
                                                      title="Cost: ${{ number_format($supplier->pivot->cost_price, 2) }} | Lead: {{ $supplier->pivot->lead_time_days }} days">
                                                    <i class="fas fa-truck me-1"></i>
                                                    <span class="text-truncate d-inline-block" style="max-width: 100px;">
                                                        {{ $supplier->name }}
                                                    </span>
                                                </span>
                                            @endforeach
                                            @if($product->suppliers_count > 2)
                                                <span class="badge bg-secondary mt-1" 
                                                      title="And {{ $product->suppliers_count - 2 }} more suppliers">
                                                    +{{ $product->suppliers_count - 2 }} more
                                                </span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="badge bg-warning bg-opacity-10 text-warning border border-warning">
                                            <i class="fas fa-exclamation-circle me-1"></i>No Suppliers
                                        </span>
                                    @endif
                                </td>
                                <td class="action-btns">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('products.show', $product) }}" 
                                           class="btn btn-sm btn-info" 
                                           title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        {{-- Hide "Edit New" button for admin --}}
                                        @if(!auth()->user()->isAdmin())
                                            <a href="{{ route('products.edit', $product) }}" 
                                                class="btn btn-sm btn-warning"
                                                title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endif
                                        <form action="{{ route('products.destroy', $product) }}" 
                                              method="POST" 
                                              class="d-inline delete-form"
                                              data-product-name="{{ $product->name }}"
                                              data-product-id="{{ $product->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>                              
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Task 09: Update pagination section using withQueryString() -->
                <!-- Pagination - Bootstrap 5 Styled -->
                @if($products->hasPages())
                    <div class="row mt-4">
                        <div class="col-12">
                            <nav aria-label="Page navigation">
                                <ul class="pagination justify-content-center">
                                    {{-- Previous Page Link --}}
                                    @if($products->onFirstPage())
                                        <li class="page-item disabled">
                                            <span class="page-link">
                                                <i class="fas fa-chevron-left me-1"></i>Previous
                                            </span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $products->withQueryString()->previousPageUrl() }}" rel="prev">
                                                <i class="fas fa-chevron-left me-1"></i>Previous
                                            </a>
                                        </li>
                                    @endif

                                    {{-- Pagination Elements --}}
                                    @foreach ($products->withQueryString()->getUrlRange(1, $products->lastPage()) as $page => $url)
                                        @if($page == $products->currentPage())
                                            <li class="page-item active">
                                                <span class="page-link">{{ $page }}</span>
                                            </li>
                                        @elseif($page <= 3 || $page > $products->lastPage() - 3 || abs($page - $products->currentPage()) <= 2)
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                            </li>
                                        @elseif($page == 4 && $products->currentPage() > 5)
                                            <li class="page-item disabled">
                                                <span class="page-link">...</span>
                                            </li>
                                        @elseif($page == $products->lastPage() - 3 && $products->currentPage() < $products->lastPage() - 4)
                                            <li class="page-item disabled">
                                                <span class="page-link">...</span>
                                            </li>
                                        @endif
                                    @endforeach

                                    {{-- Next Page Link --}}
                                    @if($products->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $products->withQueryString()->nextPageUrl() }}" rel="next">
                                                Next<i class="fas fa-chevron-right ms-1"></i>
                                            </a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <span class="page-link">
                                                Next<i class="fas fa-chevron-right ms-1"></i>
                                            </span>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    </div>
                @endif
            @else
                <div class="text-center py-5">
                    <i class="fas fa-box-open fa-4x text-muted mb-4"></i>

                    @if(request()->hasAny(['search', 'category', 'supplier']))
                        <h4>No Products Match Your Filters</h4>
                        <p class="text-muted mb-4">
                            No products found matching your criteria.
                            @if(request()->has('search'))
                                Search: "<strong>{{ request('search') }}</strong>"
                            @endif
                        </p>
                        <a href="{{ route('products.index') }}" class="btn btn-primary">
                            <i class="fas fa-redo me-2"></i>Clear Filters
                        </a>
                    @else
                        <h4>No Products Found</h4>
                        {{-- Hide "Add New" button for admin --}}
                        @if(!auth()->user()->isAdmin())
                            <p class="text-muted mb-4">Start by adding your first product</p>
                            <a href="{{ route('products.create') }}" class="btn btn-primary pulse-animation">
                                <i class="fas fa-plus me-2"></i>Add First Product
                            </a>
                        @else
                            <p class="text-muted mb-4">Wait for User To Add Their Products</p>
                        @endif
                    @endif
                </div>
            @endif
        </div>
    </div>
    
    <!-- Summary & Stats -->
    @if($products->count() > 0)
        <div class="row mt-4">
            <div class="col-12">
                <div class="alert alert-info fade-in">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div>
                                <i class="fas fa-calculator me-2"></i>
                                <strong>Page Summary:</strong>
                                Total Value: <strong>${{ number_format($products->sum('price'), 2) }}</strong> | 
                                Avg/Product: <strong>${{ number_format($products->avg('price'), 2) }}</strong> |
                                Total Suppliers: <strong>{{ $products->sum('suppliers_count') }}</strong>
                            </div>
                        </div>
                        <div class="col-md-4 text-md-end mt-2 mt-md-0">
                            <div>
                                <span class="badge bg-light text-dark me-2">
                                    <i class="fas fa-database me-1"></i>
                                    {{ $products->count() }} products
                                </span>
                                <span class="badge bg-light text-dark">
                                    <i class="fas fa-table me-1"></i>
                                    {{ $products->perPage() }} per page
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
    
    <!-- Quick Links -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card fade-in">
                <div class="card-body">
                    <h6><i class="fas fa-link me-2"></i>Quick Navigation</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('products.index', ['page' => 1]) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-fast-backward me-1"></i>First Page
                        </a>
                        @if($products->currentPage() > 1)
                            <a href="{{ route('products.index', ['page' => $products->currentPage() - 1]) }}" 
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-step-backward me-1"></i>Previous
                            </a>
                        @endif
                        @if($products->currentPage() < $products->lastPage())
                            <a href="{{ route('products.index', ['page' => $products->currentPage() + 1]) }}" 
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-step-forward me-1"></i>Next
                            </a>
                        @endif
                        <a href="{{ route('products.index', ['page' => $products->lastPage()]) }}" 
                           class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-fast-forward me-1"></i>Last Page
                        </a>
                        @if(!auth()->user()->isAdmin())
                            <a href="{{ route('products.create') }}" class="btn btn-sm btn-success ms-auto">
                                <i class="fas fa-plus-circle me-1"></i>Add New Product
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-close alerts after 5 seconds
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                const closeBtn = alert.querySelector('.btn-close');
                if (closeBtn) closeBtn.click();
            });
        }, 5000);
        
        // Add animation to table rows
        const tableRows = document.querySelectorAll('tbody tr');
        tableRows.forEach((row, index) => {
            row.style.animationDelay = `${index * 0.05}s`;
        });
        
        // Pagination active state
        const currentPage = {{ $products->currentPage() }};
        console.log(`Current Page: ${currentPage}, Total Pages: {{ $products->lastPage() }}, Showing {{ $products->count() }} of {{ $products->total() }} products`);
    });

    // From Task 09
    // Filter form auto-submit on change (optional)
    document.querySelectorAll('#filterForm select').forEach(select => {
        select.addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });
    });

    // Clear individual filter
    document.addEventListener('click', function(e) {
        if (e.target.closest('.badge a')) {
            e.preventDefault();
            const url = e.target.closest('.badge a').getAttribute('href');
            window.location.href = url;
        }
    });

    // Show active filters count
    const activeFilters = document.querySelectorAll('#filterForm select, #filterForm input').length;
    console.log(`Task 09: ${activeFilters} filter options available`);
</script>
@endpush
@endsection