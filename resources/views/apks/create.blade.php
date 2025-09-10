@extends('layouts.app')

@section('title', 'Upload APK')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-upload me-2"></i>Upload New APK</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('apk.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="apk_file" class="form-label">APK File <span class="text-danger">*</span></label>
                        <input type="file" class="form-control @error('apk_file') is-invalid @enderror" 
                               id="apk_file" name="apk_file" accept=".apk" required>
                        <div class="form-text">Maximum file size: 100MB</div>
                        @error('apk_file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="app_name" class="form-label">App Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('app_name') is-invalid @enderror" 
                                       id="app_name" name="app_name" value="{{ old('app_name') }}" required>
                                @error('app_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="package_name" class="form-label">Package Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('package_name') is-invalid @enderror" 
                                       id="package_name" name="package_name" value="{{ old('package_name') }}" 
                                       placeholder="com.example.app" required>
                                @error('package_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="version_name" class="form-label">Version Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('version_name') is-invalid @enderror" 
                                       id="version_name" name="version_name" value="{{ old('version_name') }}" 
                                       placeholder="1.0.0" required>
                                @error('version_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="version_code" class="form-label">Version Code <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('version_code') is-invalid @enderror" 
                                       id="version_code" name="version_code" value="{{ old('version_code') }}" 
                                       min="1" required>
                                @error('version_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="3" 
                                  placeholder="Brief description of your app">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="release_notes" class="form-label">Release Notes</label>
                        <textarea class="form-control @error('release_notes') is-invalid @enderror" 
                                  id="release_notes" name="release_notes" rows="3" 
                                  placeholder="What's new in this version?">{{ old('release_notes') }}</textarea>
                        @error('release_notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-upload me-2"></i>Upload APK
                        </button>
                        <a href="{{ route('apk.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // File size validation
    document.getElementById('apk_file').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const maxSize = 100 * 1024 * 1024; // 100MB
            if (file.size > maxSize) {
                alert('File size must be less than 100MB');
                e.target.value = '';
            }
        }
    });

    // Auto-fill package name from app name
    document.getElementById('app_name').addEventListener('input', function(e) {
        const packageNameField = document.getElementById('package_name');
        if (!packageNameField.value) {
            const packageName = e.target.value
                .toLowerCase()
                .replace(/[^a-z0-9\s]/g, '')
                .replace(/\s+/g, '.');
            packageNameField.value = 'com.example.' + packageName;
        }
    });
</script>
@endsection
