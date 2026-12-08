<?php $page="agent-notifications";?>
@extends('layout.mainlayout')
@section('content')

    <!-- Page Wrapper -->
    <div class="content">
        <div class="container">

            <div class="row">

                <!-- Sidebar -->
                @include('layout.partials.agent-sidebar', ['activePage' => 'notifications'])
                <!-- /Sidebar -->

                <!-- Notifications -->
                <div class="col-xl-9 col-lg-8">
                    <div class="card shadow-none mb-0">
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center flex-wrap row-gap-3">
                                <h6>Notifications <span class="badge bg-primary ms-2">{{ $notifications->total() }}</span></h6>
                                <div class="d-flex">
                                    <button type="button" class="btn btn-light btn-sm d-flex align-items-center me-2" id="markAllReadBtn">
                                        <i class="isax isax-tick-square me-2"></i>Mark all as Read
                                    </button>
                                    <button type="button" class="btn btn-primary btn-sm d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#delete_all_modal">
                                        <i class="isax isax-trash me-2"></i>Delete All
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            @forelse($notifications as $notification)
                            <div class="card notification-card {{ !$notification->is_read ? 'border-primary' : '' }}" data-notification-id="{{ $notification->id }}">
                                <div class="card-body d-sm-flex align-items-center">
                                    <span class="avatar avatar-lg rounded-circle {{ \App\Http\Controllers\AgentNotificationController::getBadgeColor($notification->type) }} flex-shrink-0 me-sm-3 mb-3 mb-sm-0">
                                        <i class="isax {{ \App\Http\Controllers\AgentNotificationController::getIconClass($notification->type) }}"></i>
                                    </span>
                                    <div class="flex-fill">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h6 class="fs-16">
                                                {{ $notification->title }}
                                                @if(!$notification->is_read)
                                                <span class="badge bg-primary ms-2 badge-sm">New</span>
                                                @endif
                                            </h6>
                                            <div class="d-flex gap-2">
                                                @if(!$notification->is_read)
                                                <button type="button" class="btn btn-light btn-sm mark-read-btn" data-id="{{ $notification->id }}" title="Mark as read">
                                                    <i class="isax isax-tick-circle"></i>
                                                </button>
                                                @endif
                                                <button type="button" class="btn btn-primary btn-sm delete-notification-btn" data-id="{{ $notification->id }}" title="Delete">
                                                    <i class="isax isax-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <p class="mb-1">
                                            {{ $notification->message }}
                                            @if(!$notification->is_read)
                                            <i class="ti ti-point-filled text-primary"></i>
                                            @endif
                                        </p>
                                        @if($notification->action_url)
                                        <a href="{{ $notification->action_url }}" class="btn btn-sm btn-outline-primary mt-2">View Details</a>
                                        @endif
                                        <p class="text-gray-9 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-5">
                                <span class="avatar avatar-xl rounded-circle bg-light mb-3">
                                    <i class="isax isax-notification-bing5 fs-24 text-muted"></i>
                                </span>
                                <h6 class="text-muted">No Notifications</h6>
                                <p class="text-muted mb-0">You're all caught up! No new notifications at this time.</p>
                            </div>
                            @endforelse

                            @if($notifications->hasPages())
                            <div class="d-flex justify-content-center mt-4">
                                {{ $notifications->links() }}
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                <!-- /Notifications -->

            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->

    <!-- Delete All Modal -->
    <div class="modal fade" id="delete_all_modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center pb-4">
                    <span class="avatar avatar-xl rounded-circle bg-danger mb-3">
                        <i class="isax isax-trash fs-24"></i>
                    </span>
                    <h5>Delete All Notifications?</h5>
                    <p class="text-muted">Are you sure you want to delete all notifications? This action cannot be undone.</p>
                    <div class="d-flex justify-content-center gap-3 mt-4">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-danger" id="confirmDeleteAllBtn">Delete All</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- ========================
        End Page Content
    ========================= -->

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    // Mark single notification as read
    document.querySelectorAll('.mark-read-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const card = this.closest('.notification-card');
            
            fetch(`{{ url('agent/notifications/mark-read') }}/${id}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    card.classList.remove('border-primary');
                    card.querySelector('.badge-sm')?.remove();
                    card.querySelector('.ti-point-filled')?.remove();
                    this.remove();
                }
            })
            .catch(error => console.error('Error:', error));
        });
    });

    // Mark all as read
    document.getElementById('markAllReadBtn')?.addEventListener('click', function() {
        fetch('{{ route("agent.notifications.mark-all-read") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.querySelectorAll('.notification-card').forEach(card => {
                    card.classList.remove('border-primary');
                    card.querySelector('.badge-sm')?.remove();
                    card.querySelector('.ti-point-filled')?.remove();
                    card.querySelector('.mark-read-btn')?.remove();
                });
            }
        })
        .catch(error => console.error('Error:', error));
    });

    // Delete single notification
    document.querySelectorAll('.delete-notification-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const card = this.closest('.notification-card');
            
            if (confirm('Delete this notification?')) {
                fetch(`{{ url('agent/notifications') }}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        card.remove();
                        // Check if no notifications left
                        if (document.querySelectorAll('.notification-card').length === 0) {
                            location.reload();
                        }
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        });
    });

    // Delete all notifications
    document.getElementById('confirmDeleteAllBtn')?.addEventListener('click', function() {
        fetch('{{ route("agent.notifications.destroy-all") }}', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        })
        .catch(error => console.error('Error:', error));
    });
});
</script>
@endpush