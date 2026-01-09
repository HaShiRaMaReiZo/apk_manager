@extends('layouts.developer')

@section('title', 'Upload APK - Developer')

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
                <li class="breadcrumb-item active" aria-current="page">Upload APK</li>
            </ol>
        </nav>
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">
                <i class="fas fa-upload me-2 text-primary"></i>
                Upload New APK
            </h1>
            <a href="{{ route('developer.apks.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Back to APKs
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <form method="POST" action="{{ route('developer.apks.store') }}" enctype="multipart/form-data" id="uploadForm">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="apk_file" class="form-label">
                                APK File <span class="text-danger">*</span>
                            </label>
                            <input type="file" class="form-control @error('apk_file') is-invalid @enderror" 
                                   id="apk_file" name="apk_file" accept=".apk" required>
                            @error('apk_file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Maximum file size: 100MB</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="folder" class="form-label">
                                Category/Folder <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('folder') is-invalid @enderror" 
                                   id="folder" name="folder" value="{{ old('folder') }}" 
                                   list="folder-suggestions" required>
                            <datalist id="folder-suggestions">
                                @foreach($folders as $folder)
                                    <option value="{{ $folder }}">
                                @endforeach
                            </datalist>
                            @error('folder')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">e.g., Merchant, SA, R2O, etc.</div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="app_name" class="form-label">
                                App Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('app_name') is-invalid @enderror" 
                                   id="app_name" name="app_name" value="{{ old('app_name') }}" required>
                            @error('app_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="package_name" class="form-label">
                                Package Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('package_name') is-invalid @enderror" 
                                   id="package_name" name="package_name" value="{{ old('package_name') }}" 
                                   placeholder="com.example.app" required>
                            @error('package_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="version_name" class="form-label">
                                Version Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('version_name') is-invalid @enderror" 
                                   id="version_name" name="version_name" value="{{ old('version_name') }}" 
                                   placeholder="1.0.0" required>
                            @error('version_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="version_code" class="form-label">
                                Version Code <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control @error('version_code') is-invalid @enderror" 
                                   id="version_code" name="version_code" value="{{ old('version_code') }}" 
                                   min="1" required>
                            @error('version_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="file_size" class="form-label">File Size</label>
                            <input type="text" class="form-control" id="file_size" readonly>
                            <div class="form-text">Will be calculated automatically</div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="3" 
                                  placeholder="Brief description of the app...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label for="release_notes" class="form-label">Release Notes</label>
                        <textarea class="form-control @error('release_notes') is-invalid @enderror" 
                                  id="release_notes" name="release_notes" rows="3" 
                                  placeholder="What's new in this version...">{{ old('release_notes') }}</textarea>
                        @error('release_notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('developer.apks.index') }}" class="btn btn-outline-secondary me-2">
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary" id="uploadBtn">
                            <span class="upload-text">
                                <i class="fas fa-upload me-1"></i>Upload APK
                            </span>
                            <span class="upload-loading d-none">
                                <i class="fas fa-spinner fa-spin me-1"></i>Uploading...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0">
                <h6 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>Upload Guidelines
                </h6>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Maximum file size: 100MB
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Only .apk files are allowed
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Version code must be unique per package
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        Category helps organize apps
                    </li>
                    <li class="mb-0">
                        <i class="fas fa-check text-success me-2"></i>
                        APK will be active by default
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="card shadow-sm border-0 mt-3">
            <div class="card-header bg-white border-0">
                <h6 class="mb-0">
                    <i class="fas fa-folder me-2"></i>Existing Categories
                </h6>
            </div>
            <div class="card-body">
                @if($folders->count() > 0)
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($folders as $folder)
                            <span class="badge bg-light text-dark">{{ $folder }}</span>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted mb-0">No categories created yet</p>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('apk_file').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const fileSize = (file.size / (1024 * 1024)).toFixed(2);
        document.getElementById('file_size').value = fileSize + ' MB';
    }
});

document.getElementById('uploadForm').addEventListener('submit', function(e) {
    const uploadBtn = document.getElementById('uploadBtn');
    const uploadText = uploadBtn.querySelector('.upload-text');
    const uploadLoading = uploadBtn.querySelector('.upload-loading');
    
    // Show loading state
    uploadText.classList.add('d-none');
    uploadLoading.classList.remove('d-none');
    uploadBtn.disabled = true;
    
    // Add loading overlay to the form
    const form = document.getElementById('uploadForm');
    const overlay = document.createElement('div');
    overlay.className = 'upload-overlay show';
    overlay.innerHTML = `
        <div class="text-center">
            <div class="spinner-border text-primary mb-3" role="status" style="width: 3rem; height: 3rem;">
                <span class="visually-hidden">Loading...</span>
            </div>
            <h5 class="text-primary">Uploading APK...</h5>
            <p class="text-muted">Please wait while your APK is being uploaded and processed.</p>
        </div>
    `;
    
    form.style.position = 'relative';
    form.appendChild(overlay);
    
    // Disable all form inputs
    const inputs = form.querySelectorAll('input, textarea, select, button');
    inputs.forEach(input => {
        input.disabled = true;
    });
    
    // The form will now submit normally and redirect when complete
    // The loading state will remain until the page redirects
});
</script>
@endpush
@endsection

