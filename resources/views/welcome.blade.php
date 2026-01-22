@extends('layouts.app')

@section('title', 'Product Management System')

@section('content')
<div class="row fade-in">
    <div class="col-12">
        <!-- Hero Header -->
        <div class="text-center mb-5">
            <div class="mb-4">
                <i class="fas fa-database fa-4x text-primary mb-4"></i>
                <h1 class="display-4 fw-bold mb-3">Product Management System</h1>
                <p class="lead text-muted mb-4">
                    Laravel Application - Task 10: Product Image Upload
                </p>
            </div>
            
            <!-- Authentication Status -->
            @auth
            <div class="card border-success mb-4 mx-auto" style="max-width: 500px;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-center">
                        <div class="bg-success rounded-circle p-2 me-3">
                            <i class="fas fa-user-check text-white"></i>
                        </div>
                        <div class="text-start">
                            <h5 class="mb-1">Welcome, {{ Auth::user()->name }}!</h5>
                            <small class="text-muted">
                                <i class="fas fa-shield-alt me-1"></i>Logged in • 
                                <i class="fas fa-{{ Auth::user()->isAdmin() ? 'crown text-warning' : 'user' }} ms-2 me-1"></i>
                                {{ Auth::user()->isAdmin() ? 'Administrator' : 'Regular User' }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="card border-warning mb-4 mx-auto" style="max-width: 500px;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-center">
                        <div class="bg-warning rounded-circle p-2 me-3">
                            <i class="fas fa-lock text-dark"></i>
                        </div>
                        <div class="text-start">
                            <h5 class="mb-1">Authentication Required</h5>
                            <small class="text-muted">
                                <i class="fas fa-sign-in-alt me-1"></i>Login or register to access the system
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            @endauth
        </div>
        
        <!-- Task Progress Cards - UPDATED FOR TASK 10 -->
        <div class="row mb-5">
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-primary slide-in">
                    <div class="card-header bg-primary text-white">
                        <div class="d-flex align-items-center">
                            <div class="task-number-bg bg-white text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px; font-size: 11px">
                                <strong>03-09</strong>
                            </div>
                            <div>
                                <h5 class="mb-0">Completed Tasks</h5>
                                <small>All implemented</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="feature-list">
                            <div class="d-flex align-items-start mb-3">
                                <div class="feature-icon bg-primary bg-opacity-10 p-2 rounded me-3">
                                    <i class="fas fa-check-circle text-success"></i>
                                </div>
                                <div>
                                    <h6>Task 03-04: CRUD & Validation</h6>
                                    <small class="text-muted">Products with form requests</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-start mb-3">
                                <div class="feature-icon bg-primary bg-opacity-10 p-2 rounded me-3">
                                    <i class="fas fa-check-circle text-success"></i>
                                </div>
                                <div>
                                    <h6>Task 05: Categories (1-M)</h6>
                                    <small class="text-muted">Product categorization system</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-start mb-3">
                                <div class="feature-icon bg-primary bg-opacity-10 p-2 rounded me-3">
                                    <i class="fas fa-check-circle text-success"></i>
                                </div>
                                <div>
                                    <h6>Task 06: Suppliers (M-M)</h6>
                                    <small class="text-muted">Pivot data with cost & lead time</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-start mb-3">
                                <div class="feature-icon bg-primary bg-opacity-10 p-2 rounded me-3">
                                    <i class="fas fa-check-circle text-success"></i>
                                </div>
                                <div>
                                    <h6>Task 07: Authentication</h6>
                                    <small class="text-muted">User ownership & authorization</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-start mb-3">
                                <div class="feature-icon bg-primary bg-opacity-10 p-2 rounded me-3">
                                    <i class="fas fa-check-circle text-success"></i>
                                </div>
                                <div>
                                    <h6>Task 08: Layout & Dashboard</h6>
                                    <small class="text-muted">Unified layout with statistics</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-start">
                                <div class="feature-icon bg-primary bg-opacity-10 p-2 rounded me-3">
                                    <i class="fas fa-check-circle text-success"></i>
                                </div>
                                <div>
                                    <h6>Task 09: Advanced Filters</h6>
                                    <small class="text-muted">Search, filter & sorting system</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-danger slide-in pulse-animation" style="animation-delay: 0.1s">
                    <div class="card-header bg-danger text-white">
                        <div class="d-flex align-items-center">
                            <div class="task-number-bg bg-white text-danger rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <strong>10</strong>
                            </div>
                            <div>
                                <h5 class="mb-0">Current Task</h5>
                                <small>Product Image Upload</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="feature-list">
                            <div class="d-flex align-items-start mb-3">
                                <div class="feature-icon bg-info bg-opacity-10 p-2 rounded me-3">
                                    <i class="fas fa-images text-info"></i> 
                                </div>
                                <div>
                                    <h6>Image Upload System</h6>
                                    <small class="text-muted">Upload & manage product images</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-start mb-3">
                                <div class="feature-icon bg-warning bg-opacity-10 p-2 rounded me-3">
                                    <i class="fas fa-hdd text-warning"></i>
                                </div>
                                <div>
                                    <h6>Laravel Storage</h6>
                                    <small class="text-muted">Secure file storage with symlinks</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-start mb-3">
                                <div class="feature-icon bg-success bg-opacity-10 p-2 rounded me-3">
                                    <i class="fas fa-eye text-success"></i>
                                </div>
                                <div>
                                    <h6>Image Preview</h6>
                                    <small class="text-muted">Real-time image preview</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-start">
                                <div class="feature-icon bg-primary bg-opacity-10 p-2 rounded me-3">
                                    <i class="fas fa-database text-primary"></i>
                                </div>
                                <div>
                                    <h6>Factory Defaults</h6>
                                    <small class="text-muted">Default images for seeded products</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-danger bg-opacity-10">
                        <small><i class="fas fa-star me-1 text-warning"></i>Currently Implementing</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-success slide-in" style="animation-delay: 0.2s">
                    <div class="card-header bg-success text-white">
                        <div class="d-flex align-items-center">
                            <div class="task-number-bg bg-white text-success rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <strong>✓</strong>
                            </div>
                            <div>
                                <h5 class="mb-0">Live Features</h5>
                                <small>Ready to use</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6 mb-3">
                                <div class="bg-light p-3 rounded">
                                    <i class="fas fa-image fa-2x text-info mb-2"></i>
                                    <h6>Image Upload</h6>
                                    <small class="text-muted">Product images</small>
                                </div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="bg-light p-3 rounded">
                                    <i class="fas fa-filter fa-2x text-primary mb-2"></i>
                                    <h6>Advanced Filters</h6>
                                    <small class="text-muted">Search & sort system</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-light p-3 rounded">
                                    <i class="fas fa-tags fa-2x text-success mb-2"></i>
                                    <h6>Categories</h6>
                                    <small class="text-muted">Organized system</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-light p-3 rounded">
                                    <i class="fas fa-truck fa-2x text-warning mb-2"></i>
                                    <h6>Suppliers</h6>
                                    <small class="text-muted">Supply chain management</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Access -->
        <div class="card mb-5 fade-in">
            <div class="card-header bg-gradient-primary text-black">
                <h4 class="mb-0">
                    <i class="fas fa-rocket me-2"></i>Quick System Access
                </h4>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @auth
                        <div class="col-md-3 col-6">
                            <a href="{{ route('dashboard') }}" class="card text-decoration-none h-100 border-primary hover-lift">
                                <div class="card-body text-center py-4">
                                    <div class="display-5 text-primary mb-3">
                                        <i class="fas fa-tachometer-alt"></i>
                                    </div>
                                    <h5>Dashboard</h5>
                                    <p class="text-muted mb-0">System overview</p>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-md-3 col-6">
                            <a href="{{ route('products.index') }}" class="card text-decoration-none h-100 border-success hover-lift">
                                <div class="card-body text-center py-4">
                                    <div class="display-5 text-success mb-3">
                                        <i class="fas fa-image"></i>
                                    </div>
                                    @if(!auth()->user()->isAdmin())
                                        <h5>My Products</h5>
                                        <p class="text-muted mb-0">With image gallery</p>
                                    @else
                                        <h5>All Products</h5>
                                        <p class="text-muted mb-0">View all images</p>
                                    @endif
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-md-3 col-6">
                            <a href="{{ route('products.create') }}" class="card text-decoration-none h-100 border-info hover-lift">
                                <div class="card-body text-center py-4">
                                    <div class="display-5 text-info mb-3">
                                        <i class="fas fa-plus-circle"></i>
                                    </div>
                                    @if(!auth()->user()->isAdmin())
                                        <h5>Add Product</h5>
                                        <p class="text-muted mb-0">With image upload</p>
                                    @else
                                        <h5>Products</h5>
                                        <p class="text-muted mb-0">Browse all</p>
                                    @endif
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-md-3 col-6">
                            <a href="{{ route('suppliers.index') }}" class="card text-decoration-none h-100 border-warning hover-lift">
                                <div class="card-body text-center py-4">
                                    <div class="display-5 text-warning mb-3">
                                        <i class="fas fa-truck"></i>
                                    </div>
                                    <h5>Suppliers</h5>
                                    <p class="text-muted mb-0">View all suppliers</p>
                                </div>
                            </a>
                        </div>
                    @else
                        <div class="col-md-6">
                            <a href="{{ route('login') }}" class="card text-decoration-none h-100 border-primary hover-lift">
                                <div class="card-body text-center py-5">
                                    <div class="display-4 text-primary mb-3">
                                        <i class="fas fa-sign-in-alt"></i>
                                    </div>
                                    <h4>Login</h4>
                                    <p class="text-muted mb-0">Access your account</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('register') }}" class="card text-decoration-none h-100 border-success hover-lift">
                                <div class="card-body text-center py-5">
                                    <div class="display-4 text-success mb-3">
                                        <i class="fas fa-user-plus"></i>
                                    </div>
                                    <h4>Register</h4>
                                    <p class="text-muted mb-0">Create new account</p>
                                </div>
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
        
        <!-- System Info -->
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card h-100 fade-in">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">
                            <i class="fas fa-code me-2 text-primary"></i>Technical Implementation
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="bg-light p-3 rounded mb-3">
                            <code class="d-block mb-2">Task 10: Laravel Storage System</code>
                            <code class="d-block mb-2">Task 10: File validation & image processing</code>
                            <code class="d-block mb-2">Task 10: Storage symlinks & accessor methods</code>
                            <code class="d-block">Task 10: Factory default images</code>
                        </div>
                        <small class="text-muted">
                            <i class="fas fa-lightbulb me-1"></i>
                            Built with Laravel Storage, File Uploads, and Accessor methods
                        </small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 mb-4">
                <div class="card h-100 fade-in" style="animation-delay: 0.1s">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">
                            <i class="fas fa-tasks me-2 text-success"></i>Task 10 Features
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info mb-3">
                            <h6><i class="fas fa-image me-2"></i>New in Task 10:</h6>
                            <small class="mb-0 d-block">• Product image upload system</small>
                            <small class="mb-0 d-block">• Laravel Storage with symlinks</small>
                            <small class="mb-0 d-block">• Real-time image preview</small>
                            <small class="mb-0 d-block">• Factory default images</small>
                            <small class="mb-0 d-block">• Image validation & size limits</small>
                        </div>
                        <div class="alert alert-success">
                            <h6><i class="fas fa-shield-alt me-2"></i>Security Features:</h6>
                            <small class="mb-0 d-block">• File type validation (jpg, png, gif, webp)</small>
                            <small class="mb-0 d-block">• 2MB file size limit</small>
                            <small class="mb-0 d-block">• Secure storage with symlinks</small>
                            <small class="mb-0 d-block">• Automatic placeholder fallback</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="text-center mt-4 fade-in">
            @auth
                <div class="btn-group" role="group">
                    <a href="{{ route('products.create') }}" class="btn btn-info btn-lg">
                        <i class="fas fa-plus-circle me-2"></i>Test Image Upload
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-image me-2"></i>View Product Images
                    </a>
                    <a href="{{ route('dashboard') }}" class="btn btn-success btn-lg">
                        <i class="fas fa-tachometer-alt me-2"></i>View Dashboard
                    </a>
                </div>
            @else
                <div class="btn-group" role="group">
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-sign-in-alt me-2"></i>Login to System
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-success btn-lg">
                        <i class="fas fa-user-plus me-2"></i>Register Account
                    </a>
                </div>
            @endauth
        </div>
    </div>
</div>

@push('styles')
<style>
    .task-number-bg {
        width: 35px !important;
        height: 35px !important;
        font-size: 11px !important;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .task-number-bg strong {
        font-size: 11px !important;
        line-height: 1;
    }
    
    .feature-list .feature-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .hover-lift:hover {
        transform: translateY(-5px);
        transition: transform 0.3s ease;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    
    .pulse-animation {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.4); }
        70% { box-shadow: 0 0 0 10px rgba(220, 53, 69, 0); }
        100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
    }
    
    .card.border-danger {
        border-width: 2px;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add animation to cards
        const cards = document.querySelectorAll('.slide-in');
        cards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
        });
        
        // Add hover effects
        const hoverCards = document.querySelectorAll('.hover-lift');
        hoverCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
        
        console.log('Task 10 Home Page Loaded - Image Upload System Ready');
        console.log('Image features: Upload, Preview, Storage, Factory defaults');
    });
</script>
@endpush
@endsection