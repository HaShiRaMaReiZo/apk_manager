@extends('layouts.client')

@section('title', $apk->app_name . ' - APK Manager')

@section('content')
<div class="row">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('client.index') }}" class="text-decoration-none">
                        <i class="fas fa-home me-1"></i>Home
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('client.folder', $apk->folder) }}" class="text-decoration-none">{{ $apk->folder }}</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">{{ $apk->app_name }}</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex align-items-start mb-4">
                    <div class="bg-primary rounded-circle p-4 me-4">
                        <i class="fas fa-mobile-alt text-white fs-2"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h1 class="h3 mb-2">{{ $apk->app_name }}</h1>
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge version-badge me-2">v{{ $apk->version_name }}</span>
                            <span class="badge bg-secondary me-2">{{ $apk->file_size_human }}</span>
                            <small class="text-muted">
                                <i class="fas fa-download me-1"></i>
                                {{ $apk->download_count }} {{ Str::plural('download', $apk->download_count) }}
                            </small>
                        </div>
                        <p class="text-muted mb-0">
                            <strong>Package:</strong> {{ $apk->package_name }}<br>
                            <strong>Version Code:</strong> {{ $apk->version_code }}
                        </p>
                    </div>
                </div>
                
                @if($apk->description)
                    <div class="mb-4">
                        <h5>Description</h5>
                        <p class="text-muted">{{ $apk->description }}</p>
                    </div>
                @endif
                
                @if($apk->release_notes)
                    <div class="mb-4">
                        <h5>Release Notes</h5>
                        <div class="bg-light p-3 rounded">
                            <p class="mb-0 text-muted">{{ $apk->release_notes }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <div class="mb-4">
                    <i class="fas fa-download text-primary" style="font-size: 3rem;"></i>
                </div>
                
                <h5 class="mb-3">Download {{ $apk->app_name }}</h5>
                <p class="text-muted mb-4">
                    Version {{ $apk->version_name }}<br>
                    {{ $apk->file_size_human }}
                </p>
                
                <a href="{{ route('client.download', $apk) }}" class="btn btn-download btn-lg w-100 mb-3">
                    <i class="fas fa-download me-2"></i>Download APK
                </a>
                
                <div class="text-muted small">
                    <i class="fas fa-shield-alt me-1"></i>
                    Safe and verified download
                </div>
            </div>
        </div>
        
        <div class="card shadow-sm border-0 mt-3">
            <div class="card-body">
                <h6 class="card-title">
                    <i class="fas fa-info-circle me-2"></i>App Information
                </h6>
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <div class="h5 mb-0 text-primary">{{ $apk->version_name }}</div>
                            <small class="text-muted">Version</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="h5 mb-0 text-success">{{ $apk->download_count }}</div>
                        <small class="text-muted">Downloads</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

