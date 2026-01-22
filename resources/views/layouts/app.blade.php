<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Product Management System</title>
    
    <!-- Bootstrap 5 -->
    <link href="{{ asset('bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="{{ asset('font-awesome/css/all.min.css') }}" rel="stylesheet">

    <!-- Custom Animations CSS -->
    <link href="{{ asset('bootstrap/css/animations.css') }}" rel="stylesheet">
    <link href="{{ asset('bootstrap/css/custom.css') }}" rel="stylesheet">
    
    <!-- Custom CSS for Task 08 -->
    <style>
        .navbar-nav .nav-link {
            font-size: 0.85rem !important;
            padding: 0.4rem 0.7rem !important;
        }
        
        .navbar-nav .nav-item {
            margin-right: 2px;
        }
        
        .navbar-nav .badge {
            font-size: 0.7rem;
            padding: 0.2rem 0.4rem;
        }
        
        .dropdown-item {
            font-size: 0.85rem !important;
        }
        
        .navbar-brand {
            font-size: 1.1rem !important;
        }
        
        /* Ensure all links fit in one line */
        .navbar-collapse {
            justify-content: flex-end;
        }
        
        .navbar-nav {
            flex-wrap: nowrap;
        }
        
        /* Active link highlighting for Task 08 */
        .nav-link.active {
            background-color: rgba(13, 110, 253, 0.1);
            border-radius: 4px;
            font-weight: 600;
        }
        
        /* Flash message styling */
        .alert {
            border-left: 4px solid;
        }
        
        .alert-success {
            border-left-color: #198754;
        }
        
        .alert-danger {
            border-left-color: #dc3545;
        }
        
        .alert-info {
            border-left-color: #0dcaf0;
        }
        
        .alert-warning {
            border-left-color: #ffc107;
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Navigation - UPDATED FOR TASK 08 -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark slide-in">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                <i class="fas fa-database me-2"></i>Product System
                <small class="text-light ms-2" style="font-size: 0.8rem;">Task 08</small>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto align-items-center">
                    <!-- Home -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" 
                           href="{{ url('/') }}">
                            <i class="fas fa-home me-1"></i>Home
                        </a>
                    </li>
                    
                    <!-- Dashboard (Only for authenticated users) -->
                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" 
                               href="{{ route('dashboard') }}">
                                <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                            </a>
                        </li>
                        
                        <!-- Products -->
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" 
                               href="{{ route('products.index') }}">
                                <i class="fas fa-boxes me-1"></i>
                                @if(!auth()->user()->isAdmin())
                                    My Products
                                @else
                                    All Products
                                @endif
                            </a>
                        </li>
                        
                        <!-- Task 08: Categories Link -->
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('categories.index') ? 'active' : '' }}" 
                               href="{{ route('categories.index') }}">
                                <i class="fas fa-tags me-1"></i>Categories
                            </a>
                        </li>
                        
                        <!-- Task 08: Suppliers Link -->
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('suppliers.index') ? 'active' : '' }}" 
                               href="{{ route('suppliers.index') }}">
                                <i class="fas fa-truck me-1"></i>Suppliers
                            </a>
                        </li>
                        
                        <!-- Deprecated Feature Warning -->
                        <li class="nav-item">
                            <a class="nav-link text-warning fw-bold" 
                               href="{{ route('categories.products.show', 1) }}">
                                <i class="fas fa-exclamation-triangle me-1"></i>Deprecated
                            </a>
                        </li>
                    @endauth
                    
                    <!-- Authentication Links -->
                    @guest
                        <!-- Login & Register for guests -->
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" 
                               href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt me-1"></i>Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}" 
                               href="{{ route('register') }}">
                                <i class="fas fa-user-plus me-1"></i>Register
                            </a>
                        </li>
                    @else
                        <!-- User Dropdown for authenticated users -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" 
                               href="#" 
                               id="userDropdown" 
                               role="button" 
                               data-bs-toggle="dropdown" 
                               aria-expanded="false">
                                <i class="fas fa-user-circle me-1"></i>
                                <span class="text-truncate" style="max-width: 100px;">
                                    {{ Auth::user()->name }}
                                </span>
                                @if(Auth::user()->isAdmin())
                                    <span class="badge bg-danger ms-1">Admin</span>
                                @endif
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item {{ request()->routeIs('dashboard') ? 'active' : '' }}" 
                                       href="{{ route('dashboard') }}">
                                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item {{ request()->routeIs('profile.edit') ? 'active' : '' }}" 
                                       href="{{ route('profile.edit') }}">
                                        <i class="fas fa-user-edit me-2"></i>Profile
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container my-4 page-transition">
        <!-- Flash Messages - UPDATED FOR TASK 08 -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show fade-in mb-4">
                <div class="d-flex align-items-center">
                    <i class="fas fa-check-circle fa-lg me-3"></i>
                    <div class="flex-grow-1">
                        <h6 class="mb-1">Success!</h6>
                        <p class="mb-0">{{ session('success') }}</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show fade-in mb-4">
                <div class="d-flex align-items-center">
                    <i class="fas fa-exclamation-circle fa-lg me-3"></i>
                    <div class="flex-grow-1">
                        <h6 class="mb-1">Error!</h6>
                        <p class="mb-0">{{ session('error') }}</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif
        
        @if(session('status'))
            <div class="alert alert-info alert-dismissible fade show fade-in mb-4">
                <div class="d-flex align-items-center">
                    <i class="fas fa-info-circle fa-lg me-3"></i>
                    <div class="flex-grow-1">
                        <p class="mb-0">{{ session('status') }}</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif
        
        <!-- Validation Errors Summary - TASK 08 REQUIREMENT -->
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show fade-in mb-4">
                <div class="d-flex align-items-center">
                    <i class="fas fa-exclamation-triangle fa-lg me-3"></i>
                    <div class="flex-grow-1">
                        <h6 class="mb-2">Please fix the following errors:</h6>
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        <!-- Breadcrumb -->
        @hasSection('breadcrumb')
            <nav aria-label="breadcrumb" class="mb-3 fade-in">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    @yield('breadcrumb')
                </ol>
            </nav>
        @endif
        
        <!-- Page Content -->
        @yield('content')
    </div>

    <!-- Footer - UPDATED FOR TASK 08 -->
    <footer class="text-center text-muted py-3 border-top">
        <div class="container">
            <small>
                <span class="badge bg-primary me-2">Task 08</span>
                Product Management System • 
                @auth
                    <i class="fas fa-user ms-2 me-1"></i>{{ Auth::user()->name }}
                @else
                    <i class="fas fa-user ms-2 me-1"></i>Guest
                @endauth
                • <i class="fas fa-code ms-2 me-1"></i>Laravel {{ date('Y') }}
            </small>
        </div>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    
    <!-- Custom Animations JS -->
    <script src="{{ asset('bootstrap/js/animations.js') }}"></script>
    <script src="{{ asset('bootstrap/js/script.js') }}"></script>
    <script src="{{ asset('bootstrap/js/delete-confirm.js') }}"></script>
    
    <!-- Task 08 Custom JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-dismiss alerts after 5 seconds
            setTimeout(() => {
                document.querySelectorAll('.alert').forEach(alert => {
                    const closeBtn = alert.querySelector('.btn-close');
                    if (closeBtn) closeBtn.click();
                });
            }, 5000);
            
            // Add active class to current page in navbar
            const currentPath = window.location.pathname;
            document.querySelectorAll('.nav-link').forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.classList.add('active');
                }
            });
            
            // Responsive navbar adjustments
            function handleNavbarResize() {
                const navbar = document.querySelector('.navbar-collapse');
                const navItems = document.querySelectorAll('.navbar-nav .nav-item');
                
                if (window.innerWidth < 992) {
                    // Mobile: Remove active background for better visibility
                    document.querySelectorAll('.nav-link.active').forEach(link => {
                        link.style.backgroundColor = '';
                    });
                } else {
                    // Desktop: Restore active background
                    document.querySelectorAll('.nav-link.active').forEach(link => {
                        link.style.backgroundColor = 'rgba(13, 110, 253, 0.1)';
                    });
                }
            }
            
            // Initial call
            handleNavbarResize();
            
            // Listen for resize
            window.addEventListener('resize', handleNavbarResize);
            
            console.log('Task 08 Layout Loaded');
            console.log('Active Route:', '{{ request()->route()->getName() }}');
        });
    </script>
    
    @stack('scripts')
</body>
</html>