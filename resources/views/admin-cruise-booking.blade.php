<?php $page="admin-cruise-booking";?>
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
                                <h4 class="mb-0">Cruise Bookings</h4>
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
                                                    <th>Cruise Package</th>
                                                    <th>Customer</th>
                                                    <th>Departure Date</th>
                                                    <th>Duration</th>
                                                    <th>Cabin Type</th>
                                                    <th>Amount</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($cruiseBookings as $booking)
                                                <tr>
                                                    <td><a href="#" class="link-primary">#C-{{ $booking->id }}</a></td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <img src="{{ $booking->bookable ? URL::asset($booking->bookable->image ?? 'build/img/cruise/cruise-01.jpg') : URL::asset('build/img/cruise/cruise-01.jpg') }}" class="rounded me-2" width="40" height="40" alt="Cruise">
                                                            <div>
                                                                <div class="fw-medium">{{ $booking->bookable ? ($booking->bookable->name ?? 'Cruise Package') : 'Cruise Package' }}</div>
                                                                <small class="text-muted">{{ $booking->bookable ? ($booking->bookable->departure_port ?? 'From') : 'From' }} → {{ $booking->bookable ? ($booking->bookable->destination_port ?? 'To') : 'To' }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <div class="fw-medium">{{ $booking->user->name ?? 'Guest' }}</div>
                                                            <small class="text-muted">{{ $booking->user->email ?? 'N/A' }}</small>
                                                        </div>
                                                    </td>
                                                    <td>{{ $booking->bookable ? ($booking->bookable->departure_date ?? $booking->created_at->format('Y-m-d')) : $booking->created_at->format('Y-m-d') }}</td>
                                                    <td>{{ $booking->bookable ? ($booking->bookable->duration_days ?? '7') : '7' }} Days</td>
                                                    <td>{{ $booking->bookable ? ($booking->bookable->cabin_type ?? 'Standard') : 'Standard' }}</td>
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
                                                    <td colspan="9" class="text-center py-4">
                                                        <i class="isax isax-ship fs-48 text-muted mb-3"></i>
                                                        <h6 class="text-muted">No Cruise Bookings Found</h6>
                                                        <p class="fs-14 text-muted">Cruise bookings will appear here when customers make reservations</p>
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

                                    @if($cruises->count() > 0)
                                    <div class="mt-4">
                                        <h6 class="mb-3">Available Cruise Packages</h6>
                                        <div class="row">
                                            @foreach($cruises->take(6) as $cruise)
                                            <div class="col-md-4 mb-3">
                                                <div class="card">
                                                    <img src="{{ URL::asset($cruise->image ?? 'build/img/cruise/cruise-01.jpg') }}" class="card-img-top" alt="{{ $cruise->name }}" style="height: 150px; object-fit: cover;">
                                                    <div class="card-body p-2">
                                                        <h6 class="card-title mb-1">{{ $cruise->name ?? 'Cruise Package' }}</h6>
                                                        <p class="card-text small text-muted mb-1">{{ $cruise->departure_port ?? 'Port' }} → {{ $cruise->destination_port ?? 'Port' }}</p>
                                                        <p class="card-text small mb-1">${{ number_format($cruise->price ?? 0, 2) }}</p>
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <small class="text-muted">{{ $cruise->bookings->count() }} bookings</small>
                                                            <a href="{{ route('add-cruise') }}" class="btn btn-sm btn-primary">Edit</a>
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

@endsection
