<?php $page = "admin-corner-notifications"; ?>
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
                    <!-- Header with Add Button -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h4 class="mb-1">Corner Notifications</h4>
                            <p class="text-muted mb-0">Manage popup notifications displayed to visitors</p>
                        </div>
                        <a href="{{ route('admin.corner-notifications.create') }}" class="btn btn-primary">
                            <i class="isax isax-add me-1"></i>Add Notification
                        </a>
                    </div>

                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    <!-- Stats Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <p class="text-muted mb-1 small">Total</p>
                                            <h4 class="mb-0">{{ $stats['total'] }}</h4>
                                        </div>
                                        <div class="bg-primary-transparent rounded-circle p-2">
                                            <i class="isax isax-notification text-primary fs-4"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <p class="text-muted mb-1 small">Active</p>
                                            <h4 class="mb-0 text-success">{{ $stats['active'] }}</h4>
                                        </div>
                                        <div class="bg-success-transparent rounded-circle p-2">
                                            <i class="isax isax-tick-circle text-success fs-4"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <p class="text-muted mb-1 small">Displays</p>
                                            <h4 class="mb-0">{{ number_format($stats['total_displays']) }}</h4>
                                        </div>
                                        <div class="bg-info-transparent rounded-circle p-2">
                                            <i class="isax isax-eye text-info fs-4"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <p class="text-muted mb-1 small">Clicks</p>
                                            <h4 class="mb-0">{{ number_format($stats['total_clicks']) }}</h4>
                                        </div>
                                        <div class="bg-warning-transparent rounded-circle p-2">
                                            <i class="isax isax-mouse-1 text-warning fs-4"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Notifications List -->
                        <div class="col-lg-8">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">All Notifications</h5>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Notification</th>
                                                    <th>Type</th>
                                                    <th>Stats</th>
                                                    <th>Status</th>
                                                    <th class="text-end">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($notifications as $notification)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="notification-preview-icon me-3 bg-{{ $notification->type_color }}-transparent text-{{ $notification->type_color }}" style="width: 40px; height: 40px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                                @if($notification->type == 'flash_deal')
                                                                    <i class="isax isax-flash-1"></i>
                                                                @elseif($notification->type == 'social_proof')
                                                                    <i class="isax isax-user-tick"></i>
                                                                @elseif($notification->type == 'promo')
                                                                    <i class="isax isax-gift"></i>
                                                                @else
                                                                    <i class="isax isax-info-circle"></i>
                                                                @endif
                                                            </div>
                                                            <div>
                                                                <h6 class="mb-0">{{ $notification->name }}</h6>
                                                                <small class="text-muted">{{ Str::limit($notification->title, 40) }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-{{ $notification->type_color }}-light text-{{ $notification->type_color }}">{{ $notification->type_label }}</span>
                                                    </td>
                                                    <td>
                                                        <small>
                                                            <i class="isax isax-eye text-muted me-1"></i>{{ number_format($notification->display_count) }}
                                                            <i class="isax isax-mouse-1 text-muted ms-2 me-1"></i>{{ number_format($notification->click_count) }}
                                                            <br>
                                                            <span class="text-success">{{ $notification->click_through_rate }}% CTR</span>
                                                        </small>
                                                    </td>
                                                    <td>
                                                        <div class="form-check form-switch">
                                                            <input class="form-check-input toggle-status" type="checkbox" 
                                                                data-id="{{ $notification->id }}" 
                                                                {{ $notification->is_active ? 'checked' : '' }}>
                                                        </div>
                                                        @if($notification->start_date || $notification->end_date)
                                                        <small class="text-muted d-block">
                                                            @if($notification->start_date && $notification->start_date > now())
                                                                Starts {{ $notification->start_date->format('M d') }}
                                                            @elseif($notification->end_date)
                                                                Ends {{ $notification->end_date->format('M d') }}
                                                            @endif
                                                        </small>
                                                        @endif
                                                    </td>
                                                    <td class="text-end">
                                                        <div class="dropdown">
                                                            <button class="btn btn-sm btn-light" data-bs-toggle="dropdown">
                                                                <i class="isax isax-more"></i>
                                                            </button>
                                                            <ul class="dropdown-menu dropdown-menu-end">
                                                                <li>
                                                                    <a class="dropdown-item" href="{{ route('admin.corner-notifications.edit', $notification) }}">
                                                                        <i class="isax isax-edit-2 me-2"></i>Edit
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <a class="dropdown-item" href="{{ route('admin.corner-notifications.duplicate', $notification) }}">
                                                                        <i class="isax isax-copy me-2"></i>Duplicate
                                                                    </a>
                                                                </li>
                                                                <li>
                                                                    <form action="{{ route('admin.corner-notifications.reset-stats', $notification) }}" method="POST" class="d-inline">
                                                                        @csrf
                                                                        <button type="submit" class="dropdown-item">
                                                                            <i class="isax isax-refresh me-2"></i>Reset Stats
                                                                        </button>
                                                                    </form>
                                                                </li>
                                                                <li><hr class="dropdown-divider"></li>
                                                                <li>
                                                                    <form action="{{ route('admin.corner-notifications.destroy', $notification) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this notification?')">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit" class="dropdown-item text-danger">
                                                                            <i class="isax isax-trash me-2"></i>Delete
                                                                        </button>
                                                                    </form>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @empty
                                                <tr>
                                                    <td colspan="5" class="text-center py-4">
                                                        <div class="text-muted">
                                                            <i class="isax isax-notification-bing fs-1 mb-3 d-block"></i>
                                                            No notifications yet
                                                        </div>
                                                        <a href="{{ route('admin.corner-notifications.create') }}" class="btn btn-primary btn-sm mt-2">
                                                            Create First Notification
                                                        </a>
                                                    </td>
                                                </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                @if($notifications->hasPages())
                                <div class="card-footer">
                                    {{ $notifications->links() }}
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Settings Sidebar -->
                        <div class="col-lg-4">
                            <!-- Global Settings -->
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0"><i class="isax isax-setting-2 me-2"></i>Global Settings</h6>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('admin.corner-notifications.update-settings') }}" method="POST">
                                        @csrf
                                        
                                        <div class="mb-3">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" name="enabled" id="enabled" 
                                                    {{ ($settings['enabled'] ?? true) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="enabled">
                                                    <strong>Enable Notifications</strong>
                                                </label>
                                            </div>
                                            <small class="text-muted">Turn all corner notifications on/off</small>
                                        </div>

                                        <hr>

                                        <div class="mb-3">
                                            <label class="form-label">Display Interval (ms)</label>
                                            <input type="number" class="form-control" name="display_interval" 
                                                value="{{ $settings['display_interval'] ?? 45000 }}" min="10000" max="300000">
                                            <small class="text-muted">Time between notifications (10-300 seconds)</small>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Initial Delay (ms)</label>
                                            <input type="number" class="form-control" name="initial_delay" 
                                                value="{{ $settings['initial_delay'] ?? 5000 }}" min="1000" max="60000">
                                            <small class="text-muted">Delay before first notification</small>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Max Visible</label>
                                            <select class="form-select" name="max_visible">
                                                @for($i = 1; $i <= 5; $i++)
                                                <option value="{{ $i }}" {{ ($settings['max_visible'] ?? 2) == $i ? 'selected' : '' }}>{{ $i }}</option>
                                                @endfor
                                            </select>
                                            <small class="text-muted">Maximum notifications shown at once</small>
                                        </div>

                                        <hr>

                                        <div class="mb-3">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" name="social_proof_enabled" id="social_proof_enabled"
                                                    {{ ($settings['social_proof_enabled'] ?? true) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="social_proof_enabled">
                                                    <strong>Auto Social Proof</strong>
                                                </label>
                                            </div>
                                            <small class="text-muted">Auto-generate "Someone just booked" notifications</small>
                                        </div>

                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="isax isax-tick-circle me-2"></i>Save Settings
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Quick Preview -->
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0"><i class="isax isax-eye me-2"></i>Preview</h6>
                                </div>
                                <div class="card-body">
                                    <button type="button" class="btn btn-danger btn-sm mb-2 w-100" onclick="triggerPreview('flash_deal')">
                                        <i class="isax isax-flash-1 me-2"></i>Test Flash Deal
                                    </button>
                                    <button type="button" class="btn btn-success btn-sm mb-2 w-100" onclick="triggerPreview('social_proof')">
                                        <i class="isax isax-user-tick me-2"></i>Test Social Proof
                                    </button>
                                    <button type="button" class="btn btn-warning btn-sm mb-2 w-100" onclick="triggerPreview('promo')">
                                        <i class="isax isax-gift me-2"></i>Test Promo
                                    </button>
                                    <button type="button" class="btn btn-info btn-sm w-100" onclick="triggerPreview('info')">
                                        <i class="isax isax-info-circle me-2"></i>Test Info
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    // Toggle notification status
    document.querySelectorAll('.toggle-status').forEach(toggle => {
        toggle.addEventListener('change', function() {
            const id = this.dataset.id;
            fetch(`{{ url('admin/corner-notifications') }}/${id}/toggle`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Show toast or feedback
                }
            });
        });
    });

    // Trigger preview notification
    function triggerPreview(type) {
        if (typeof CornerNotifications !== 'undefined') {
            switch(type) {
                case 'flash_deal':
                    CornerNotifications.flashDeal('Test Flash Deal!', 'This is a preview of flash deal notification', '-25%', '#', 'View Deal');
                    break;
                case 'social_proof':
                    CornerNotifications.socialProof('Test User', 'just booked', 'Sample Tour Package', 'Nairobi', 'Just now');
                    break;
                case 'promo':
                    CornerNotifications.promo('Test Promo!', 'This is a preview of promo notification', 'TESTCODE', '#', 'Claim Now');
                    break;
                case 'info':
                    CornerNotifications.info('Test Info', 'This is a preview of info notification', '#', 'Learn More');
                    break;
            }
        } else {
            alert('Corner Notifications not loaded on this page');
        }
    }
</script>
@endpush
