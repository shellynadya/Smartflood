<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SmartFlood Kabupaten Bandung')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        * {
            border-radius: 0 !important;
        }
        
        :root {
            --primary-color: #2563eb;
            --secondary-color: #64748b;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --info-color: #06b6d4;
            --bg-light: #f8fafc;
            --bg-white: #ffffff;
            --text-dark: #1e293b;
            --text-light: #64748b;
            --border-color: #e2e8f0;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: var(--bg-light);
            color: var(--text-dark);
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }
        
        header {
            background: var(--bg-white);
            border-bottom: 1px solid var(--border-color);
            padding: 16px 0;
        }
        
        header h1 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-dark);
        }
        
        footer {
            background: var(--bg-white);
            border-top: 1px solid var(--border-color);
            color: var(--text-light);
            text-align: center;
            padding: 16px 0;
            margin-top: 40px;
        }
        
        .navbar {
            background: var(--bg-white);
            border-bottom: 1px solid var(--border-color);
            padding: 0;
        }
        
        .navbar-brand {
            font-weight: 500;
            color: var(--text-dark) !important;
        }
        
        .nav-link {
            color: var(--text-light) !important;
            font-weight: 400;
            padding: 12px 16px !important;
            border-bottom: 2px solid transparent;
        }
        
        .nav-link:hover {
            color: var(--primary-color) !important;
            border-bottom-color: var(--primary-color);
            background: transparent;
        }
        
        .main-container {
            background: var(--bg-white);
            margin: 0;
            padding: 40px 20px;
            min-height: calc(100vh - 200px);
        }
        
        .auth-page {
            min-height: calc(100vh - 200px);
            display: flex;
            align-items: center;
        }
        
        .btn-primary {
            background: var(--primary-color);
            border: 1px solid var(--primary-color);
            color: white;
            font-weight: 500;
        }
        
        .btn-primary:hover {
            background: #1d4ed8;
            border-color: #1d4ed8;
        }
        
        .btn-secondary {
            background: var(--bg-white);
            border: 1px solid var(--border-color);
            color: var(--text-dark);
        }
        
        .btn-secondary:hover {
            background: var(--bg-light);
            border-color: var(--border-color);
        }
        
        .card {
            border: 1px solid var(--border-color);
            background: var(--bg-white);
            box-shadow: none;
        }
        
        .card-header {
            background: var(--bg-light);
            border-bottom: 1px solid var(--border-color);
            padding: 16px 20px;
            font-weight: 600;
        }
        
        .card-body {
            padding: 24px;
        }
        
        .form-control {
            border: 1px solid var(--border-color);
            padding: 10px 12px;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        
        .form-label {
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 8px;
        }
        
        .table {
            border: 1px solid var(--border-color);
        }
        
        .table thead {
            background: var(--bg-light);
        }
        
        .table th {
            border-bottom: 2px solid var(--border-color);
            font-weight: 600;
            color: var(--text-dark);
        }
        
        .table td {
            border-bottom: 1px solid var(--border-color);
        }
        
        .badge {
            padding: 4px 8px;
            font-weight: 500;
            font-size: 0.75rem;
        }
        
        .alert {
            border: 1px solid var(--border-color);
            border-left: 4px solid;
        }
        
        .alert-success {
            border-left-color: var(--success-color);
            background: #f0fdf4;
            color: #166534;
        }
        
        .alert-danger {
            border-left-color: var(--danger-color);
            background: #fef2f2;
            color: #991b1b;
        }
        
        .modal-content {
            border: 1px solid var(--border-color);
        }
        
        .modal-header {
            border-bottom: 1px solid var(--border-color);
        }
        
        .modal-footer {
            border-top: 1px solid var(--border-color);
        }
        
        .d-flex.gap-1 {
            gap: 0.25rem;
        }
        
        .d-flex.gap-1 form {
            margin: 0;
        }
        
        .d-flex.gap-1 .btn {
            padding: 0.25rem 0.5rem;
        }
    </style>
    @stack('styles')
</head>
<body>
    <header>
        <div class="container">
            <h1><i class="bi bi-water"></i> SmartFlood Kabupaten Bandung</h1>
        </div>
    </header>
    
    @include('partials.navbar')
    
    @if(request()->routeIs('login') || request()->routeIs('register'))
        <div class="auth-page">
            <div class="container">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert" style="max-width: 400px; margin: 0 auto 20px;">
                        <i class="bi bi-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert" style="max-width: 400px; margin: 0 auto 20px;">
                        <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @yield('content')
            </div>
        </div>
    @else
        <div class="container">
            <div class="main-container">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @yield('content')
            </div>
        </div>
    @endif
    
    <footer>
        <div class="container">
            <p class="mb-0">© 2025 Smart City Bandung</p>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script>
        // Setup CSRF token untuk AJAX request saja (tidak mengganggu form biasa)
        if (typeof $ !== 'undefined') {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
