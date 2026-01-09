@extends('layouts.client')

@section('title', 'Search Apps - APK Manager')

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
                <li class="breadcrumb-item active" aria-current="page">Search</li>
            </ol>
        </nav>
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">
                <i class="fas fa-search me-2 text-primary"></i>
                Search Apps
            </h1>
            <a href="{{ route('client.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Back to Categories
            </a>
        </div>
    </div>
</div>

<!-- Search Form -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <form method="GET" action="{{ route('client.search') }}">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="q" class="form-label">Search Apps</label>
                            <input type="text" class="form-control" id="q" name="q" 
                                   value="{{ $query }}" placeholder="Enter app name or description...">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="folder" class="form-label">Category</label>
                            <select class="form-select" id="folder" name="folder">
                                <option value="">All Categories</option>
                                @foreach($folders as $folderOption)
                                    <option value="{{ $folderOption }}" {{ $folder == $folderOption ? 'selected' : '' }}>
                                        {{ $folderOption }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-1"></i>Search
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@if($query || $folder)
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex align-items-center">
                <h5 class="mb-0 me-3">Search Results</h5>
                @if($query)
                    <span class="badge bg-primary me-2">"{{ $query }}"</span>
                @endif
                @if($folder)
                    <span class="badge bg-secondary me-2">{{ $folder }}</span>
                @endif
                <small class="text-muted">{{ $apks->total() }} {{ Str::plural('result', $apks->total()) }} found</small>
            </div>
        </div>
    </div>
@endif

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
                                <small class="text-muted">{{ $apk->folder }}</small>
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
            {{ $apks->appends(request()->query())->links() }}
        </div>
    </div>
@elseif($query || $folder)
    <div class="row">
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-search text-muted" style="font-size: 4rem;"></i>
                <h3 class="mt-3 text-muted">No Results Found</h3>
                <p class="text-muted">Try adjusting your search criteria or browse by category.</p>
                <a href="{{ route('client.index') }}" class="btn btn-primary">
                    <i class="fas fa-arrow-left me-1"></i>Browse Categories
                </a>
            </div>
        </div>
    </div>
@else
    <div class="row">
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-search text-muted" style="font-size: 4rem;"></i>
                <h3 class="mt-3 text-muted">Search Apps</h3>
                <p class="text-muted">Enter a search term above to find specific apps.</p>
            </div>
        </div>
    </div>
@endif
@endsection

