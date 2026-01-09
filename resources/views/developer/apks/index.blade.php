@extends('layouts.developer')

@section('title', 'Manage APKs - Developer')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">
                <i class="fas fa-mobile-alt me-2 text-primary"></i>
                Manage APKs
            </h1>
            <div>
                <a href="{{ route('developer.dashboard') }}" class="btn btn-outline-secondary me-2">
                    <i class="fas fa-arrow-left me-1"></i>Dashboard
                </a>
                <a href="{{ route('developer.apks.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>Upload APK
                </a>
            </div>
        </div>
    </div>
</div>

@if($apks->count() > 0)
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>App Name</th>
                            <th>Version</th>
                            <th>Category</th>
                            <th>File Size</th>
                            <th>Downloads</th>
                            <th>Status</th>
                            <th>Uploaded</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($apks as $apk)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-mobile-alt text-primary me-2"></i>
                                        <div>
                                            <strong>{{ $apk->app_name }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $apk->package_name }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge version-badge">{{ $apk->version_name }}</span>
                                    <br>
                                    <small class="text-muted">Code: {{ $apk->version_code }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $apk->folder }}</span>
                                </td>
                                <td>
                                    <span class="file-size">{{ $apk->file_size_human }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $apk->download_count }}</span>
                                </td>
                                <td>
                                    @if($apk->is_active)
                                        <span class="badge bg-red">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                    @if($apk->is_latest)
                                        <br><small class="text-success">Latest</small>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted">{{ $apk->created_at->format('M d, Y') }}</small>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('developer.apks.show', $apk) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <form method="POST" action="{{ route('developer.apks.toggle-status', $apk) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-{{ $apk->is_active ? 'warning' : 'success' }} btn-sm" 
                                                    title="{{ $apk->is_active ? 'Deactivate' : 'Activate' }}">
                                                <i class="fas fa-{{ $apk->is_active ? 'pause' : 'play' }}"></i>
                                            </button>
                                        </form>
                                        @if(!$apk->is_latest)
                                            <form method="POST" action="{{ route('developer.apks.set-latest', $apk) }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-info btn-sm" 
                                                        title="Set as Latest Version">
                                                    <i class="fas fa-star"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('developer.apks.destroy', $apk) }}" class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this APK? This action cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Pagination -->
    <div class="row mt-4">
        <div class="col-12">
            {{ $apks->links() }}
        </div>
    </div>
@else
    <div class="row">
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-mobile-alt text-muted" style="font-size: 4rem;"></i>
                <h3 class="mt-3 text-muted">No APKs Found</h3>
                <p class="text-muted">Start by uploading your first APK file.</p>
                <a href="{{ route('developer.apks.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>Upload First APK
                </a>
            </div>
        </div>
    </div>
@endif
@endsection

