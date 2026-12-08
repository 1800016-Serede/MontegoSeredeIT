<?php
$page="admin-partners";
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

                <div class="col-xl-9 col-lg-8">
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-1">Edit Partner</h5>
                            <p class="card-text mb-0 text-muted">Update partner information.</p>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.partners.update', $partner) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Partner Name <span class="text-danger">*</span></label>
                                            <input type="text" name="name" class="form-control" 
                                                   value="{{ old('name', $partner->name) }}" placeholder="e.g., American Airlines" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Website URL</label>
                                            <input type="url" name="website_url" class="form-control" 
                                                   value="{{ old('website_url', $partner->website_url) }}" placeholder="https://www.aa.com">
                                        </div>
                                    </div>
                                </div>

                                @if($partner->logo)
                                    <div class="mb-3">
                                        <label class="form-label">Current Logo</label>
                                        <div class="p-3 bg-light rounded d-flex align-items-center justify-content-between">
                                            <img src="{{ $partner->logo_url }}" alt="{{ $partner->name }}" 
                                                 style="max-height: 50px; max-width: 150px; object-fit: contain;">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="remove_logo" id="remove_logo" value="1">
                                                <label class="form-check-label text-danger" for="remove_logo">Remove logo</label>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">{{ $partner->logo ? 'Replace Logo (Upload)' : 'Logo Upload' }}</label>
                                            <input type="file" name="logo" class="form-control" accept="image/*">
                                            <small class="text-muted">Recommended: SVG or PNG with transparent background. Max 2MB.</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Or Logo URL</label>
                                            <input type="url" name="logo_url" class="form-control" 
                                                   value="{{ old('logo_url') }}" placeholder="https://example.com/logo.svg">
                                            <small class="text-muted">Use external URL if not uploading.</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Sort Order</label>
                                            <input type="number" name="sort_order" class="form-control" 
                                                   value="{{ old('sort_order', $partner->sort_order) }}" min="0">
                                            <small class="text-muted">Lower numbers appear first.</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Status</label>
                                            <div class="form-check form-switch mt-2">
                                                <input class="form-check-input" type="checkbox" name="is_active" 
                                                       id="is_active" value="1" {{ old('is_active', $partner->is_active) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_active">Active (show on homepage)</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end gap-2 mt-3">
                                    <a href="{{ route('admin.partners.index') }}" class="btn btn-outline-secondary">Cancel</a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="isax isax-tick-circle me-1"></i> Update Partner
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->

@endsection
