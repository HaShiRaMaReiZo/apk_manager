@extends('layouts.app')

@section('title', 'Admin Login - APK Manager')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <i class="fas fa-shield-alt text-primary" style="font-size: 3rem;"></i>
                    <h3 class="mt-3 mb-0">Admin Login</h3>
                    <p class="text-muted">Enter admin password to continue</p>
                </div>

                <form method="POST" action="{{ route('admin.auth') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Admin Password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               id="password" name="password" required autofocus>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </button>
                    </div>
                </form>
                
                <div class="text-center mt-4">
                    <a href="{{ route('user.index') }}" class="text-decoration-none">
                        <i class="fas fa-arrow-left me-1"></i>Back to User View
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
