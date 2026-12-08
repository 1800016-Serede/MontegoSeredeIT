<?php $page="admin-bus-booking";?>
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
                                <h4 class="mb-0">Bus Bookings</h4>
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
                                                    <th>Bus Route</th>
                                                    <th>Customer</th>
                                                    <th>Departure Date</th>
                                                    <th>Departure Time</th>
                                                    <th>Amount</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($busBookings as $booking)
                                                <tr>
                                                    <td><a href="#" class="link-primary">#B-{{ $booking->id }}</a></td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <img src="{{ $booking->bookable ? URL::asset($booking->bookable->image ?? 'build/img/bus/bus-img-01.jpg') : URL::asset('build/img/bus/bus-img-01.jpg') }}" class="rounded me-2" width="50" height="35" alt="Bus">
                                                            <div>
                                                                <div class="fw-medium">{{ $booking->bookable ? ($booking->bookable->name ?? 'Bus Service') : 'Bus Service' }}</div>
                                                                <small class="text-muted">{{ $booking->bookable ? ($booking->bookable->route_from ?? 'From') : 'From' }} → {{ $booking->bookable ? ($booking->bookable->route_to ?? 'To') : 'To' }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <div class="fw-medium">{{ $booking->user->name ?? 'Guest' }}</div>
                                                            <small class="text-muted">{{ $booking->user->email ?? 'N/A' }}</small>
                                                        </div>
                                                    </td>
                                                    <td>{{ $booking->departure_date ?? $booking->created_at->format('Y-m-d') }}</td>
                                                    <td>{{ $booking->bookable ? ($booking->bookable->departure_time ?? 'N/A') : 'N/A' }}</td>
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
                                                        <i class="isax isax-bus fs-48 text-muted mb-3"></i>
                                                        <h6 class="text-muted">No Bus Bookings Found</h6>
                                                        <p class="fs-14 text-muted">Bus bookings will appear here when customers make reservations</p>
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
