<?php $page = "admin-corner-notifications"; ?>
@extends('layout.mainlayout')
@section('content')

    <!-- Breadcrumb -->
    <div class="breadcrumb-bar breadcrumb-bg-04 text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-12">
                    <h2 class="breadcrumb-title mb-2">{{ isset($notification) ? 'Edit' : 'Create' }} Notification</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="{{url('admin-dashboard')}}"><i class="isax isax-home5"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.corner-notifications.index') }}">Corner Notifications</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ isset($notification) ? 'Edit' : 'Create' }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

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

                    <form action="{{ isset($notification) ? route('admin.corner-notifications.update', $notification) : route('admin.corner-notifications.store') }}" method="POST">
                        @csrf
                        @if(isset($notification))
                            @method('PUT')
                        @endif

                        <div class="row">
                            <!-- Main Content -->
                            <div class="col-lg-8">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Notification Details</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-8">
                                                <div class="mb-3">
                                                    <label class="form-label">Internal Name <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" name="name" 
                                                        value="{{ old('name', $notification->name ?? '') }}" 
                                                        placeholder="e.g., Summer Sale Flash Deal" required>
                                                    <small class="text-muted">For your reference only, not shown to users</small>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label class="form-label">Type <span class="text-danger">*</span></label>
                                                    <select class="form-select" name="type" id="notificationType" required>
                                                        <option value="flash_deal" {{ old('type', $notification->type ?? '') == 'flash_deal' ? 'selected' : '' }}>🔥 Flash Deal</option>
                                                        <option value="social_proof" {{ old('type', $notification->type ?? '') == 'social_proof' ? 'selected' : '' }}>✅ Social Proof</option>
                                                        <option value="promo" {{ old('type', $notification->type ?? '') == 'promo' ? 'selected' : '' }}>🎁 Promo</option>
                                                        <option value="info" {{ old('type', $notification->type ?? '') == 'info' ? 'selected' : '' }}>ℹ️ Info</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Title <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="title" id="notificationTitle"
                                                value="{{ old('title', $notification->title ?? '') }}" 
                                                placeholder="e.g., Flash Sale!" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Message Text <span class="text-danger">*</span></label>
                                            <textarea class="form-control" name="text" id="notificationText" rows="2" 
                                                placeholder="e.g., Get 25% off all safari tours today only!" required>{{ old('text', $notification->text ?? '') }}</textarea>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">CTA Button Text</label>
                                                    <input type="text" class="form-control" name="cta_text" 
                                                        value="{{ old('cta_text', $notification->cta_text ?? 'Learn More') }}" 
                                                        placeholder="e.g., View Deal">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">CTA Link</label>
                                                    <input type="text" class="form-control" name="cta_link" 
                                                        value="{{ old('cta_link', $notification->cta_link ?? '') }}" 
                                                        placeholder="e.g., /tours or https://...">
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Type-specific fields -->
                                        <div id="flashDealFields" class="type-fields">
                                            <div class="mb-3">
                                                <label class="form-label">Discount Badge</label>
                                                <input type="text" class="form-control" name="discount" 
                                                    value="{{ old('discount', $notification->discount ?? '') }}" 
                                                    placeholder="e.g., -25% or SAVE $50">
                                                <small class="text-muted">Shows as badge on the notification</small>
                                            </div>
                                        </div>

                                        <div id="promoFields" class="type-fields" style="display: none;">
                                            <div class="mb-3">
                                                <label class="form-label">Promo Code</label>
                                                <input type="text" class="form-control" name="promo_code" 
                                                    value="{{ old('promo_code', $notification->promo_code ?? '') }}" 
                                                    placeholder="e.g., SUMMER25">
                                                <small class="text-muted">Displays as "Code: SUMMER25"</small>
                                            </div>
                                        </div>

                                        <div id="socialProofFields" class="type-fields" style="display: none;">
                                            <div class="mb-3">
                                                <label class="form-label">Avatar Image URL</label>
                                                <input type="url" class="form-control" name="image" 
                                                    value="{{ old('image', $notification->image ?? '') }}" 
                                                    placeholder="https://example.com/avatar.jpg">
                                                <small class="text-muted">Optional avatar for social proof notification</small>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Custom Icon (Iconsax)</label>
                                            <input type="text" class="form-control" name="icon" 
                                                value="{{ old('icon', $notification->icon ?? '') }}" 
                                                placeholder="e.g., isax-flash-1 or isax-gift">
                                            <small class="text-muted">Leave blank for default icon based on type</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- Targeting -->
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Page Targeting</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Target Pages (one per line)</label>
                                                    <textarea class="form-control" name="target_pages" rows="4" 
                                                        placeholder="/tours&#10;/hotels&#10;/index*">{{ old('target_pages', isset($notification) && $notification->target_pages ? implode("\n", $notification->target_pages) : '') }}</textarea>
                                                    <small class="text-muted">Leave empty to show on all pages. Use * for wildcards.</small>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Excluded Pages (one per line)</label>
                                                    <textarea class="form-control" name="excluded_pages" rows="4" 
                                                        placeholder="/checkout*&#10;/admin*">{{ old('excluded_pages', isset($notification) && $notification->excluded_pages ? implode("\n", $notification->excluded_pages) : '') }}</textarea>
                                                    <small class="text-muted">Pages to never show this notification</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Sidebar -->
                            <div class="col-lg-4">
                                <!-- Publish Settings -->
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Publish</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" 
                                                    {{ old('is_active', $notification->is_active ?? true) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_active">
                                                    <strong>Active</strong>
                                                </label>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Priority</label>
                                            <input type="number" class="form-control" name="priority" 
                                                value="{{ old('priority', $notification->priority ?? 0) }}" min="0" max="100">
                                            <small class="text-muted">Higher = shown first (0-100)</small>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Display Duration (ms)</label>
                                            <input type="number" class="form-control" name="display_duration" 
                                                value="{{ old('display_duration', $notification->display_duration ?? 6000) }}" 
                                                min="1000" max="30000" step="1000">
                                            <small class="text-muted">How long notification shows (1-30 seconds)</small>
                                        </div>

                                        <hr>

                                        <div class="mb-3">
                                            <label class="form-label">Start Date</label>
                                            <input type="datetime-local" class="form-control" name="start_date" 
                                                value="{{ old('start_date', isset($notification) && $notification->start_date ? $notification->start_date->format('Y-m-d\TH:i') : '') }}">
                                            <small class="text-muted">Leave empty to start immediately</small>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">End Date</label>
                                            <input type="datetime-local" class="form-control" name="end_date" 
                                                value="{{ old('end_date', isset($notification) && $notification->end_date ? $notification->end_date->format('Y-m-d\TH:i') : '') }}">
                                            <small class="text-muted">Leave empty for no expiration</small>
                                        </div>

                                        <div class="d-grid gap-2">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="isax isax-tick-circle me-2"></i>{{ isset($notification) ? 'Update' : 'Create' }} Notification
                                            </button>
                                            <a href="{{ route('admin.corner-notifications.index') }}" class="btn btn-outline-secondary">
                                                Cancel
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Live Preview -->
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0"><i class="isax isax-eye me-2"></i>Live Preview</h6>
                                    </div>
                                    <div class="card-body">
                                        <div id="previewContainer" style="position: relative; min-height: 120px;">
                                            <div id="previewNotification" class="notification-preview">
                                                <!-- Preview will be rendered here -->
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-outline-primary btn-sm w-100 mt-3" onclick="updatePreview()">
                                            <i class="isax isax-refresh me-2"></i>Refresh Preview
                                        </button>
                                    </div>
                                </div>

                                @if(isset($notification))
                                <!-- Stats -->
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0"><i class="isax isax-chart-2 me-2"></i>Statistics</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row text-center">
                                            <div class="col-4">
                                                <h4 class="mb-0">{{ number_format($notification->display_count) }}</h4>
                                                <small class="text-muted">Displays</small>
                                            </div>
                                            <div class="col-4">
                                                <h4 class="mb-0">{{ number_format($notification->click_count) }}</h4>
                                                <small class="text-muted">Clicks</small>
                                            </div>
                                            <div class="col-4">
                                                <h4 class="mb-0 text-success">{{ $notification->click_through_rate }}%</h4>
                                                <small class="text-muted">CTR</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

<style>
    .notification-preview {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        padding: 16px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        border-left: 4px solid #6c5ce7;
        position: relative;
    }
    .notification-preview.flash_deal { border-left-color: #e74c3c; }
    .notification-preview.social_proof { border-left-color: #27ae60; }
    .notification-preview.promo { border-left-color: #f39c12; }
    .notification-preview.info { border-left-color: #3498db; }
    
    .preview-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        flex-shrink: 0;
    }
    .flash_deal .preview-icon { background: linear-gradient(135deg, #e74c3c, #c0392b); }
    .social_proof .preview-icon { background: linear-gradient(135deg, #27ae60, #219a52); }
    .promo .preview-icon { background: linear-gradient(135deg, #f39c12, #e67e22); }
    .info .preview-icon { background: linear-gradient(135deg, #3498db, #2980b9); }
    
    .preview-content { flex: 1; }
    .preview-title { font-size: 14px; font-weight: 600; margin: 0 0 4px 0; }
    .preview-text { font-size: 13px; color: #636e72; margin: 0; }
    .preview-badge {
        position: absolute;
        top: -8px;
        right: -8px;
        background: #e74c3c;
        color: #fff;
        font-size: 10px;
        padding: 3px 8px;
        border-radius: 10px;
    }
</style>

@push('scripts')
<script>
    // Show/hide type-specific fields
    document.getElementById('notificationType').addEventListener('change', function() {
        document.querySelectorAll('.type-fields').forEach(el => el.style.display = 'none');
        
        switch(this.value) {
            case 'flash_deal':
                document.getElementById('flashDealFields').style.display = 'block';
                break;
            case 'promo':
                document.getElementById('promoFields').style.display = 'block';
                break;
            case 'social_proof':
                document.getElementById('socialProofFields').style.display = 'block';
                break;
        }
        updatePreview();
    });

    // Trigger on load
    document.getElementById('notificationType').dispatchEvent(new Event('change'));

    // Update preview
    function updatePreview() {
        const type = document.getElementById('notificationType').value;
        const title = document.getElementById('notificationTitle').value || 'Notification Title';
        const text = document.getElementById('notificationText').value || 'Notification message text';
        const discount = document.querySelector('[name="discount"]').value;
        
        let iconClass = 'isax isax-info-circle';
        switch(type) {
            case 'flash_deal': iconClass = 'isax isax-flash-1'; break;
            case 'social_proof': iconClass = 'isax isax-user-tick'; break;
            case 'promo': iconClass = 'isax isax-gift'; break;
        }

        const preview = document.getElementById('previewNotification');
        preview.className = 'notification-preview ' + type;
        preview.innerHTML = `
            <div class="preview-icon">
                <i class="${iconClass}"></i>
            </div>
            <div class="preview-content">
                <p class="preview-title">${title}</p>
                <p class="preview-text">${text}</p>
            </div>
            ${discount ? `<span class="preview-badge">${discount}</span>` : ''}
        `;
    }

    // Update preview on input
    ['notificationTitle', 'notificationText'].forEach(id => {
        document.getElementById(id).addEventListener('input', updatePreview);
    });
    document.querySelector('[name="discount"]').addEventListener('input', updatePreview);

    // Initial preview
    updatePreview();
</script>
@endpush
