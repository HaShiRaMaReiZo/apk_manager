<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'APK Manager')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/custom-theme.css') }}" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
        }
        body {
            display: flex;
            flex-direction: column;
        }
        main {
            flex: 1;
        }
        .navbar-brand {
            font-weight: bold;
        }
        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border: 1px solid rgba(0, 0, 0, 0.125);
        }
        .btn-download {
            background: linear-gradient(45deg, #8FD132FC, #00916EFC);
            border: none;
            color: white;
        }
        .btn-download:hover {
            background: linear-gradient(45deg, #7BC02A, #007A5A);
            color: white;
        }
        .version-badge {
            background: linear-gradient(45deg, #008ED5FC, #008EFB);
            color: white;
        }
        .file-size {
            color: #6c757d;
            font-size: 0.9em;
        }
        .btn-primary {
            background-color: #008ED5FC !important;
            border-color: #008ED5FC !important;
            color: white !important;
        }
        .btn-primary:hover {
            background-color: #0077B8 !important;
            border-color: #0077B8 !important;
            color: white !important;
        }
        .btn-success {
            background-color: #8FD132FC;
            border-color: #8FD132FC;
        }
        .btn-success:hover {
            background-color: #7BC02A;
            border-color: #7BC02A;
        }
        .btn-info {
            background-color: #008EFB;
            border-color: #008EFB;
        }
        .btn-info:hover {
            background-color: #0077D8;
            border-color: #0077D8;
        }
        .bg-primary {
            background-color: #008ED5FC !important;
        }
        .bg-success {
            background-color: #8FD132FC !important;
        }
        .bg-info {
            background-color: #008EFB !important;
        }
        .text-primary {
            color: #008ED5FC !important;
        }
        .text-success {
            color: #8FD132FC !important;
        }
        .text-info {
            color: #008EFB !important;
        }
        .border-primary {
            border-color: #008ED5FC !important;
        }
        .border-success {
            border-color: #8FD132FC !important;
        }
        .border-info {
            border-color: #008EFB !important;
        }
        .badge.bg-primary {
            background-color: #008ED5FC !important;
        }
        .badge.bg-success {
            background-color: #8FD132FC !important;
        }
        .badge.bg-info {
            background-color: #008EFB !important;
        }
        .badge.bg-secondary {
            background-color: #00916EFC !important;
        }
        .alert-success {
            background-color: rgba(143, 209, 50, 0.1);
            border-color: #8FD132FC;
            color: #7BC02A;
        }
        .alert-info {
            background-color: rgba(0, 142, 251, 0.1);
            border-color: #008EFB;
            color: #0077D8;
        }
        .alert-primary {
            background-color: rgba(0, 142, 213, 0.1);
            border-color: #008ED5FC;
            color: #0077B8;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('user.index') }}">
                <i class="fas fa-mobile-alt me-2"></i>APK Manager
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                @if(request()->is('admin*') && session('admin_authenticated'))
                    <!-- Admin Navigation (Only when authenticated) -->
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.apks.index') }}">
                                <i class="fas fa-mobile-alt me-1"></i>Manage APKs
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.apks.create') }}">
                                <i class="fas fa-upload me-1"></i>Upload APK
                            </a>
                        </li>
                    </ul>
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('user.index') }}">
                                <i class="fas fa-eye me-1"></i>View as User
                            </a>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('admin.logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="nav-link text-light border-0 bg-transparent">
                                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                @elseif(request()->is('admin*'))
                    <!-- Admin Login Navigation -->
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <span class="nav-link text-light">
                                <i class="fas fa-shield-alt me-1"></i>Admin Access Required
                            </span>
                        </li>
                    </ul>
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('user.index') }}">
                                <i class="fas fa-arrow-left me-1"></i>Back to User View
                            </a>
                        </li>
                    </ul>
                @else
                    <!-- User Navigation -->
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('user.index') }}">
                                <i class="fas fa-home me-1"></i>Home
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('user.search') }}">
                                <i class="fas fa-search me-1"></i>Search
                            </a>
                        </li>
                    </ul>
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-cog me-1"></i>Admin Panel
                            </a>
                        </li>
                    </ul>
                @endif
            </div>
        </div>
    </nav>

    <main class="container mt-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-dark text-light text-center py-3">
        <div class="container">
            <p class="mb-0">&copy; {{ date('d.m.Y') }} APK Manager. Owned by Erick Boyle.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Auto-hide success and error messages after 3 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 3000);
            });
        });
    </script>
    
    @yield('scripts')
</body>
</html>
