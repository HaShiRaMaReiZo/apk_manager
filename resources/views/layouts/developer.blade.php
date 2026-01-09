<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Developer Portal - APK Manager')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/custom-theme.css') }}" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
            background-color: #f8f9fa;
        }
        body {
            display: flex;
            flex-direction: column;
        }
        main {
            flex: 1;
            padding-top: 2rem;
        }
        .developer-navbar {
            background: linear-gradient(135deg, #050E3C, #002455) !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        .card {
            box-shadow: 0 0.125rem 0.5rem rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.125);
        }
        .btn-primary {
            background-color: #002455 !important;
            border-color: #002455 !important;
            color: white !important;
        }
        .btn-primary:hover {
            background-color: #001d47 !important;
            border-color: #001d47 !important;
            color: white !important;
        }
        .btn-danger, .btn-red {
            background-color: #DC0000 !important;
            border-color: #DC0000 !important;
            color: white !important;
        }
        .btn-danger:hover, .btn-red:hover {
            background-color: #b30000 !important;
            border-color: #b30000 !important;
            color: white !important;
        }
        .version-badge {
            background: linear-gradient(45deg, #050E3C, #002455) !important;
            color: white !important;
        }
        footer {
            background: linear-gradient(135deg, #050E3C, #002455) !important;
            color: white;
            margin-top: auto;
        }
        .sidebar-link {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            padding: 0.5rem 1rem;
            display: block;
            border-radius: 0.25rem;
            transition: all 0.2s;
        }
        .sidebar-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
        }
        .sidebar-link.active {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
        }
        .navbar-nav {
            align-items: center;
        }
        .navbar-nav .nav-item {
            display: flex;
            align-items: center;
        }
        .navbar-nav .nav-link {
            display: flex;
            align-items: center;
            padding: 0.5rem 1rem;
        }
        .navbar-nav form {
            height: 100%;
            display: flex;
            align-items: center;
        }
        .navbar-nav form button {
            padding: 0.5rem 1rem;
            height: auto;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark developer-navbar">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('developer.dashboard') }}">
                <i class="fas fa-code me-2"></i>Developer Portal
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center" href="{{ route('developer.dashboard') }}">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center" href="{{ route('developer.apks.index') }}">
                            <i class="fas fa-mobile-alt me-1"></i>Manage APKs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center" href="{{ route('developer.apks.create') }}">
                            <i class="fas fa-upload me-1"></i>Upload APK
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center" href="{{ route('client.index') }}">
                            <i class="fas fa-eye me-1"></i>View Client Interface
                        </a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('developer.logout') }}" class="d-flex align-items-center h-100">
                            @csrf
                            <button type="submit" class="nav-link text-light border-0 bg-transparent d-flex align-items-center px-3" style="cursor: pointer;">
                                <i class="fas fa-sign-out-alt me-1"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container">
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

    <footer class="bg-dark text-light text-center py-3 mt-5">
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} APK Manager - Developer Portal. Owned by Erick Boyle.</p>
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

