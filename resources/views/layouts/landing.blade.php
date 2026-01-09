<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>APK Manager - Choose Your Interface</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/custom-theme.css') }}" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        body {
            background: linear-gradient(135deg, #050E3C 0%, #002455 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .landing-container {
            max-width: 900px;
            width: 100%;
            padding: 2rem;
        }
        .landing-card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }
        .landing-header {
            background: linear-gradient(135deg, #050E3C, #002455);
            color: white;
            padding: 3rem 2rem;
            text-align: center;
        }
        .landing-header h1 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        .landing-header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        .landing-body {
            padding: 3rem 2rem;
        }
        .interface-card {
            border: 2px solid #e9ecef;
            border-radius: 0.75rem;
            padding: 2rem;
            transition: all 0.3s;
            height: 100%;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        .interface-card:hover {
            border-color: #002455;
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 37, 85, 0.2);
            text-decoration: none;
            color: inherit;
        }
        .interface-card.client:hover {
            border-color: #002455;
        }
        .interface-card.developer:hover {
            border-color: #DC0000;
        }
        .interface-icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
        }
        .interface-card.client .interface-icon {
            color: #002455;
        }
        .interface-card.developer .interface-icon {
            color: #DC0000;
        }
        .interface-card h3 {
            font-size: 1.75rem;
            font-weight: bold;
            margin-bottom: 1rem;
        }
        .interface-card p {
            color: #6c757d;
            margin-bottom: 1.5rem;
        }
        .btn-enter {
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: 0.5rem;
        }
        .btn-enter.client {
            background: linear-gradient(135deg, #050E3C, #002455);
            color: white;
            border: none;
        }
        .btn-enter.client:hover {
            background: linear-gradient(135deg, #001a3d, #001d47);
            color: white;
        }
        .btn-enter.developer {
            background: linear-gradient(135deg, #DC0000, #FF3838);
            color: white;
            border: none;
        }
        .btn-enter.developer:hover {
            background: linear-gradient(135deg, #b30000, #e62e2e);
            color: white;
        }
        @media (max-width: 768px) {
            .landing-header h1 {
                font-size: 2rem;
            }
            .landing-body {
                padding: 2rem 1rem;
            }
            .interface-card {
                margin-bottom: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="landing-container">
        <div class="landing-card">
            <div class="landing-header">
                <h1><i class="fas fa-mobile-alt me-2"></i>APK Manager</h1>
                <p>Choose your interface to get started</p>
            </div>
            <div class="landing-body">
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

                <div class="row g-4">
                    <div class="col-md-6">
                        <a href="{{ route('client.index') }}" class="interface-card client">
                            <div class="text-center">
                                <div class="interface-icon">
                                    <i class="fas fa-download"></i>
                                </div>
                                <h3>Client Interface</h3>
                                <p>Browse and download available APK applications. Public access for all users.</p>
                                <button class="btn btn-enter client w-100">
                                    <i class="fas fa-arrow-right me-2"></i>Enter Client Portal
                                </button>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="{{ route('developer.login') }}" class="interface-card developer">
                            <div class="text-center">
                                <div class="interface-icon">
                                    <i class="fas fa-code"></i>
                                </div>
                                <h3>Developer Portal</h3>
                                <p>Upload and manage your APK applications. Secure access for developers.</p>
                                <button class="btn btn-enter developer w-100">
                                    <i class="fas fa-arrow-right me-2"></i>Enter Developer Portal
                                </button>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

