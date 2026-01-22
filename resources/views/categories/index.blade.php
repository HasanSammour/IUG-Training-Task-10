@extends('layouts.app')

@section('title', 'Categories')

@section('breadcrumb')
    <li class="breadcrumb-item active"><i class="fas fa-tags"></i> Categories</li>
@endsection

@section('content')
<div class="fade-in">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="page-title">
                <i class="fas fa-tags me-2"></i>Product Categories
            </h2>
            <p class="text-muted mb-0">Browse and manage all product categories</p>
        </div>
        <div class="text-end">
            <span class="badge bg-primary me-2">
                <i class="fas fa-folder me-1"></i>{{ $totalCategories }} Categories
            </span>
            <span class="badge bg-success">
                <i class="fas fa-box me-1"></i>{{ $totalProductsInCategories }} Total Products
            </span>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card text-center h-100 slide-in border-primary">
                <div class="card-body">
                    <div class="text-primary fs-1 mb-2">
                        <i class="fas fa-tags"></i>
                    </div>
                    <h3 class="mb-2">{{ $totalCategories }}</h3>
                    <p class="text-muted mb-2">Total Categories</p>
                    <small class="text-primary">
                        <i class="fas fa-chart-pie me-1"></i>Organized system
                    </small>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center h-100 slide-in border-success" style="animation-delay: 0.1s">
                <div class="card-body">
                    <div class="text-success fs-1 mb-2">
                        <i class="fas fa-box"></i>
                    </div>
                    <h3 class="mb-2">{{ $totalProductsInCategories }}</h3>
                    <p class="text-muted mb-2">Total Products</p>
                    <small class="text-success">
                        <i class="fas fa-link me-1"></i>Across all categories
                    </small>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center h-100 slide-in border-info" style="animation-delay: 0.2s">
                <div class="card-body">
                    <div class="text-info fs-1 mb-2">
                        <i class="fas fa-calculator"></i>
                    </div>
                    <h3 class="mb-2">{{ $totalCategories > 0 ? round($totalProductsInCategories / $totalCategories, 1) : 0 }}</h3>
                    <p class="text-muted mb-2">Avg Products/Category</p>
                    <small class="text-info">
                        <i class="fas fa-balance-scale me-1"></i>Distribution average
                    </small>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Categories Grid -->
    <div class="card fade-in">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-th-large me-2"></i>All Categories
                @if($categories->total() > 12)
                    <small class="text-light">(Page {{ $categories->currentPage() }} of {{ $categories->lastPage() }})</small>
                @endif
            </h5>
            <div class="text-light">
                <i class="fas fa-sort-amount-down me-1"></i>
                Sorted by Product Count
            </div>
        </div>
        <div class="card-body">
            @if($categories->count() > 0)
                <div class="row g-4">
                    @foreach($categories as $category)
                    <div class="col-md-3 col-sm-6">
                        <div class="card category-card h-100 slide-in hover-lift">
                            <div class="card-header 
                                @if($category->name == 'Electronics') bg-primary
                                @elseif($category->name == 'Fashion') bg-danger
                                @elseif($category->name == 'Home & Garden') bg-success
                                @elseif($category->name == 'Books') bg-warning text-dark
                                @elseif($category->name == 'Sports') bg-info
                                @elseif($category->name == 'Health & Beauty') bg-purple
                                @elseif($category->name == 'Toys') bg-teal
                                @elseif($category->name == 'Automotive') bg-orange
                                @else bg-secondary @endif text-white">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0">
                                        @switch($category->name)
                                            @case('Electronics')<i class="fas fa-laptop me-1"></i>@break
                                            @case('Fashion')<i class="fas fa-tshirt me-1"></i>@break
                                            @case('Home & Garden')<i class="fas fa-home me-1"></i>@break
                                            @case('Books')<i class="fas fa-book me-1"></i>@break
                                            @case('Sports')<i class="fas fa-futbol me-1"></i>@break
                                            @case('Health & Beauty')<i class="fas fa-spa me-1"></i>@break
                                            @case('Toys')<i class="fas fa-gamepad me-1"></i>@break
                                            @case('Automotive')<i class="fas fa-car me-1"></i>@break
                                            @default<i class="fas fa-tag me-1"></i>
                                        @endswitch
                                        {{ $category->name }}
                                    </h6>
                                    <span class="badge bg-light text-dark">
                                        {{ $category->products_count }}
                                    </span>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="text-center mb-3">
                                    @switch($category->name)
                                        @case('Electronics')<i class="fas fa-laptop fa-3x text-primary"></i>@break
                                        @case('Fashion')<i class="fas fa-tshirt fa-3x text-danger"></i>@break
                                        @case('Home & Garden')<i class="fas fa-home fa-3x text-success"></i>@break
                                        @case('Books')<i class="fas fa-book fa-3x text-warning"></i>@break
                                        @case('Sports')<i class="fas fa-futbol fa-3x text-info"></i>@break
                                        @case('Health & Beauty')<i class="fas fa-spa fa-3x text-purple"></i>@break
                                        @case('Toys')<i class="fas fa-gamepad fa-3x text-teal"></i>@break
                                        @case('Automotive')<i class="fas fa-car fa-3x text-orange"></i>@break
                                        @default<i class="fas fa-tag fa-3x text-secondary"></i>
                                    @endswitch
                                </div>
                                
                                @if($category->products_count > 0)
                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-2">
                                            <i class="fas fa-boxes me-1"></i>Recent Products:
                                        </small>
                                        @foreach($category->products->take(3) as $product)
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <span class="text-truncate" style="max-width: 120px;">
                                                    <i class="fas fa-box fa-xs me-1 text-muted"></i>
                                                    {{ $product->name }}
                                                </span>
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                                    ${{ number_format($product->price, 2) }}
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                    
                                    <div class="progress mb-3" style="height: 8px;">
                                        @php
                                            $maxCount = $categories->max('products_count') ?: 1;
                                            $percentage = ($category->products_count / $maxCount) * 100;
                                        @endphp
                                        <div class="progress-bar 
                                            @if($category->name == 'Electronics') bg-primary
                                            @elseif($category->name == 'Fashion') bg-danger
                                            @elseif($category->name == 'Home & Garden') bg-success
                                            @elseif($category->name == 'Books') bg-warning
                                            @elseif($category->name == 'Sports') bg-info
                                            @elseif($category->name == 'Health & Beauty') bg-purple
                                            @elseif($category->name == 'Toys') bg-teal
                                            @elseif($category->name == 'Automotive') bg-orange
                                            @else bg-secondary @endif" 
                                            style="width: {{ $percentage }}%">
                                        </div>
                                    </div>
                                @else
                                    <div class="text-center py-3">
                                        <i class="fas fa-box-open fa-2x text-muted mb-3"></i>
                                        <p class="text-muted mb-0">No products yet</p>
                                    </div>
                                @endif
                            </div>
                            <div class="card-footer bg-light">
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <i class="fas fa-chart-bar me-1"></i>
                                        {{ $percentage > 0 ? number_format($percentage, 1) : 0 }}% of max
                                    </small>
                                    <a href="{{ route('categories.products.show', $category) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <!-- Pagination -->
                @if($categories->hasPages())
                <div class="row mt-4">
                    <div class="col-12">
                        <nav aria-label="Page navigation">
                            <ul class="pagination justify-content-center">
                                @if($categories->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">
                                            <i class="fas fa-chevron-left"></i> Previous
                                        </span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $categories->previousPageUrl() }}" rel="prev">
                                            <i class="fas fa-chevron-left"></i> Previous
                                        </a>
                                    </li>
                                @endif

                                @foreach(range(1, min(5, $categories->lastPage())) as $page)
                                    @if($page == $categories->currentPage())
                                        <li class="page-item active">
                                            <span class="page-link">{{ $page }}</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $categories->url($page) }}">{{ $page }}</a>
                                        </li>
                                    @endif
                                @endforeach

                                @if($categories->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $categories->nextPageUrl() }}" rel="next">
                                            Next <i class="fas fa-chevron-right"></i>
                                        </a>
                                    </li>
                                @else
                                    <li class="page-item disabled">
                                        <span class="page-link">
                                            Next <i class="fas fa-chevron-right"></i>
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
                    <i class="fas fa-tags fa-4x text-muted mb-4"></i>
                    <h4>No Categories Found</h4>
                    <p class="text-muted mb-4">Run the CategorySeeder to populate categories</p>
                    <div class="alert alert-info mx-auto" style="max-width: 400px;">
                        <i class="fas fa-terminal me-2"></i>
                        <code>php artisan db:seed --class=CategorySeeder</code>
                    </div>
                </div>
            @endif
        </div>
    </div>
    
    <!-- Distribution Chart -->
    @if($categories->count() > 0)
    <div class="card mt-4 fade-in">
        <div class="card-header bg-light">
            <h5 class="mb-0">
                <i class="fas fa-chart-pie me-2 text-info"></i>Category Distribution
            </h5>
        </div>
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="category-chart">
                        @foreach($categories->take(8) as $category)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span>
                                    @switch($category->name)
                                        @case('Electronics')<i class="fas fa-laptop me-1 text-primary"></i>@break
                                        @case('Fashion')<i class="fas fa-tshirt me-1 text-danger"></i>@break
                                        @case('Home & Garden')<i class="fas fa-home me-1 text-success"></i>@break
                                        @case('Books')<i class="fas fa-book me-1 text-warning"></i>@break
                                        @case('Sports')<i class="fas fa-futbol me-1 text-info"></i>@break
                                        @case('Health & Beauty')<i class="fas fa-spa me-1 text-purple"></i>@break
                                        @case('Toys')<i class="fas fa-gamepad me-1 text-teal"></i>@break
                                        @case('Automotive')<i class="fas fa-car me-1 text-orange"></i>@break
                                        @default<i class="fas fa-tag me-1 text-secondary"></i>
                                    @endswitch
                                    {{ $category->name }}
                                </span>
                                <span class="fw-bold">
                                    {{ $category->products_count }}
                                    <small class="text-muted">
                                        ({{ $totalProductsInCategories > 0 ? number_format(($category->products_count / $totalProductsInCategories) * 100, 1) : 0 }}%)
                                    </small>
                                </span>
                            </div>
                            <div class="progress" style="height: 12px;">
                                @php
                                    $percentage = $totalProductsInCategories > 0 
                                        ? ($category->products_count / $totalProductsInCategories) * 100 
                                        : 0;
                                @endphp
                                <div class="progress-bar 
                                    @if($category->name == 'Electronics') bg-primary
                                    @elseif($category->name == 'Fashion') bg-danger
                                    @elseif($category->name == 'Home & Garden') bg-success
                                    @elseif($category->name == 'Books') bg-warning
                                    @elseif($category->name == 'Sports') bg-info
                                    @elseif($category->name == 'Health & Beauty') bg-purple
                                    @elseif($category->name == 'Toys') bg-teal
                                    @elseif($category->name == 'Automotive') bg-orange
                                    @else bg-secondary @endif" 
                                    style="width: {{ $percentage }}%">
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-md-4 text-center">
                    <div class="display-1 text-muted opacity-25">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <h5>Product Distribution</h5>
                    <p class="text-muted">Across {{ $totalCategories }} categories</p>
                    <div class="alert alert-info">
                        <i class="fas fa-lightbulb me-2"></i>
                        <small>Top category has {{ $categories->max('products_count') }} products</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@push('styles')
<style>
    .category-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .hover-lift:hover {
        transform: translateY(-5px);
        transition: transform 0.3s ease;
    }
    
    .category-chart .progress {
        border-radius: 5px;
        overflow: hidden;
    }
    
    .progress-bar {
        border-radius: 5px;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add animation to cards
        const cards = document.querySelectorAll('.category-card.slide-in');
        cards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.05}s`;
        });
        
        // Add hover effect
        const categoryCards = document.querySelectorAll('.category-card');
        categoryCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    });
</script>
@endpush
@endsection