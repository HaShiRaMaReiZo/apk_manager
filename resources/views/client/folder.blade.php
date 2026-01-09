@extends('layouts.client')

@section('title', $folder . ' - APK Manager')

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
                <li class="breadcrumb-item active" aria-current="page">{{ $folder }}</li>
            </ol>
        </nav>
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">
                    <i class="fas fa-folder me-2 text-primary"></i>
                    {{ $folder }}
                </h1>
                <p class="text-muted mb-0">{{ $apks->total() }} {{ Str::plural('app', $apks->total()) }} available</p>
            </div>
            <a href="{{ route('client.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Back to Categories
            </a>
        </div>
    </div>
</div>

@if($apks->count() > 0)
    <div class="row">
        @foreach($apks as $apk)
            <div class="col-lg-6 col-xl-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex align-items-start mb-3">
                            <div class="bg-primary rounded-circle p-3 me-3">
                                <i class="fas fa-mobile-alt text-white fs-5"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="card-title mb-1">{{ $apk->app_name }}</h5>
                                <span class="badge version-badge mb-2">v{{ $apk->version_name }}</span>
                                <p class="file-size mb-0">{{ $apk->file_size_human }}</p>
                            </div>
                        </div>
                        
                        @if($apk->description)
                            <p class="card-text text-muted small flex-grow-1">
                                {{ Str::limit($apk->description, 100) }}
                            </p>
                        @endif
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="fas fa-download me-1"></i>
                                {{ $apk->download_count }} {{ Str::plural('download', $apk->download_count) }}
                            </small>
                            <div>
                                <a href="{{ route('client.show', $apk) }}" class="btn btn-outline-primary btn-sm me-2">
                                    <i class="fas fa-info-circle me-1"></i>Details
                                </a>
                                <a href="{{ route('client.download', $apk) }}" class="btn btn-download btn-sm">
                                    <i class="fas fa-download me-1"></i>Download
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    
    <!-- Pagination -->
    <div class="row">
        <div class="col-12">
            {{ $apks->links() }}
        </div>
    </div>
@else
    <div class="row">
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-mobile-alt text-muted" style="font-size: 4rem;"></i>
                <h3 class="mt-3 text-muted">No Apps in {{ $folder }}</h3>
                <p class="text-muted">There are currently no apps available in this category.</p>
                <a href="{{ route('client.index') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-left me-1"></i>Back to Categories
                </a>
            </div>
        </div>
    </div>
@endif
@endsection

