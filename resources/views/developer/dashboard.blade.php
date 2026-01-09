@extends('layouts.developer')

@section('title', 'Developer Dashboard - APK Manager')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">
                <i class="fas fa-tachometer-alt me-2 text-primary"></i>
                Developer Dashboard
            </h1>
            <a href="{{ route('developer.apks.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Upload New APK
            </a>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-primary text-white shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h4 class="mb-0">{{ $totalApks }}</h4>
                        <p class="mb-0">Total APKs</p>
                    </div>
                    <div class="fs-1">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-red text-white shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h4 class="mb-0">{{ $activeApks }}</h4>
                        <p class="mb-0">Active APKs</p>
                    </div>
                    <div class="fs-1">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-primary-light text-white shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h4 class="mb-0">{{ number_format($totalDownloads) }}</h4>
                        <p class="mb-0">Total Downloads</p>
                    </div>
                    <div class="fs-1">
                        <i class="fas fa-download"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-red-light text-white shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h4 class="mb-0">{{ $folders->count() }}</h4>
                        <p class="mb-0">Categories</p>
                    </div>
                    <div class="fs-1">
                        <i class="fas fa-folder"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent APKs -->
    <div class="col-lg-8 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-clock me-2"></i>Recent Uploads
                    </h5>
                    <a href="{{ route('developer.apks.index') }}" class="btn btn-outline-primary btn-sm">
                        View All
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($recentApks->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>App Name</th>
                                    <th>Version</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th>Uploaded</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentApks as $apk)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-mobile-alt text-primary me-2"></i>
                                                <strong>{{ $apk->app_name }}</strong>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge version-badge">{{ $apk->version_name }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $apk->folder }}</span>
                                        </td>
                                        <td>
                                            @if($apk->is_active)
                                                <span class="badge bg-red">Active</span>
                                            @else
                                                <span class="badge bg-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ $apk->created_at->diffForHumans() }}</small>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-mobile-alt text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-2">No APKs uploaded yet</p>
                        <a href="{{ route('developer.apks.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>Upload First APK
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Categories -->
    <div class="col-lg-4 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-folder me-2"></i>Categories
                    </h5>
                    <a href="{{ route('developer.apks.index') }}" class="btn btn-outline-primary btn-sm">
                        Manage
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($folders->count() > 0)
                    @foreach($folders as $folderData)
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-folder text-primary me-2"></i>
                                <span class="fw-medium">{{ $folderData->folder }}</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="badge bg-light text-dark me-2">{{ $folderData->app_count }}</span>
                                <a href="{{ route('developer.folder', $folderData->folder) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-folder text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-2">No categories yet</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

