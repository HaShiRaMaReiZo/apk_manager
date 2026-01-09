@extends('layouts.developer')

@section('title', $apk->app_name . ' - Developer')

@section('content')
<div class="row">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('developer.dashboard') }}" class="text-decoration-none">
                        <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('developer.apks.index') }}" class="text-decoration-none">Manage APKs</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">{{ $apk->app_name }}</li>
            </ol>
        </nav>
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">
                <i class="fas fa-mobile-alt me-2 text-primary"></i>
                {{ $apk->app_name }}
            </h1>
            <div>
                <a href="{{ route('developer.apks.index') }}" class="btn btn-outline-secondary me-2">
                    <i class="fas fa-arrow-left me-1"></i>Back to APKs
                </a>
                <form method="POST" action="{{ route('developer.apks.toggle-status', $apk) }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-{{ $apk->is_active ? 'warning' : 'success' }} me-2">
                        <i class="fas fa-{{ $apk->is_active ? 'pause' : 'play' }} me-1"></i>
                        {{ $apk->is_active ? 'Deactivate' : 'Activate' }}
                    </button>
                </form>
                <form method="POST" action="{{ route('developer.apks.destroy', $apk) }}" class="d-inline"
                      onsubmit="return confirm('Are you sure you want to delete this APK? This action cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i>Delete
                    </button>
                </form>
            </div>
        </div>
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
                        <h2 class="h4 mb-2">{{ $apk->app_name }}</h2>
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge version-badge me-2">v{{ $apk->version_name }}</span>
                            <span class="badge bg-secondary me-2">{{ $apk->folder }}</span>
                            <span class="badge bg-info me-2">{{ $apk->file_size_human }}</span>
                            @if($apk->is_active)
                                <span class="badge bg-red">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </div>
                        <p class="text-muted mb-0">
                            <strong>Package:</strong> {{ $apk->package_name }}<br>
                            <strong>Version Code:</strong> {{ $apk->version_code }}<br>
                            <strong>Uploaded:</strong> {{ $apk->created_at->format('M d, Y H:i') }}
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
                
                <div class="row">
                    <div class="col-md-6">
                        <h6>File Information</h6>
                        <ul class="list-unstyled">
                            <li><strong>File Name:</strong> {{ $apk->file_name }}</li>
                            <li><strong>File Size:</strong> {{ $apk->file_size_human }}</li>
                            <li><strong>File Path:</strong> {{ $apk->file_path }}</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>Statistics</h6>
                        <ul class="list-unstyled">
                            <li><strong>Downloads:</strong> {{ $apk->download_count }}</li>
                            <li><strong>Status:</strong> 
                                @if($apk->is_active)
                                    <span class="text-success">Active</span>
                                @else
                                    <span class="text-danger">Inactive</span>
                                @endif
                            </li>
                            <li><strong>Latest Version:</strong> 
                                @if($apk->is_latest)
                                    <span class="text-success">Yes</span>
                                @else
                                    <span class="text-warning">No</span>
                                @endif
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0">
                <h6 class="mb-0">
                    <i class="fas fa-download me-2"></i>Download Links
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('client.download', $apk) }}" class="btn btn-primary">
                        <i class="fas fa-download me-2"></i>Download APK
                    </a>
                    <a href="{{ route('client.show', $apk) }}" class="btn btn-outline-primary">
                        <i class="fas fa-eye me-2"></i>View as Client
                    </a>
                </div>
                
                <hr>
                
                <h6>Share Link</h6>
                <div class="input-group">
                    <input type="text" class="form-control" value="{{ route('client.show', $apk) }}" readonly>
                    <button class="btn btn-outline-secondary" type="button" onclick="copyToClipboard(this)">
                        <i class="fas fa-copy"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <div class="card shadow-sm border-0 mt-3">
            <div class="card-header bg-white border-0">
                <h6 class="mb-0">
                    <i class="fas fa-chart-bar me-2"></i>Quick Stats
                </h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <div class="h4 mb-0 text-primary">{{ $apk->download_count }}</div>
                            <small class="text-muted">Downloads</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="h4 mb-0 text-success">{{ $apk->file_size_human }}</div>
                        <small class="text-muted">File Size</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function copyToClipboard(button) {
    const input = button.previousElementSibling;
    input.select();
    document.execCommand('copy');
    
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-check"></i>';
    button.classList.remove('btn-outline-secondary');
    button.classList.add('btn-success');
    
    setTimeout(() => {
        button.innerHTML = originalText;
        button.classList.remove('btn-success');
        button.classList.add('btn-outline-secondary');
    }, 2000);
}
</script>
@endpush
@endsection

