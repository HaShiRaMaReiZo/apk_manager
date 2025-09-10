@extends('layouts.app')

@section('title', 'APK Manager - All Apps')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-mobile-alt me-2"></i>APK Manager</h1>
            <a href="{{ route('apk.create') }}" class="btn btn-primary">
                <i class="fas fa-upload me-2"></i>Upload New APK
            </a>
        </div>

        @if($apks->count() > 0)
            <div class="row">
                @foreach($apks as $apk)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h5 class="card-title">{{ $apk->app_name }}</h5>
                                    @if($apk->is_latest)
                                        <span class="badge version-badge">Latest</span>
                                    @endif
                                </div>
                                
                                <p class="card-text text-muted mb-2">
                                    <i class="fas fa-code me-1"></i>{{ $apk->package_name }}
                                </p>
                                
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="badge bg-info">v{{ $apk->version_name }}</span>
                                    <span class="file-size">{{ $apk->file_size_human }}</span>
                                </div>

                                @if($apk->description)
                                    <p class="card-text small">{{ Str::limit($apk->description, 100) }}</p>
                                @endif

                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <i class="fas fa-download me-1"></i>{{ $apk->download_count }} downloads
                                    </small>
                                    <small class="text-muted">
                                        {{ $apk->created_at->format('M d, Y') }}
                                    </small>
                                </div>
                            </div>
                            
                            <div class="card-footer bg-transparent">
                                <div class="d-flex gap-2">
                                    <a href="{{ route('apk.download', $apk) }}" class="btn btn-download btn-sm flex-fill">
                                        <i class="fas fa-download me-1"></i>Download
                                    </a>
                                    <a href="{{ route('apk.show', $apk) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center">
                {{ $apks->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-mobile-alt fa-3x text-muted mb-3"></i>
                <h3 class="text-muted">No APK files uploaded yet</h3>
                <p class="text-muted">Start by uploading your first APK file</p>
                <a href="{{ route('apk.create') }}" class="btn btn-primary">
                    <i class="fas fa-upload me-2"></i>Upload APK
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
