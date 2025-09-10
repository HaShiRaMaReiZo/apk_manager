@extends('layouts.app')

@section('title', $apk->app_name . ' - APK Details')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4><i class="fas fa-mobile-alt me-2"></i>{{ $apk->app_name }}</h4>
                <div>
                    @if($apk->is_latest)
                        <span class="badge version-badge me-2">Latest Version</span>
                    @endif
                    @if($apk->is_active)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-danger">Inactive</span>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6><i class="fas fa-info-circle me-2"></i>App Information</h6>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Package Name:</strong></td>
                                <td><code>{{ $apk->package_name }}</code></td>
                            </tr>
                            <tr>
                                <td><strong>Version:</strong></td>
                                <td>
                                    <span class="badge bg-info">{{ $apk->version_name }}</span>
                                    <small class="text-muted">({{ $apk->version_code }})</small>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>File Size:</strong></td>
                                <td>{{ $apk->file_size_human }}</td>
                            </tr>
                            <tr>
                                <td><strong>Downloads:</strong></td>
                                <td>
                                    <i class="fas fa-download me-1"></i>{{ $apk->download_count }}
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Uploaded:</strong></td>
                                <td>{{ $apk->created_at->format('M d, Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6><i class="fas fa-download me-2"></i>Download</h6>
                        <div class="d-grid gap-2">
                            <a href="{{ route('apk.download', $apk) }}" class="btn btn-download btn-lg">
                                <i class="fas fa-download me-2"></i>Download APK
                            </a>
                            <button class="btn btn-outline-primary" onclick="copyDownloadLink()">
                                <i class="fas fa-link me-2"></i>Copy Download Link
                            </button>
                        </div>
                        
                        <div class="mt-3">
                            <h6><i class="fas fa-share-alt me-2"></i>Share</h6>
                            <div class="input-group">
                                <input type="text" class="form-control" id="downloadLink" 
                                       value="{{ route('apk.download', $apk) }}" readonly>
                                <button class="btn btn-outline-secondary" type="button" onclick="copyDownloadLink()">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                @if($apk->description)
                    <div class="mt-4">
                        <h6><i class="fas fa-align-left me-2"></i>Description</h6>
                        <p class="text-muted">{{ $apk->description }}</p>
                    </div>
                @endif

                @if($apk->release_notes)
                    <div class="mt-4">
                        <h6><i class="fas fa-sticky-note me-2"></i>Release Notes</h6>
                        <div class="bg-light p-3 rounded">
                            <pre class="mb-0">{{ $apk->release_notes }}</pre>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6><i class="fas fa-cogs me-2"></i>Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <form action="{{ route('apk.toggle-status', $apk) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-{{ $apk->is_active ? 'warning' : 'success' }} w-100">
                            <i class="fas fa-{{ $apk->is_active ? 'pause' : 'play' }} me-2"></i>
                            {{ $apk->is_active ? 'Deactivate' : 'Activate' }}
                        </button>
                    </form>
                    
                    <button class="btn btn-danger w-100" onclick="confirmDelete()">
                        <i class="fas fa-trash me-2"></i>Delete APK
                    </button>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h6><i class="fas fa-chart-bar me-2"></i>Statistics</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="border-end">
                            <h4 class="text-primary">{{ $apk->download_count }}</h4>
                            <small class="text-muted">Downloads</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <h4 class="text-success">{{ $apk->file_size_human }}</h4>
                        <small class="text-muted">File Size</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this APK? This action cannot be undone.</p>
                <p><strong>{{ $apk->app_name }} v{{ $apk->version_name }}</strong></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('apk.destroy', $apk) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function copyDownloadLink() {
        const linkInput = document.getElementById('downloadLink');
        linkInput.select();
        linkInput.setSelectionRange(0, 99999); // For mobile devices
        
        navigator.clipboard.writeText(linkInput.value).then(function() {
            // Show success message
            const btn = event.target.closest('button');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check me-2"></i>Copied!';
            btn.classList.add('btn-success');
            btn.classList.remove('btn-outline-primary', 'btn-outline-secondary');
            
            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.classList.remove('btn-success');
                btn.classList.add('btn-outline-primary');
            }, 2000);
        });
    }

    function confirmDelete() {
        const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
        modal.show();
    }
</script>
@endsection
