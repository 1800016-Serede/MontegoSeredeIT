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
                    <form action="{{ route('admin.marketing-banners.update', $marketingBanner) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-1">Basic Information</h5>
                                <p class="card-text mb-0 text-muted">Update promotional banner content</p>
                            </div>
                            <div class="card-body">
                                @if($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                @if(session('success'))
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        {{ session('success') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Internal Name <span class="text-danger">*</span></label>
                                            <input type="text" name="name" class="form-control" 
                                                   value="{{ old('name', $marketingBanner->name) }}" placeholder="e.g., Mobile App Promo - Feb 2026" required>
                                            <small class="text-muted">For admin reference only</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Banner Title <span class="text-danger">*</span></label>
                                            <input type="text" name="title" class="form-control" 
                                                   value="{{ old('title', $marketingBanner->title) }}" placeholder="e.g., Your all-in-one travel app" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Subtitle / Description</label>
                                    <textarea name="subtitle" class="form-control" rows="2" 
                                              placeholder="e.g., Download now and get exclusive deals">{{ old('subtitle', $marketingBanner->subtitle) }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Feature Tags</label>
                                    <input type="text" name="feature_tags" class="form-control" 
                                           value="{{ old('feature_tags', $marketingBanner->feature_tags ? implode(', ', $marketingBanner->feature_tags) : '') }}" 
                                           placeholder="e.g., App-only Deals, Easy Trip Planning, 24/7 Support">
                                    <small class="text-muted">Comma-separated list of feature badges</small>
                                </div>

                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                                           {{ old('is_active', $marketingBanner->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">
                                        <strong>Activate Banner</strong> <small class="text-muted">(Only one banner can be active)</small>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="card mt-4">
                            <div class="card-header">
                                <h5 class="card-title mb-1">Images</h5>
                                <p class="card-text mb-0 text-muted">Upload or replace banner images</p>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Background Image</label>
                                            @if($marketingBanner->background_image_url)
                                                <div class="mb-2 p-2 bg-light rounded">
                                                    <img src="{{ $marketingBanner->background_image_url }}" alt="Background" 
                                                         class="img-fluid rounded" style="max-height: 100px;">
                                                </div>
                                            @endif
                                            <input type="file" name="background_image" class="form-control" accept="image/*">
                                            <small class="text-muted">Recommended: 1400x400 pixels</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Side Image</label>
                                            @if($marketingBanner->side_image_url)
                                                <div class="mb-2 p-2 bg-light rounded">
                                                    <img src="{{ $marketingBanner->side_image_url }}" alt="Side" 
                                                         class="img-fluid rounded" style="max-height: 100px;">
                                                </div>
                                            @endif
                                            <input type="file" name="side_image" class="form-control" accept="image/*">
                                            <small class="text-muted">Decorative image on the right (600x400px)</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card mt-4">
                            <div class="card-header">
                                <h5 class="card-title mb-1">Mobile App Links</h5>
                                <p class="card-text mb-0 text-muted">App store links and QR code</p>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label"><i class="isax isax-apple me-1"></i>App Store URL</label>
                                            <input type="url" name="app_store_url" class="form-control" 
                                                   value="{{ old('app_store_url', $marketingBanner->app_store_url) }}" placeholder="https://apps.apple.com/app/...">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label"><i class="isax isax-google me-1"></i>Google Play URL</label>
                                            <input type="url" name="google_play_url" class="form-control" 
                                                   value="{{ old('google_play_url', $marketingBanner->google_play_url) }}" placeholder="https://play.google.com/store/apps/...">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">QR Code Image</label>
                                            @if($marketingBanner->qr_code_image_url)
                                                <div class="mb-2 p-2 bg-light rounded d-inline-block">
                                                    <img src="{{ $marketingBanner->qr_code_image_url }}" alt="QR Code" 
                                                         class="rounded" style="height: 80px; width: 80px; object-fit: contain;">
                                                </div>
                                            @endif
                                            <input type="file" name="qr_code_image" class="form-control" accept="image/*">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">QR Code Text</label>
                                            <input type="text" name="qr_code_text" class="form-control" 
                                                   value="{{ old('qr_code_text', $marketingBanner->qr_code_text) }}" placeholder="e.g., Scan to download the app">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card mt-4">
                            <div class="card-header">
                                <h5 class="card-title mb-1">Statistics (Optional)</h5>
                                <p class="card-text mb-0 text-muted">Display metrics on the banner</p>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Stats JSON</label>
                                    <textarea name="stats" class="form-control font-monospace" rows="4" 
                                              placeholder='[{"value": "1.8M+", "label": "Daily users"}, {"value": "150K+", "label": "Daily downloads"}, {"value": "4.7", "label": "Rating"}]'>{{ old('stats', $marketingBanner->stats ? json_encode($marketingBanner->stats, JSON_PRETTY_PRINT) : '') }}</textarea>
                                    <small class="text-muted">JSON array with "value" and "label" for each stat</small>
                                </div>
                            </div>
                        </div>

                        <div class="card mt-4">
                            <div class="card-header">
                                <h5 class="card-title mb-1">Call to Action (Optional)</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Button Text</label>
                                            <input type="text" name="cta_text" class="form-control" 
                                                   value="{{ old('cta_text', $marketingBanner->cta_text) }}" placeholder="e.g., Learn More">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Button URL</label>
                                            <input type="text" name="cta_url" class="form-control" 
                                                   value="{{ old('cta_url', $marketingBanner->cta_url) }}" placeholder="e.g., /mobile-app">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4 mb-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="isax isax-tick-circle me-1"></i>Update Banner
                            </button>
                            <a href="{{ route('admin.marketing-banners.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
                <!-- /Main Content -->
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->

@endsection
