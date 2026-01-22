<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'Laravel')) - Authentication</title>

        <!-- Bootstrap CSS -->
        <link href="{{ asset('bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
        
        <!-- Font Awesome -->
        <link href="{{ asset('font-awesome/css/all.min.css') }}" rel="stylesheet">
        
        <!-- Auth Custom CSS -->
        <link href="{{ asset('bootstrap/css/auth.css') }}" rel="stylesheet">
        
        <!-- Your Custom CSS -->
        <link href="{{ asset('bootstrap/css/custom.css') }}" rel="stylesheet">
    </head>
    <body>
        <!-- Simple Header -->
        <nav class="navbar navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    <i class="fas fa-database me-2"></i>Product System
                </a>
                <div class="text-light">
                    <i class="fas fa-shield-alt me-1"></i>Task 07: Authentication
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="auth-wrapper">
            <div class="auth-container">
                <div class="auth-card">
                    <!-- Card Header -->
                    <div class="auth-header">
                        <div class="auth-logo">
                            <i class="fas fa-lock"></i>
                        </div>
                        <h1 class="auth-title">Product System</h1>
                        <p class="auth-subtitle">Secure Authentication</p>
                    </div>
                    
                    <!-- Page Content -->
                    <div class="auth-body">
                        {{ $slot }}
                    </div>
                    
                    <!-- Card Footer -->
                    <div class="auth-footer">
                        <p class="mb-0">
                            <a href="{{ url('/') }}" class="auth-link">
                                <i class="fas fa-home me-1"></i>Back to Home
                            </a>
                            <span class="mx-2">•</span>
                            <small>© {{ date('Y') }} Product Management System</small>
                        </p>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer - UPDATED FOR TASK 07 -->
        <footer class="text-center py-3 bg-light border-top">
            <div class="container">
                <small class="text-muted">
                    <i class="fas fa-database me-1"></i>Product Management System • 
                    Task 08: Layout & Dashboard • 
                    &copy; {{ date('Y') }}
                </small>
            </div>
        </footer>

        <!-- Bootstrap JS -->
        <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        
        <!-- Auth Custom JS -->
        <script src="{{ asset('bootstrap/js/auth.js') }}"></script>
    </body>
</html>