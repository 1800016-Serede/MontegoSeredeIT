<?php $page="admin-hotel-booking";?>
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
                                <h4 class="mb-0">Hotel Bookings</h4>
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
                                                    <th>Hotel</th>
                                                    <th>Customer</th>
                                                    <th>Check-in</th>
                                                    <th>Check-out</th>
                                                    <th>Amount</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($hotelBookings as $booking)
                                                <tr>
                                                    <td><a href="#" class="link-primary fw-medium">#H-{{ $booking->id }}</a></td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <img src="{{ $booking->bookable ? URL::asset($booking->bookable->image ?? 'build/img/hotels/hotel-01.jpg') : URL::asset('build/img/hotels/hotel-01.jpg') }}" class="rounded me-2" width="40" height="40" alt="Hotel">
                                                            <div>
                                                                <div class="fw-medium">{{ $booking->bookable ? ($booking->bookable->name ?? 'Hotel') : 'Hotel' }}</div>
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
                                                    <td>{{ $booking->check_in_date ?? $booking->created_at->format('Y-m-d') }}</td>
                                                    <td>{{ $booking->check_out_date ?? $booking->created_at->addDays(3)->format('Y-m-d') }}</td>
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
                                                                <li><a class="dropdown-item" href="#"><i class="fas fa-eye"></i> View Details</a></li>
                                                                <li><a class="dropdown-item" href="#"><i class="fas fa-edit"></i> Edit Booking</a></li>
                                                                <li><a class="dropdown-item" href="#"><i class="fas fa-print"></i> Print Invoice</a></li>
                                                                @if($booking->status === 'pending')
                                                                    <li><a class="dropdown-item text-success" href="#"><i class="fas fa-check"></i> Confirm Booking</a></li>
                                                                @endif
                                                                <li><a class="dropdown-item text-danger" href="#"><i class="fas fa-times"></i> Cancel Booking</a></li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @empty
                                                <tr>
                                                    <td colspan="8" class="text-center py-4">
                                                        <i class="isax isax-calendar-tick fs-48 text-muted mb-3"></i>
                                                        <h6 class="text-muted">No Hotel Bookings Found</h6>
                                                        <p class="fs-14 text-muted">Hotel bookings will appear here when customers make reservations</p>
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

@endsection
