<?php
$page="admin-marketing-banners";
?>
@extends('layout.mainlayout')
@section('content')

    <!-- Page Wrapper -->
    <div class="content">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-xl-3 col-lg-4 theiaStickySidebar">
                    @include('admin-settings-sidebar')
                </div>
                <!-- /Sidebar -->

                <!-- Main Content -->
                <div class="col-xl-9 col-lg-8">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title mb-1">Marketing Banners</h5>
                                <p class="card-text mb-0 text-muted">Manage promotional banners for the homepage</p>
                            </div>
                            <a href="{{ route('admin.marketing-banners.create') }}" class="btn btn-primary btn-sm">
                                <i class="isax isax-add me-1"></i>Add Banner
                            </a>
                        </div>
                        <div class="card-body">
                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            @if($banners->isEmpty())
                                <div class="text-center py-5">
                                    <i class="isax isax-gallery5 fs-1 text-muted mb-3 d-block"></i>
                                    <h5>No Marketing Banners Yet</h5>
                                    <p class="text-muted">Create your first promotional banner to display on the homepage.</p>
                                    <a href="{{ route('admin.marketing-banners.create') }}" class="btn btn-primary">
                                        <i class="isax isax-add me-1"></i>Create Banner
                                    </a>
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">
                                        <thead>
                                            <tr>
                                                <th width="80">Preview</th>
                                                <th>Name</th>
                                                <th>Title</th>
                                                <th width="100">Status</th>
                                                <th width="120">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($banners as $banner)
                                                <tr>
                                                    <td>
                                                        @if($banner->background_image_url)
                                                            <img src="{{ $banner->background_image_url }}" alt="{{ $banner->name }}" 
                                                                 class="rounded" style="width: 60px; height: 40px; object-fit: cover;">
                                                        @else
                                                            <div class="bg-primary rounded d-flex align-items-center justify-content-center" 
                                                                 style="width: 60px; height: 40px;">
                                                                <i class="isax isax-gallery text-white"></i>
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td><strong>{{ $banner->name }}</strong></td>
                                                    <td>
                                                        <span class="text-truncate d-inline-block" style="max-width: 180px;">
                                                            {{ $banner->title }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="form-check form-switch">
                                                            <input class="form-check-input status-toggle" type="checkbox" 
                                                                   data-id="{{ $banner->id }}"
                                                                   {{ $banner->is_active ? 'checked' : '' }}>
                                                        </div>
                                                        @if($banner->is_active)
                                                            <span class="badge bg-success-light text-success">Active</span>
                                                        @else
                                                            <span class="badge bg-secondary-light text-secondary">Inactive</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="d-flex gap-1">
                                                            <a href="{{ route('admin.marketing-banners.edit', $banner) }}" 
                                                               class="btn btn-sm btn-outline-primary" title="Edit">
                                                                <i class="isax isax-edit-2"></i>
                                                            </a>
                                                            <form action="{{ route('admin.marketing-banners.destroy', $banner) }}" 
                                                                  method="POST" class="d-inline"
                                                                  onsubmit="return confirm('Are you sure you want to delete this banner?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                                    <i class="isax isax-trash"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Info Card -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="isax isax-info-circle me-2"></i>How Marketing Banners Work</h6>
                        </div>
                        <div class="card-body">
                            <ul class="mb-0 ps-3">
                                <li><strong>Only one banner can be active at a time.</strong> Activating a new banner will deactivate the current one.</li>
                                <li>The active banner will be displayed on the homepage promotional section.</li>
                                <li>You can include QR codes for mobile app downloads, app store links, and statistics.</li>
                                <li>Recommended background image size: <strong>1400x400 pixels</strong></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- /Main Content -->
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->

@endsection

@section('script')
<script>
document.querySelectorAll('.status-toggle').forEach(function(toggle) {
    toggle.addEventListener('change', function() {
        const bannerId = this.dataset.id;
        const row = this.closest('tr');
        const badge = row.querySelector('.badge');
        
        fetch(`{{ url('admin/marketing-banners') }}/${bannerId}/toggle-status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.is_active) {
                    document.querySelectorAll('.status-toggle').forEach(t => {
                        if (t !== toggle) {
                            t.checked = false;
                            const otherBadge = t.closest('tr').querySelector('.badge');
                            otherBadge.className = 'badge bg-secondary-light text-secondary';
                            otherBadge.textContent = 'Inactive';
                        }
                    });
                    badge.className = 'badge bg-success-light text-success';
                    badge.textContent = 'Active';
                } else {
                    badge.className = 'badge bg-secondary-light text-secondary';
                    badge.textContent = 'Inactive';
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            this.checked = !this.checked;
        });
    });
});
</script>
@endsection
