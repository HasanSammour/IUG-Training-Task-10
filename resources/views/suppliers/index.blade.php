@extends('layouts.app')

@section('title', 'Suppliers')

@section('breadcrumb')
    <li class="breadcrumb-item active"><i class="fas fa-truck"></i> Suppliers</li>
@endsection

@section('content')
<div class="fade-in">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="page-title">
                <i class="fas fa-truck me-2"></i>Product Suppliers
            </h2>
            <p class="text-muted mb-0">Manage all product suppliers and their relationships</p>
        </div>
        <div class="text-end">
            <span class="badge bg-warning me-2">
                <i class="fas fa-industry me-1"></i>{{ $totalSuppliers }} Suppliers
            </span>
            <span class="badge bg-info">
                <i class="fas fa-link me-1"></i>{{ $totalProductsLinked }} Product Links
            </span>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card text-center h-100 slide-in border-warning">
                <div class="card-body">
                    <div class="text-warning fs-1 mb-2">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h3 class="mb-2">{{ $totalSuppliers }}</h3>
                    <p class="text-muted mb-2">Total Suppliers</p>
                    <small class="text-warning">
                        <i class="fas fa-warehouse me-1"></i>Active providers
                    </small>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center h-100 slide-in border-primary" style="animation-delay: 0.1s">
                <div class="card-body">
                    <div class="text-primary fs-1 mb-2">
                        <i class="fas fa-link"></i>
                    </div>
                    <h3 class="mb-2">{{ $totalProductsLinked }}</h3>
                    <p class="text-muted mb-2">Product Links</p>
                    <small class="text-primary">
                        <i class="fas fa-network-wired me-1"></i>Total relationships
                    </small>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-center h-100 slide-in border-success" style="animation-delay: 0.2s">
                <div class="card-body">
                    <div class="text-success fs-1 mb-2">
                        <i class="fas fa-calculator"></i>
                    </div>
                    <h3 class="mb-2">{{ $totalSuppliers > 0 ? round($totalProductsLinked / $totalSuppliers, 1) : 0 }}</h3>
                    <p class="text-muted mb-2">Avg Products/Supplier</p>
                    <small class="text-success">
                        <i class="fas fa-chart-line me-1"></i>Engagement rate
                    </small>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Suppliers Grid -->
    <div class="card fade-in">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-industry me-2"></i>All Suppliers
                @if($suppliers->total() > 12)
                    <small class="text-light">(Page {{ $suppliers->currentPage() }} of {{ $suppliers->lastPage() }})</small>
                @endif
            </h5>
            <div class="text-light">
                <i class="fas fa-sort-amount-down me-1"></i>
                Sorted by Product Count
            </div>
        </div>
        <div class="card-body">
            @if($suppliers->count() > 0)
                <div class="row g-4">
                    @foreach($suppliers as $supplier)
                    <div class="col-md-4 col-sm-6">
                        <div class="card supplier-card h-100 slide-in hover-lift">
                            <div class="card-header bg-warning text-dark">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0">
                                        <i class="fas fa-truck me-1"></i>
                                        {{ $supplier->name }}
                                    </h6>
                                    <span class="badge bg-dark">
                                        {{ $supplier->products_count }}
                                        <i class="fas fa-box ms-1"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- Supplier Info -->
                                <div class="text-center mb-3">
                                    <div class="supplier-icon mb-3">
                                        <i class="fas fa-industry fa-3x text-warning"></i>
                                    </div>
                                    <div class="supplier-contact">
                                        <p class="mb-2">
                                            <i class="fas fa-envelope me-2 text-primary"></i>
                                            <a href="mailto:{{ $supplier->email }}" class="text-decoration-none">
                                                {{ $supplier->email }}
                                            </a>
                                        </p>
                                    </div>
                                </div>
                                
                                @if($supplier->products_count > 0)
                                    <!-- Recent Products -->
                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-2">
                                            <i class="fas fa-boxes me-1"></i>Recent Products Supplied:
                                        </small>
                                        @foreach($supplier->products as $product)
                                            <div class="d-flex justify-content-between align-items-center mb-2 p-2 border rounded hover-light">
                                                <div>
                                                    <span class="d-block">
                                                        <i class="fas fa-box fa-xs me-1 text-muted"></i>
                                                        {{ $product->name }}
                                                    </span>
                                                    <small class="text-muted">
                                                        @if($product->category)
                                                            <i class="fas fa-tag me-1"></i>{{ $product->category->name }}
                                                        @endif
                                                    </small>
                                                </div>
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                                    ${{ number_format($product->price, 2) }}
                                                </span>
                                            </div>
                                        @endforeach
                                        
                                        @if($supplier->products_count > 2)
                                            <div class="text-center">
                                                <small class="text-muted">
                                                    <i class="fas fa-ellipsis-h me-1"></i>
                                                    And {{ $supplier->products_count - 2 }} more products
                                                </small>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <!-- Performance Bar -->
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <small class="text-muted">Supplier Engagement</small>
                                            <small class="text-warning fw-bold">
                                                @php
                                                    $maxCount = $suppliers->max('products_count') ?: 1;
                                                    $percentage = ($supplier->products_count / $maxCount) * 100;
                                                @endphp
                                                {{ number_format($percentage, 1) }}%
                                            </small>
                                        </div>
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar bg-warning" style="width: {{ $percentage }}%"></div>
                                        </div>
                                    </div>
                                @else
                                    <div class="text-center py-4">
                                        <i class="fas fa-truck-loading fa-2x text-muted mb-3"></i>
                                        <p class="text-muted mb-2">No products linked yet</p>
                                        <small class="text-warning">
                                            <i class="fas fa-exclamation-circle me-1"></i>
                                            This supplier is not linked to any products
                                        </small>
                                    </div>
                                @endif
                            </div>
                            <div class="card-footer bg-light">
                                <div class="row text-center">
                                    <div class="col-6">
                                        <div class="text-primary fw-bold">{{ $supplier->products_count }}</div>
                                        <small class="text-muted">Products</small>
                                    </div>
                                    <div class="col-6">
                                        <div class="text-success fw-bold">
                                            @php
                                                $avgPrice = $supplier->products_count > 0 
                                                    ? $supplier->products->avg('price') 
                                                    : 0;
                                            @endphp
                                            ${{ number_format($avgPrice, 2) }}
                                        </div>
                                        <small class="text-muted">Avg Price</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <!-- Pagination -->
                @if($suppliers->hasPages())
                <div class="row mt-4">
                    <div class="col-12">
                        <nav aria-label="Page navigation">
                            <ul class="pagination justify-content-center">
                                @if($suppliers->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">
                                            <i class="fas fa-chevron-left"></i> Previous
                                        </span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $suppliers->previousPageUrl() }}" rel="prev">
                                            <i class="fas fa-chevron-left"></i> Previous
                                        </a>
                                    </li>
                                @endif

                                @foreach(range(1, min(5, $suppliers->lastPage())) as $page)
                                    @if($page == $suppliers->currentPage())
                                        <li class="page-item active">
                                            <span class="page-link">{{ $page }}</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $suppliers->url($page) }}">{{ $page }}</a>
                                        </li>
                                    @endif
                                @endforeach

                                @if($suppliers->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $suppliers->nextPageUrl() }}" rel="next">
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
                    <i class="fas fa-truck fa-4x text-muted mb-4"></i>
                    <h4>No Suppliers Found</h4>
                    <p class="text-muted mb-4">Run the SupplierSeeder to populate suppliers</p>
                    <div class="alert alert-warning mx-auto" style="max-width: 400px;">
                        <i class="fas fa-terminal me-2"></i>
                        <code>php artisan db:seed --class=SupplierSeeder</code>
                    </div>
                </div>
            @endif
        </div>
    </div>
    
    <!-- Supplier Statistics -->
    <!-- Supplier Statistics - ALL SUPPLIERS -->
    @if($suppliers->count() > 0)
    <div class="row mt-4">
        <div class="col-md-8">
            <div class="card fade-in">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar me-2 text-info"></i>Supplier Performance Chart
                    </h5>
                    <small class="text-muted">
                        Showing all {{ $suppliers->count() }} suppliers
                    </small>
                </div>
                <div class="card-body">
                    <div class="supplier-performance">
                        @foreach($suppliers as $supplier)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-truncate" style="max-width: 200px;">
                                    <i class="fas fa-truck me-1 text-warning"></i>
                                    {{ $supplier->name }}
                                </span>
                                <span class="fw-bold">
                                    {{ $supplier->products_count }}
                                    <small class="text-muted">
                                        ({{ $totalProductsLinked > 0 ? number_format(($supplier->products_count / $totalProductsLinked) * 100, 1) : 0 }}%)
                                    </small>
                                </span>
                            </div>
                            <div class="progress" style="height: 12px;">
                                @php
                                    $percentage = $totalProductsLinked > 0 
                                        ? ($supplier->products_count / $totalProductsLinked) * 100 
                                        : 0;
                                @endphp
                                <div class="progress-bar bg-warning" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Pagination for Performance Chart -->
                    @if($suppliers->hasPages())
                    <div class="mt-4 pt-3 border-top">
                        <nav aria-label="Supplier chart pagination">
                            <ul class="pagination justify-content-center pagination-sm">
                                @if($suppliers->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">
                                            <i class="fas fa-chevron-left fa-xs"></i>
                                        </span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $suppliers->previousPageUrl() }}#supplier-performance" rel="prev">
                                            <i class="fas fa-chevron-left fa-xs"></i>
                                         </a>
                                     </li>
                                @endif

                                @foreach(range(1, min(5, $suppliers->lastPage())) as $page)
                                    @if($page == $suppliers->currentPage())
                                        <li class="page-item active">
                                            <span class="page-link">{{ $page }}</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $suppliers->url($page) }}#supplier-performance">{{ $page }}</a>
                                            </li>
                                    @endif
                                @endforeach

                                @if($suppliers->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $suppliers->nextPageUrl() }}#supplier-performance" rel="next">
                                            <i class="fas fa-chevron-right fa-xs"></i>
                                        </a>
                                    </li>
                                @else
                                    <li class="page-item disabled">
                                        <span class="page-link">
                                            <i class="fas fa-chevron-right fa-xs"></i>
                                        </span>
                                    </li>
                                @endif
                            </ul>
                        </nav>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card fade-in" style="animation-delay: 0.1s">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2 text-success"></i>Quick Stats
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-center py-3">
                        <div class="display-1 text-warning opacity-25 mb-3">
                            <i class="fas fa-truck"></i>
                        </div>
                        <div class="alert alert-warning mt-3">
                            <i class="fas fa-chart-pie me-2"></i>
                            <strong>Performance Summary:</strong>
                            <div class="row mt-2">
                                <div class="col-6">
                                    <small class="d-block text-muted">Total Suppliers</small>
                                    <span class="fw-bold">{{ $totalSuppliers }}</span>
                                </div>
                                <div class="col-6">
                                    <small class="d-block text-muted">Total Links</small>
                                    <span class="fw-bold">{{ $totalProductsLinked }}</span>
                                </div>
                            </div>
                            
                            @if($suppliers->count() > 0)
                            <div class="mt-2 pt-2 border-top">
                                <small class="text-muted d-block">Top Supplier:</small>
                                <span class="fw-bold">{{ $suppliers->first()->name }}</span>
                                <small class="d-block text-muted">
                                    with {{ $suppliers->first()->products_count }} products
                                </small>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@push('styles')
<style>
    .supplier-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .supplier-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .hover-lift:hover {
        transform: translateY(-5px);
        transition: transform 0.3s ease;
    }
    
    .hover-light:hover {
        background-color: rgba(0, 0, 0, 0.03);
        transition: background-color 0.3s ease;
    }
    
    .supplier-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #fff9e6 0%, #fff3cd 100%);
        border-radius: 50%;
        border: 3px solid #ffc107;
    }
    
    .supplier-performance .progress {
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
        const cards = document.querySelectorAll('.supplier-card.slide-in');
        cards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.05}s`;
        });
        
        // Add hover effect
        const supplierCards = document.querySelectorAll('.supplier-card');
        supplierCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
        
        // Add hover effect to product items
        const productItems = document.querySelectorAll('.hover-light');
        productItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.backgroundColor = 'rgba(0, 0, 0, 0.03)';
            });
            item.addEventListener('mouseleave', function() {
                this.style.backgroundColor = '';
            });
        });
    });
</script>
@endpush
@endsection