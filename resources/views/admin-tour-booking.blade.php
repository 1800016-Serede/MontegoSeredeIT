<?php $page="admin-tour-booking";?>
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
                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h4 class="mb-0">Tour Bookings</h4>
                                <div class="d-flex gap-2">
                                    <input type="text" class="form-control" placeholder="Search bookings..." style="width: 200px;">
                                    <select class="form-control" style="width: 150px;">
                                        <option>All Status</option>
                                        <option>Confirmed</option>
                                        <option>Pending</option>
                                        <option>Cancelled</option>
                                    </select>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Tour Package</th>
                                                    <th>Customer</th>
                                                    <th>Travel Date</th>
                                                    <th>Duration</th>
                                                    <th>Amount</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($tourBookings as $booking)
                                                <tr>
                                                    <td><a href="#" class="link-primary">#T-{{ $booking->id }}</a></td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <img src="{{ $booking->bookable ? URL::asset($booking->bookable->image ?? 'build/img/tours/tours-01.jpg') : URL::asset('build/img/tours/tours-01.jpg') }}" class="rounded me-2" width="40" height="40" alt="Tour">
                                                            <div>
                                                                <div class="fw-medium">{{ $booking->bookable ? ($booking->bookable->name ?? 'Tour Package') : 'Tour Package' }}</div>
                                                                <small class="text-muted">{{ $booking->bookable ? ($booking->bookable->location ?? 'Location') : 'N/A' }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <div class="fw-medium">{{ $booking->user->name ?? 'Guest' }}</div>
                                                            <small class="text-muted">{{ $booking->user->email ?? 'N/A' }}</small>
                                                        </div>
                                                    </td>
                                                    <td>{{ $booking->travel_date ?? $booking->created_at->format('Y-m-d') }}</td>
                                                    <td>{{ $booking->duration ?? '7 Days' }}</td>
                                                    <td class="fw-medium">${{ number_format($booking->total_price, 2) }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $booking->status === 'confirmed' ? 'success' : ($booking->status === 'pending' ? 'warning' : 'secondary') }}">
                                                            {{ ucfirst($booking->status ?? 'pending') }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                                Actions
                                                            </button>
                                                            <ul class="dropdown-menu">
                                                                <li><a class="dropdown-item view-booking-btn" href="#" data-id="{{ $booking->id }}"><i class="fas fa-eye"></i> View Details</a></li>
                                                                <li><a class="dropdown-item edit-booking-btn" href="#" data-id="{{ $booking->id }}"><i class="fas fa-edit"></i> Edit Booking</a></li>
                                                                <li><a class="dropdown-item" href="{{ route('admin-tour-booking.invoice', $booking->id) }}" target="_blank"><i class="fas fa-print"></i> Print Invoice</a></li>
                                                                @if($booking->status === 'pending')
                                                                    <li><a class="dropdown-item text-success confirm-booking-btn" href="#" data-id="{{ $booking->id }}"><i class="fas fa-check"></i> Confirm Booking</a></li>
                                                                @endif
                                                                <li><a class="dropdown-item text-danger cancel-booking-btn" href="#" data-id="{{ $booking->id }}"><i class="fas fa-times"></i> Cancel Booking</a></li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @empty
                                                <tr>
                                                    <td colspan="8" class="text-center py-4">
                                                        <i class="isax isax-location fs-48 text-muted mb-3"></i>
                                                        <h6 class="text-muted">No Tour Bookings Found</h6>
                                                        <p class="fs-14 text-muted">Tour bookings will appear here when customers make reservations</p>
                                                    </td>
                                                </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Pagination -->
                                    <div class="d-flex justify-content-center mt-3">
                                        <nav aria-label="Page navigation">
                                            <ul class="pagination">
                                                <li class="page-item disabled">
                                                    <span class="page-link">Previous</span>
                                                </li>
                                                <li class="page-item active">
                                                    <span class="page-link">1</span>
                                                </li>
                                                <li class="page-item">
                                                    <a class="page-link" href="#">2</a>
                                                </li>
                                                <li class="page-item">
                                                    <a class="page-link" href="#">3</a>
                                                </li>
                                                <li class="page-item">
                                                    <a class="page-link" href="#">Next</a>
                                                </li>
                                            </ul>
                                        </nav>
                                    </div>

                                    @if($tours->count() > 0)
                                    <div class="mt-4">
                                        <h6 class="mb-3">Available Tour Packages</h6>
                                        <div class="row">
                                            @foreach($tours->take(6) as $tour)
                                            <div class="col-md-4 mb-3">
                                                <div class="card">
                                                    <img src="{{ URL::asset($tour->image ?? 'build/img/tours/tours-01.jpg') }}" class="card-img-top" alt="{{ $tour->name }}" style="height: 150px; object-fit: cover;">
                                                    <div class="card-body p-2">
                                                        <h6 class="card-title mb-1">{{ $tour->name ?? 'Tour Package' }}</h6>
                                                        <p class="card-text small text-muted mb-1">{{ $tour->location ?? 'Location' }}</p>
                                                        <p class="card-text small mb-1">${{ number_format($tour->price ?? 0, 2) }}</p>
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <small class="text-muted">{{ $tour->bookings->count() }} bookings</small>
                                                            <a href="{{ route('add-tour') }}" class="btn btn-sm btn-primary">Edit</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->

    <!-- ========================
        End Page Content
    ========================= -->

    <!-- View Booking Details Modal -->
    <div class="modal fade" id="viewBookingModal" tabindex="-1" aria-labelledby="viewBookingModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="viewBookingModalLabel"><i class="fas fa-eye me-2"></i>Booking Details</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="viewBookingContent">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Booking Modal -->
    <div class="modal fade" id="editBookingModal" tabindex="-1" aria-labelledby="editBookingModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title" id="editBookingModalLabel"><i class="fas fa-edit me-2"></i>Edit Booking</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editBookingForm">
                    <div class="modal-body">
                        <input type="hidden" id="editBookingId">
                        <div class="mb-3">
                            <label for="editTravelDate" class="form-label">Travel Date</label>
                            <input type="date" class="form-control" id="editTravelDate" name="travel_date">
                        </div>
                        <div class="mb-3">
                            <label for="editDuration" class="form-label">Duration</label>
                            <input type="text" class="form-control" id="editDuration" name="duration" placeholder="e.g., 7 Days">
                        </div>
                        <div class="mb-3">
                            <label for="editGuests" class="form-label">Number of Guests</label>
                            <input type="number" class="form-control" id="editGuests" name="guests" min="1">
                        </div>
                        <div class="mb-3">
                            <label for="editTotalPrice" class="form-label">Total Price ($)</label>
                            <input type="number" class="form-control" id="editTotalPrice" name="total_price" step="0.01" min="0">
                        </div>
                        <div class="mb-3">
                            <label for="editSpecialRequests" class="form-label">Special Requests</label>
                            <textarea class="form-control" id="editSpecialRequests" name="special_requests" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Confirm Action Modal -->
    <div class="modal fade" id="confirmActionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header" id="confirmActionHeader">
                    <h5 class="modal-title" id="confirmActionTitle">Confirm Action</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="confirmActionMessage">Are you sure you want to perform this action?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn" id="confirmActionBtn">Confirm</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    // View Booking Details
    document.querySelectorAll('.view-booking-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const bookingId = this.dataset.id;
            const modal = new bootstrap.Modal(document.getElementById('viewBookingModal'));
            const content = document.getElementById('viewBookingContent');
            
            content.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>';
            modal.show();

            fetch(`{{ url('admin-tour-booking') }}/${bookingId}`, {
                headers: { 'Accept': 'application/json' }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const b = data.booking;
                    content.innerHTML = `
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card mb-3">
                                    <div class="card-header bg-light">
                                        <strong><i class="fas fa-info-circle me-2"></i>Booking Information</strong>
                                    </div>
                                    <div class="card-body">
                                        <p><strong>Reference:</strong> ${b.reference}</p>
                                        <p><strong>Status:</strong> <span class="badge bg-${b.status === 'confirmed' ? 'success' : (b.status === 'pending' ? 'warning' : 'secondary')}">${b.status}</span></p>
                                        <p><strong>Created:</strong> ${b.created_at}</p>
                                        <p><strong>Updated:</strong> ${b.updated_at}</p>
                                    </div>
                                </div>
                                <div class="card mb-3">
                                    <div class="card-header bg-light">
                                        <strong><i class="fas fa-user me-2"></i>Customer Details</strong>
                                    </div>
                                    <div class="card-body">
                                        <p><strong>Name:</strong> ${b.customer.name}</p>
                                        <p><strong>Email:</strong> ${b.customer.email}</p>
                                        <p><strong>Phone:</strong> ${b.customer.phone}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card mb-3">
                                    <div class="card-header bg-light">
                                        <strong><i class="fas fa-map-marker-alt me-2"></i>Tour Details</strong>
                                    </div>
                                    <div class="card-body">
                                        ${b.tour ? `
                                            <img src="${b.tour.image}" class="img-fluid rounded mb-2" style="max-height: 100px; object-fit: cover; width: 100%;">
                                            <p><strong>Tour:</strong> ${b.tour.name}</p>
                                            <p><strong>Location:</strong> ${b.tour.location}</p>
                                        ` : '<p class="text-muted">Tour information not available</p>'}
                                    </div>
                                </div>
                                <div class="card mb-3">
                                    <div class="card-header bg-light">
                                        <strong><i class="fas fa-calendar me-2"></i>Trip Details</strong>
                                    </div>
                                    <div class="card-body">
                                        <p><strong>Travel Date:</strong> ${b.travel_date}</p>
                                        <p><strong>Duration:</strong> ${b.duration}</p>
                                        <p><strong>Guests:</strong> ${b.guests}</p>
                                        <p><strong>Total Price:</strong> <span class="text-success fw-bold">$${b.total_price}</span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header bg-light">
                                <strong><i class="fas fa-credit-card me-2"></i>Payment & Notes</strong>
                            </div>
                            <div class="card-body">
                                <p><strong>Payment Method:</strong> ${b.payment_method}</p>
                                <p><strong>Payment Status:</strong> ${b.payment_status}</p>
                                <p><strong>Special Requests:</strong> ${b.special_requests}</p>
                            </div>
                        </div>
                    `;
                } else {
                    content.innerHTML = '<div class="alert alert-danger">Failed to load booking details</div>';
                }
            })
            .catch(err => {
                content.innerHTML = '<div class="alert alert-danger">Error loading booking details</div>';
                console.error(err);
            });
        });
    });

    // Edit Booking
    document.querySelectorAll('.edit-booking-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const bookingId = this.dataset.id;
            const modal = new bootstrap.Modal(document.getElementById('editBookingModal'));
            
            fetch(`{{ url('admin-tour-booking') }}/${bookingId}/edit`, {
                headers: { 'Accept': 'application/json' }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const b = data.booking;
                    document.getElementById('editBookingId').value = b.id;
                    document.getElementById('editTravelDate').value = b.travel_date;
                    document.getElementById('editDuration').value = b.duration;
                    document.getElementById('editGuests').value = b.guests;
                    document.getElementById('editTotalPrice').value = b.total_price;
                    document.getElementById('editSpecialRequests').value = b.special_requests;
                    modal.show();
                }
            })
            .catch(err => console.error(err));
        });
    });

    // Edit Booking Form Submit
    document.getElementById('editBookingForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const bookingId = document.getElementById('editBookingId').value;
        const formData = new FormData(this);
        
        fetch(`{{ url('admin-tour-booking') }}/${bookingId}`, {
            method: 'PUT',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(Object.fromEntries(formData))
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('editBookingModal')).hide();
                alert('Booking updated successfully!');
                location.reload();
            } else {
                alert(data.message || 'Failed to update booking');
            }
        })
        .catch(err => {
            console.error(err);
            alert('Error updating booking');
        });
    });

    // Confirm Booking
    document.querySelectorAll('.confirm-booking-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const bookingId = this.dataset.id;
            showConfirmModal('confirm', bookingId);
        });
    });

    // Cancel Booking
    document.querySelectorAll('.cancel-booking-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const bookingId = this.dataset.id;
            showConfirmModal('cancel', bookingId);
        });
    });

    function showConfirmModal(action, bookingId) {
        const modal = new bootstrap.Modal(document.getElementById('confirmActionModal'));
        const header = document.getElementById('confirmActionHeader');
        const title = document.getElementById('confirmActionTitle');
        const message = document.getElementById('confirmActionMessage');
        const btn = document.getElementById('confirmActionBtn');

        if (action === 'confirm') {
            header.className = 'modal-header bg-success text-white';
            title.textContent = 'Confirm Booking';
            message.textContent = 'Are you sure you want to confirm this booking?';
            btn.className = 'btn btn-success';
            btn.textContent = 'Confirm';
        } else {
            header.className = 'modal-header bg-danger text-white';
            title.textContent = 'Cancel Booking';
            message.textContent = 'Are you sure you want to cancel this booking? This action cannot be undone.';
            btn.className = 'btn btn-danger';
            btn.textContent = 'Cancel Booking';
        }

        btn.onclick = function() {
            fetch(`{{ url('admin-tour-booking') }}/${bookingId}/${action}`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            })
            .then(res => res.json())
            .then(data => {
                bootstrap.Modal.getInstance(document.getElementById('confirmActionModal')).hide();
                if (data.success) {
                    alert(data.message);
                    location.reload();
                } else {
                    alert(data.message || 'Action failed');
                }
            })
            .catch(err => {
                console.error(err);
                alert('Error performing action');
            });
        };

        modal.show();
    }
});
</script>
@endpush
