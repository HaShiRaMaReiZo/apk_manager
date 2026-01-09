@extends('layouts.client')

@section('title', 'APK Manager - Browse Apps')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">
                <i class="fas fa-mobile-alt me-2 text-primary"></i>
                APK Manager
            </h1>
            <a href="{{ route('client.search') }}" class="btn btn-outline-primary">
                <i class="fas fa-search me-1"></i>Search Apps
            </a>
        </div>
        
        <p class="text-muted mb-4">Browse available apps by category</p>
    </div>
</div>

@if($folders->count() > 0)
    <div class="row">
        @foreach($folders as $folderData)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary rounded-circle p-3 me-3">
                                <i class="fas fa-folder text-white fs-4"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-0">{{ $folderData->folder }}</h5>
                                <small class="text-muted">{{ $folderData->app_count }} {{ Str::plural('app', $folderData->app_count) }}</small>
                            </div>
                        </div>
                        
                        <p class="card-text text-muted flex-grow-1">
                            Browse {{ $folderData->app_count }} {{ Str::plural('application', $folderData->app_count) }} in this category
                        </p>
                        
                        <a href="{{ route('client.folder', $folderData->folder) }}" class="btn btn-primary">
                            <i class="fas fa-arrow-right me-1"></i>View Apps
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="row">
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-folder-open text-muted" style="font-size: 4rem;"></i>
                <h3 class="mt-3 text-muted">No Apps Available</h3>
                <p class="text-muted">There are currently no apps available for download.</p>
            </div>
        </div>
    </div>
@endif
@endsection

