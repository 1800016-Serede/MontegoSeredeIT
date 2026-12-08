<?php $page="admin-promotions";?>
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

                <!-- Promotions Management -->
                <div class="col-xl-9 col-lg-8">
                    
                    <!-- Stats Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3 col-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body text-center py-3">
                                    <i class="isax isax-ticket-discount text-primary mb-2" style="font-size: 28px;"></i>
                                    <h4 class="mb-0">{{ $stats['total'] }}</h4>
                                    <small class="text-muted">Total Promos</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body text-center py-3">
                                    <i class="isax isax-tick-circle text-success mb-2" style="font-size: 28px;"></i>
                                    <h4 class="mb-0">{{ $stats['active'] }}</h4>
                                    <small class="text-muted">Active Now</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body text-center py-3">
                                    <i class="isax isax-user-tick text-info mb-2" style="font-size: 28px;"></i>
                                    <h4 class="mb-0">{{ $stats['total_claims'] }}</h4>
                                    <small class="text-muted">Total Claims</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body text-center py-3">
                                    <i class="isax isax-money-send text-warning mb-2" style="font-size: 28px;"></i>
                                    <h4 class="mb-0">${{ number_format($stats['total_discount_given'], 0) }}</h4>
                                    <small class="text-muted">Total Discounts</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <h5 class="mb-0">
                                <i class="isax isax-ticket-discount me-2"></i>Promotions & Promo Codes
                            </h5>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin-promotions.export') }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="isax isax-document-download me-1"></i>Export
                                </a>
                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addPromotionModal">
                                    <i class="isax isax-add me-1"></i>Add Promotion
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Code</th>
                                            <th>Title</th>
                                            <th>Discount</th>
                                            <th>Service</th>
                                            <th>Claims</th>
                                            <th>Used</th>
                                            <th>Valid Until</th>
                                            <th>Status</th>
                                            <th width="150">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($promotions as $promo)
                                        <tr data-promo-id="{{ $promo->id }}">
                                            <td>
                                                <code class="bg-light px-2 py-1 rounded fw-bold">{{ $promo->code }}</code>
                                            </td>
                                            <td>
                                                <div>{{ $promo->title }}</div>
                                                @if($promo->new_users_only)
                                                    <span class="badge bg-warning text-dark" style="font-size: 10px;">New Users</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($promo->discount_type === 'percentage')
                                                    <span class="text-success fw-bold">{{ $promo->discount_value }}%</span>
                                                @else
                                                    <span class="text-success fw-bold">${{ number_format($promo->discount_value, 0) }}</span>
                                                @endif
                                                @if($promo->max_discount_amount)
                                                    <br><small class="text-muted">Max: ${{ number_format($promo->max_discount_amount, 0) }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $promo->service_type === 'all' ? 'secondary' : 'info' }}">
                                                    {{ ucfirst($promo->service_type) }}
                                                </span>
                                            </td>
                                            <td>{{ $promo->user_promotions_count ?? 0 }}</td>
                                            <td>{{ $promo->used_count ?? 0 }}</td>
                                            <td>
                                                @if($promo->valid_until)
                                                    @if($promo->valid_until < now())
                                                        <span class="text-danger">Expired</span>
                                                    @else
                                                        {{ \Carbon\Carbon::parse($promo->valid_until)->format('M d, Y') }}
                                                    @endif
                                                @else
                                                    <span class="text-muted">No expiry</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($promo->is_active)
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-secondary">Inactive</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <button type="button" class="btn btn-outline-primary edit-btn" 
                                                            data-id="{{ $promo->id }}" title="Edit">
                                                        <i class="isax isax-edit-2"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-outline-{{ $promo->is_active ? 'warning' : 'success' }} toggle-btn"
                                                            data-id="{{ $promo->id }}" data-active="{{ $promo->is_active }}" title="{{ $promo->is_active ? 'Deactivate' : 'Activate' }}">
                                                        <i class="isax isax-{{ $promo->is_active ? 'eye-slash' : 'eye' }}"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-outline-info duplicate-btn"
                                                            data-id="{{ $promo->id }}" title="Duplicate">
                                                        <i class="isax isax-copy"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-outline-danger delete-btn"
                                                            data-id="{{ $promo->id }}" data-code="{{ $promo->code }}" title="Delete">
                                                        <i class="isax isax-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="9" class="text-center text-muted py-4">
                                                <i class="isax isax-ticket-discount mb-2" style="font-size: 48px;"></i>
                                                <p class="mb-0">No promotions found. Create your first promotion!</p>
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            {{ $promotions->links() }}
                        </div>
                    </div>
                </div>
                <!-- /Promotions Management -->
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->

    <!-- Add Promotion Modal -->
    <div class="modal fade" id="addPromotionModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="isax isax-ticket-discount me-2"></i>Add New Promotion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="addPromotionForm">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Promo Code <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="code" maxlength="20" required style="text-transform: uppercase;" placeholder="e.g. SUMMER20">
                                    <small class="text-muted">Unique code users will enter</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="title" required placeholder="e.g. Summer Sale 20% Off">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <input type="text" class="form-control" name="description" placeholder="Brief description of the promotion">
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Discount Type <span class="text-danger">*</span></label>
                                    <select class="form-select" name="discount_type" required>
                                        <option value="percentage">Percentage (%)</option>
                                        <option value="fixed">Fixed Amount ($)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Discount Value <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" class="form-control" name="discount_value" required placeholder="e.g. 15">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Max Discount ($)</label>
                                    <input type="number" step="0.01" class="form-control" name="max_discount_amount" placeholder="Optional cap">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Min Booking Amount ($)</label>
                                    <input type="number" step="0.01" class="form-control" name="min_booking_amount" value="0" placeholder="0">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Service Type</label>
                                    <select class="form-select" name="service_type">
                                        <option value="all">All Services</option>
                                        <option value="hotels">Hotels Only</option>
                                        <option value="flights">Flights Only</option>
                                        <option value="tours">Tours Only</option>
                                        <option value="cars">Car Rentals Only</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Usage Limit Per User</label>
                                    <input type="number" class="form-control" name="usage_limit_per_user" value="1" min="1">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Valid From</label>
                                    <input type="date" class="form-control" name="valid_from">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Valid Until</label>
                                    <input type="date" class="form-control" name="valid_until">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="new_users_only" id="addNewUsersOnly">
                                        <label class="form-check-label" for="addNewUsersOnly">
                                            New Users Only
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="requires_login" id="addRequiresLogin" checked>
                                        <label class="form-check-label" for="addRequiresLogin">
                                            Requires Login
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="is_active" id="addIsActive" checked>
                                        <label class="form-check-label" for="addIsActive">
                                            Active
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Promotion</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Promotion Modal -->
    <div class="modal fade" id="editPromotionModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="isax isax-edit-2 me-2"></i>Edit Promotion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editPromotionForm">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="promotion_id" id="editPromotionId">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Promo Code <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="code" id="editCode" maxlength="20" required style="text-transform: uppercase;">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="title" id="editTitle" required>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <input type="text" class="form-control" name="description" id="editDescription">
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Discount Type <span class="text-danger">*</span></label>
                                    <select class="form-select" name="discount_type" id="editDiscountType" required>
                                        <option value="percentage">Percentage (%)</option>
                                        <option value="fixed">Fixed Amount ($)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Discount Value <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" class="form-control" name="discount_value" id="editDiscountValue" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Max Discount ($)</label>
                                    <input type="number" step="0.01" class="form-control" name="max_discount_amount" id="editMaxDiscount">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Min Booking Amount ($)</label>
                                    <input type="number" step="0.01" class="form-control" name="min_booking_amount" id="editMinAmount">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Service Type</label>
                                    <select class="form-select" name="service_type" id="editServiceType">
                                        <option value="all">All Services</option>
                                        <option value="hotels">Hotels Only</option>
                                        <option value="flights">Flights Only</option>
                                        <option value="tours">Tours Only</option>
                                        <option value="cars">Car Rentals Only</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Usage Limit Per User</label>
                                    <input type="number" class="form-control" name="usage_limit_per_user" id="editUsageLimit" min="1">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Valid From</label>
                                    <input type="date" class="form-control" name="valid_from" id="editValidFrom">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Valid Until</label>
                                    <input type="date" class="form-control" name="valid_until" id="editValidUntil">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="new_users_only" id="editNewUsersOnly">
                                        <label class="form-check-label" for="editNewUsersOnly">
                                            New Users Only
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="requires_login" id="editRequiresLogin">
                                        <label class="form-check-label" for="editRequiresLogin">
                                            Requires Login
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="is_active" id="editIsActive">
                                        <label class="form-check-label" for="editIsActive">
                                            Active
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Usage Stats -->
                        <div class="alert alert-info mt-3" id="editUsageStats">
                            <div class="row text-center">
                                <div class="col-4">
                                    <h5 class="mb-0" id="statsClaimsCount">0</h5>
                                    <small>Claims</small>
                                </div>
                                <div class="col-4">
                                    <h5 class="mb-0" id="statsUsedCount">0</h5>
                                    <small>Used</small>
                                </div>
                                <div class="col-4">
                                    <h5 class="mb-0" id="statsDiscountGiven">$0</h5>
                                    <small>Discounts Given</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Promotion</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title text-danger"><i class="isax isax-warning-2 me-2"></i>Delete Promotion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <p>Are you sure you want to delete promotion <strong id="deletePromoCode"></strong>?</p>
                    <p class="text-muted small">This action cannot be undone. If the promo has been used, it will be deactivated instead.</p>
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const csrfToken = '{{ csrf_token() }}';
    
    // Add Promotion
    document.getElementById('addPromotionForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const data = Object.fromEntries(formData.entries());
        data.new_users_only = formData.has('new_users_only');
        data.requires_login = formData.has('requires_login');
        data.is_active = formData.has('is_active');
        
        fetch('{{ route("admin-promotions.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(Object.values(data.errors).flat().join('\n'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        });
    });
    
    // Edit Promotion - Load Data
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const promoId = this.dataset.id;
            
            fetch(`{{ url('/admin-promotions') }}/${promoId}`, {
                headers: { 'Accept': 'application/json' }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const promo = data.promotion;
                    document.getElementById('editPromotionId').value = promo.id;
                    document.getElementById('editCode').value = promo.code;
                    document.getElementById('editTitle').value = promo.title;
                    document.getElementById('editDescription').value = promo.description || '';
                    document.getElementById('editDiscountType').value = promo.discount_type;
                    document.getElementById('editDiscountValue').value = promo.discount_value;
                    document.getElementById('editMaxDiscount').value = promo.max_discount_amount || '';
                    document.getElementById('editMinAmount').value = promo.min_booking_amount || '';
                    document.getElementById('editServiceType').value = promo.service_type || 'all';
                    document.getElementById('editUsageLimit').value = promo.usage_limit_per_user || 1;
                    document.getElementById('editValidFrom').value = promo.valid_from ? promo.valid_from.split('T')[0] : '';
                    document.getElementById('editValidUntil').value = promo.valid_until ? promo.valid_until.split('T')[0] : '';
                    document.getElementById('editNewUsersOnly').checked = promo.new_users_only;
                    document.getElementById('editRequiresLogin').checked = promo.requires_login;
                    document.getElementById('editIsActive').checked = promo.is_active;
                    
                    // Stats
                    document.getElementById('statsClaimsCount').textContent = data.claims_count || 0;
                    document.getElementById('statsUsedCount').textContent = data.used_count || 0;
                    
                    new bootstrap.Modal(document.getElementById('editPromotionModal')).show();
                }
            });
        });
    });
    
    // Update Promotion
    document.getElementById('editPromotionForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const promoId = document.getElementById('editPromotionId').value;
        const formData = new FormData(this);
        const data = Object.fromEntries(formData.entries());
        data.new_users_only = formData.has('new_users_only');
        data.requires_login = formData.has('requires_login');
        data.is_active = formData.has('is_active');
        
        fetch(`{{ url('/admin-promotions') }}/${promoId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(Object.values(data.errors).flat().join('\n'));
            }
        });
    });
    
    // Toggle Status
    document.querySelectorAll('.toggle-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const promoId = this.dataset.id;
            
            fetch(`{{ url('/admin-promotions') }}/${promoId}/toggle`, {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        });
    });
    
    // Duplicate
    document.querySelectorAll('.duplicate-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const promoId = this.dataset.id;
            
            fetch(`{{ url('/admin-promotions') }}/${promoId}/duplicate`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        });
    });
    
    // Delete
    let deletePromoId = null;
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            deletePromoId = this.dataset.id;
            document.getElementById('deletePromoCode').textContent = this.dataset.code;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        });
    });
    
    document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
        if (!deletePromoId) return;
        
        fetch(`{{ url('/admin-promotions') }}/${deletePromoId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            }
        });
    });
});
</script>
@endpush
