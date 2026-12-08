<?php $page="admin-dashboard";?>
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
                        <div class="col-xl-3 col-sm-6 d-flex">
                            <div class="card shadow-none flex-fill">
                                <div class="card-body text-center">
                                    <span class="avatar avatar rounded-circle bg-success mb-2">
                                        <i class="isax isax-calendar-15 fs-24"></i>
                                    </span>
                                    <p class="mb-1">Total Bookings</p>
                                    <h5 class="mb-2">{{ number_format($totalBookings) }}</h5>
                                    <p class="d-flex align-items-center justify-content-center fs-14">
                                        <i class="isax isax-arrow-{{ $bookingGrowth >= 0 ? 'up' : 'down' }}-15 me-1 text-{{ $bookingGrowth >= 0 ? 'success' : 'danger' }}"></i>
                                        {{ abs($bookingGrowth) }}% From Last Month
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-sm-6 d-flex">
                            <div class="card shadow-none flex-fill">
                                <div class="card-body text-center">
                                    <span class="avatar avatar rounded-circle bg-orange mb-2">
                                        <i class="isax isax-money-time5 fs-24"></i>
                                    </span>
                                    <p class="mb-1">Total Users</p>
                                    <h5 class="mb-2">{{ number_format($totalUsers) }}</h5>
                                    <a href="{{ route('admin.users.index') }}" class="fs-14 link-primary text-decoration-underline">View All</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-sm-6 d-flex">
                            <div class="card shadow-none flex-fill">
                                <div class="card-body text-center">
                                    <span class="avatar avatar rounded-circle bg-info mb-2">
                                        <i class="isax isax-money-send5 fs-24"></i>
                                    </span>
                                    <p class="mb-1">Total Earnings</p>
                                    <h5 class="mb-2">KSh {{ number_format($totalEarnings, 2) }}</h5>
                                    <p class="d-flex align-items-center justify-content-center fs-14">
                                        <i class="isax isax-arrow-{{ $earningsGrowth >= 0 ? 'up' : 'down' }}-5 me-1 text-{{ $earningsGrowth >= 0 ? 'success' : 'danger' }}"></i>
                                        {{ abs($earningsGrowth) }}% From Last Month
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-sm-6 d-flex">
                            <div class="card shadow-none flex-fill">
                                <div class="card-body text-center">
                                    <span class="avatar avatar rounded-circle bg-indigo mb-2">
                                        <i class="isax isax-magic-star5 fs-24"></i>
                                    </span>
                                    <p class="mb-1">Total Agents</p>
                                    <h5 class="mb-2">{{ number_format($totalAgents) }}</h5>
                                    <a href="{{ route('admin.agents.index') }}" class="fs-14 link-primary text-decoration-underline">View All</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">

                        <!-- Bookings Statistics -->
                        <div class="col-xl-4 d-flex">
                            <div class="card shadow-none flex-fill">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <h6>Bookings Statistics</h6>
                                        <div class="dropdown ">
                                            <a href="#" class="dropdown-toggle btn bg-light-200 btn-sm text-gray-6 rounded-pill fw-normal fs-14 d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                                <i class="isax isax-calendar-2 me-2 fs-14 text-gray-6"></i>{{ $filterYears[0] }}
                                            </a>
                                            <ul class="dropdown-menu  dropdown-menu-end p-3">
                                                @foreach($filterYears as $year)
                                                <li>
                                                    <a href="#" class="dropdown-item rounded-1">
                                                        <i class="ti ti-point-filled me-1"></i>{{ $year }}
                                                    </a>
                                                </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="text-center mb-3">
                                        <div id="admin-booking-chart"></div>
                                    </div>
                                    @foreach($bookingsByType as $bookingType)
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <h6 class="border-icon {{ $bookingType['type'] === 'App\\Models\\Hotel' ? 'teal' : ($bookingType['type'] === 'App\\Models\\Flight' ? 'secondary' : ($bookingType['type'] === 'App\\Models\\Car' ? 'purple' : ($bookingType['type'] === 'App\\Models\\Villa' ? 'dark' : 'primary'))) }}">
                                            {{ ucfirst(class_basename($bookingType['type'])) }}
                                        </h6>
                                        <p class="fs-14"><span class="text-gray-9 fw-medium">{{ $bookingType['count'] }}</span> Bookings</p>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                         <!-- /Bookings Statistics -->

                        <!-- Earnings -->
                        <div class="col-xl-8 d-flex">
                            <div class="card shadow-none flex-fill">
                                <div class="card-body pb-0">
                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <h6>Earnings</h6>
                                        <div class="dropdown ">
                                            <a href="#" class="dropdown-toggle btn bg-light-200 btn-sm text-gray-6 rounded-pill fw-normal fs-14 d-inline-flex align-items-center" data-bs-toggle="dropdown">
                                                <i class="isax isax-calendar-2 me-2 fs-14 text-gray-6"></i>{{ $filterYears[0] }}
                                            </a>
                                            <ul class="dropdown-menu  dropdown-menu-end p-3">
                                                @foreach($filterYears as $year)
                                                <li>
                                                    <a href="#" class="dropdown-item rounded-1">
                                                        <i class="ti ti-point-filled me-1"></i>{{ $year }}
                                                    </a>
                                                </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                                            <div class="mb-2">
                                                <p class="mb-0">Total Earnings this Year</p>
                                                <h3>KSh {{ number_format(isset($yearlyEarnings) ? ($yearlyEarnings->firstWhere('year', (int) date('Y'))['total'] ?? 0) : 0, 2) }}</h3>
                                            </div>
                                            <div class="d-flex align-items-center mb-2">
                                                <p class="fs-14">
                                                    <span class="badge badge-soft-{{ $earningsGrowth >= 0 ? 'success' : 'danger' }} badge-md border border-{{ $earningsGrowth >= 0 ? 'success' : 'danger' }} rounded-pill me-2">
                                                        <i class="isax isax-arrow-{{ $earningsGrowth >= 0 ? 'up' : 'down' }}-3"></i>
                                                        {{ abs($earningsGrowth) }}%
                                                    </span>
                                                    vs last month
                                                </p>
                                            </div>
                                        </div>
                                        <div id="admin-earning-chart"></div>
                                        <!-- Per-service earnings breakdown -->
                                        <div class="row g-2 mt-2 pb-2">
                                            @php
                                                $earningsBreakdown = [
                                                    ['label' => 'Hotels',  'value' => $hotelEarnings  ?? 0, 'color' => 'teal'],
                                                    ['label' => 'Flights', 'value' => $flightEarnings ?? 0, 'color' => 'secondary'],
                                                    ['label' => 'Tours',   'value' => $tourEarnings   ?? 0, 'color' => 'danger'],
                                                    ['label' => 'Cars',    'value' => $carEarnings    ?? 0, 'color' => 'purple'],
                                                    ['label' => 'Cruises', 'value' => $cruiseEarnings ?? 0, 'color' => 'info'],
                                                    ['label' => 'Events',  'value' => $eventEarnings  ?? 0, 'color' => 'warning'],
                                                ];
                                                $grandTotal = array_sum(array_column($earningsBreakdown, 'value'));
                                            @endphp
                                            @foreach($earningsBreakdown as $eb)
                                            <div class="col-6 col-sm-4">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <h6 class="border-icon {{ $eb['color'] }} fs-14 mb-0">{{ $eb['label'] }}</h6>
                                                    <span class="fs-13 fw-medium text-gray-9">KSh {{ number_format($eb['value'], 0) }}</span>
                                                </div>
                                                <div class="progress mt-1" style="height:4px;">
                                                    <div class="progress-bar bg-{{ $eb['color'] === 'teal' ? 'success' : ($eb['color'] === 'purple' ? 'purple' : $eb['color']) }}"
                                                         style="width:{{ $grandTotal > 0 ? round(($eb['value'] / $grandTotal) * 100) : 0 }}%"></div>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /Earnings -->                        

                    </div>

                    <div class="row">

                        <!-- Recently Added -->
                        <div class="col-xl-6 col-xxl-5 d-flex">
                            <div class="card shadow-none flex-fill">
                                <div class="card-body">
                                    <h6 class="mb-4">Recently Added</h6>
                                    @forelse($recentlyAdded as $item)
                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <div class="d-flex align-items-center">
                                            <a href="#" class="avatar avatar-lg flex-shrink-0 me-2">
                                                <img src="{{ URL::asset($item['image']) }}" class="img-fluid rounded-circle" alt="Img">
                                            </a>
                                            <div>
                                                <h6 class="fs-16"><a href="#">{{ $item['name'] }}</a>
                                                    <span class="badge badge-soft-{{ $item['type'] === 'Hotels' ? 'info' : ($item['type'] === 'Tour' ? 'pink' : ($item['type'] === 'Cars' ? 'purple' : 'cyan')) }} badge-xs rounded-pill">
                                                        <i class="isax isax-signpost me-1"></i>{{ $item['type'] }}
                                                    </span>
                                                </h6>
                                                <p class="fs-14">Last Booked: {{ $item['last_booked'] }}</p>
                                            </div>
                                        </div>
                                        <a href="{{ url('admin-' . strtolower($item['type']) . '-booking') }}" class="btn rebook-btn btn-sm">{{ $item['booking_count'] }} Bookings</a>
                                    </div>
                                    @empty
                                    <div class="text-center py-4">
                                        <i class="isax isax-add-circle fs-48 text-muted mb-3"></i>
                                        <h6 class="text-muted">No Recent Additions</h6>
                                        <p class="fs-14 text-muted">New services will appear here</p>
                                    </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        <!-- /Recently Added -->

                        <!-- Recent Invoices -->
                        <div class="col-xxl-7 col-xl-6 d-flex">
                            <div class="card shadow-none flex-fill">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-4 gap-2">
                                        <h6>Latest Invoices</h6>
                                    </div>
                                    @forelse($latestInvoices as $invoice)
                                    <div class="card shadow-none mb-4">
                                        <div class="card-body p-2">
                                            <div class="d-flex justify-content-between align-items-center flex-fill">
                                                <div>
                                                    <div class="d-flex align-items-center flex-wrap mb-1">
                                                        <a href="{{ url('invoices') }}" class="fs-14 link-primary border-end pe-2 me-2 mb-0">{{ $invoice['invoice_number'] ?? $invoice['invoice_number'] }}</a>
                                                        <p class="fs-14">Date: {{ $invoice['date'] }}</p>
                                                    </div>
                                                    <h6 class="fs-16 fw-medium">
                                                        <a href="#">{{ $invoice['service'] ?? ($invoice['booking'] ? class_basename($invoice['booking']->bookable_type) : 'Service') }}</a>
                                                    </h6>
                                                </div>
                                                <div class="text-end">
                                                    <p class="fs-14 mb-1">Amount</p>
                                                    <h6 class="fw-medium">KSh {{ number_format($invoice['amount'], 2) }}</h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @empty
                                    <div class="text-center py-4">
                                        <i class="isax isax-document-text fs-48 text-muted mb-3"></i>
                                        <h6 class="text-muted">No Recent Invoices</h6>
                                        <p class="fs-14 text-muted">Invoice history will appear here</p>
                                    </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        <!-- /Recent Invoices -->

                    </div>

                    <!-- Expert Applications -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card shadow-none">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <h6>Pending Expert Applications</h6>
                                        <a href="{{ route('admin.expert-applications.index') }}" class="btn btn-primary btn-sm">View All</a>
                                    </div>
                                    @forelse($pendingExpertApplications as $application)
                                    <div class="card shadow-sm mb-3">
                                        <div class="card-body p-3">
                                            <div class="row align-items-center">
                                                <div class="col-md-4">
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-3">
                                                            <i class="isax isax-user fs-18 text-white"></i>
                                                        </div>
                                                        <div>
                                                            <h6 class="fs-16 mb-1">{{ $application->first_name }} {{ $application->last_name }}</h6>
                                                            <p class="fs-14 text-gray-6 mb-0">{{ $application->email }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <p class="fs-14 mb-1"><i class="isax isax-call me-2"></i>{{ $application->mobile_number }}</p>
                                                    @if($application->comments)
                                                    <p class="fs-14 text-gray-6 mb-0" title="{{ $application->comments }}">
                                                        <i class="isax isax-message-text me-2"></i>{{ Str::limit($application->comments, 25) }}
                                                    </p>
                                                    @endif
                                                </div>
                                                <div class="col-md-2">
                                                    <span class="badge bg-warning">{{ ucfirst($application->status) }}</span>
                                                    <p class="fs-12 text-gray-6 mt-1">{{ $application->created_at->diffForHumans() }}</p>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="d-flex gap-2">
                                                        <form method="POST" action="{{ route('admin.expert-applications.update', $application) }}" class="d-inline">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="status" value="approved">
                                                            <button type="submit" class="btn btn-success btn-sm">
                                                                <i class="isax isax-tick-circle me-1"></i>Approve
                                                            </button>
                                                        </form>
                                                        <form method="POST" action="{{ route('admin.expert-applications.update', $application) }}" class="d-inline">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="status" value="rejected">
                                                            <button type="submit" class="btn btn-danger btn-sm">
                                                                <i class="isax isax-close-circle me-1"></i>Reject
                                                            </button>
                                                        </form>
                                                        <a href="{{ route('admin.expert-applications.show', $application) }}" class="btn btn-outline-primary btn-sm">
                                                            <i class="isax isax-eye"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @empty
                                    <div class="text-center py-4">
                                        <i class="isax isax-user-tick fs-48 text-muted mb-3"></i>
                                        <h6 class="text-muted">No Pending Applications</h6>
                                        <p class="fs-14 text-muted">New expert applications will appear here</p>
                                    </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Expert Applications -->

                    <!-- Add Lists -->
                    <div class="row row-cols-1 row-cols-md-3 row-cols-xl-6 justify-content-center">
                        <div class="col">
                            <div class="card bg-success-100 border-0 shadow-none">
                               <div class="card-body">
                                   <h6 class="mb-1">{{ number_format($totalHotels) }} Hotels</h6>
                                   <a href="{{ route('add-hotel') }}" class="fs-14 fw-medium link-default text-decoration-underline">Add New Hotels</a>
                               </div>
                            </div>
                        </div>

                        <div class="col">
                            <div class="card bg-pink-100 border-0 shadow-none">
                               <div class="card-body">
                                   <h6 class="mb-1">{{ number_format($totalFlights) }} Flights</h6>
                                   <a href="{{ route('add-flight') }}" class="fs-14 fw-medium link-primary text-decoration-underline">Add New Flight</a>
                               </div>
                            </div>
                        </div>

                        <div class="col">
                            <div class="card bg-danger-100 border-0 shadow-none">
                               <div class="card-body">
                                   <h6 class="mb-1">{{ number_format($totalTours) }} Tours</h6>
                                   <a href="{{ route('add-tour') }}" class="fs-14 fw-medium link-default text-decoration-underline">Add New Tour</a>
                               </div>
                            </div>
                        </div>

                        <div class="col">
                            <div class="card bg-purple-100 border-0 shadow-none">
                               <div class="card-body">
                                   <h6 class="mb-1">{{ number_format($totalCars) }} Cars</h6>
                                   <a href="{{ route('add-car') }}" class="fs-14 fw-medium link-default text-decoration-underline">Add New Car</a>
                               </div>
                            </div>
                        </div>

                        <div class="col">
                            <div class="card bg-cyan-100 border-0 shadow-none">
                               <div class="card-body">
                                   <h6 class="mb-1">{{ number_format($totalCruises) }} Cruises</h6>
                                   <a href="{{ route('add-cruise') }}" class="fs-14 fw-medium link-default text-decoration-underline">Add New Cruise</a>
                               </div>
                            </div>
                        </div>

                        <div class="col">
                            <div class="card bg-warning-100 border-0 shadow-none">
                               <div class="card-body">
                                   <h6 class="mb-1">{{ number_format($totalEvents ?? 0) }} Events</h6>
                                   <a href="{{ route('admin.events.create') }}" class="fs-14 fw-medium link-default text-decoration-underline">Add New Event</a>
                               </div>
                            </div>
                        </div>

                    </div>
                    <!-- /Add Lists -->

                    <!-- Recent Bookings List -->
                    <div class="card hotel-list mb-0">
                        <div class="card-body p-0">
                            <div class="list-header d-flex align-items-center justify-content-between flex-wrap">
                                <h6 class="">Recent Bookings</h6>
                                <div class="d-flex align-items-center flex-wrap">
                                    <div class="dropdown me-3">
                                        <a href="#" class="dropdown-toggle text-gray-6 btn  rounded border d-inline-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
                                           All Types
                                        </a>
                                        <ul class="dropdown-menu dropdown-menu-end p-3">
                                            <li>
                                                <a href="#" class="dropdown-item rounded-1">Hotels</a>
                                            </li>
                                            <li>
                                                <a href="#" class="dropdown-item rounded-1">Cars</a>
                                            </li>
                                            <li>
                                                <a href="#" class="dropdown-item rounded-1">Tours</a>
                                            </li>
                                            <li>
                                                <a href="#" class="dropdown-item rounded-1">Flights</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="input-icon-start position-relative">
                                        <span class="icon-addon">
                                            <i class="isax isax-search-normal-1 fs-14"></i>
                                        </span>
                                        <input type="text" class="form-control" placeholder="Search">
                                    </div>
                                </div>
                            </div>

                            <!-- Recent Bookings List -->
                            <div class="custom-datatable-filter table-responsive">
                                <table class="table datatable">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>Service</th>
                                            <th>Customer</th>
                                            <th>Type</th>
                                            <th>Amount</th>
                                            <th>Booked on</th>
                                            <th>Status</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentBookings as $booking)
                                        <tr>
                                            <td><a href="#" class="link-primary fw-medium">{{ $booking['ref'] }}</a></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <a href="#" class="avatar avatar-lg flex-shrink-0">
                                                        @if($booking['image'])
                                                            <img src="{{ URL::asset($booking['image']) }}" class="img-fluid rounded-circle" alt="img">
                                                        @else
                                                            <span class="avatar avatar-lg rounded-circle bg-{{ $booking['type'] === 'Event' ? 'warning' : ($booking['type'] === 'Hotel' ? 'info' : ($booking['type'] === 'Car' ? 'purple' : 'success')) }} d-flex align-items-center justify-content-center">
                                                                <i class="isax isax-{{ $booking['type'] === 'Event' ? 'ticket' : ($booking['type'] === 'Hotel' ? 'building' : ($booking['type'] === 'Car' ? 'car' : 'map')) }} text-white fs-18"></i>
                                                            </span>
                                                        @endif
                                                    </a>
                                                    <div class="ms-2">
                                                        <p class="text-dark mb-0 fw-medium fs-14">{{ $booking['service'] }}</p>
                                                        <span class="fs-14 fw-normal text-gray-6">{{ $booking['location'] }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <h6 class="fs-14 mb-1">{{ $booking['customer'] }}</h6>
                                                <span class="fs-14 fw-normal text-gray-6">{{ $booking['email'] }}</span>
                                            </td>
                                            <td>
                                                @php
                                                    $typeBadge = match($booking['type']) {
                                                        'Hotel'   => 'info',
                                                        'Car'     => 'purple',
                                                        'Tour','Villa' => 'success',
                                                        'Event'   => 'warning',
                                                        'Flight'  => 'secondary',
                                                        'Cruise'  => 'cyan',
                                                        default   => 'primary',
                                                    };
                                                @endphp
                                                <span class="badge badge-{{ $typeBadge }} rounded-pill">{{ $booking['type'] }}</span>
                                            </td>
                                            <td>KSh {{ number_format($booking['amount'], 2) }}</td>
                                            <td>{{ $booking['booked_at']->format('d M Y') }}</td>
                                            <td>
                                                @php
                                                    $statusBadge = match($booking['status']) {
                                                        'confirmed','completed' => 'success',
                                                        'pending'               => 'warning',
                                                        'cancelled','refunded'  => 'danger',
                                                        default                 => 'secondary',
                                                    };
                                                @endphp
                                                <span class="badge badge-{{ $statusBadge }} rounded-pill d-inline-flex align-items-center fs-10">
                                                    <i class="fa-solid fa-circle fs-5 me-1"></i>{{ ucfirst($booking['status']) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <a href="{{ $booking['is_event'] ? route('admin.events.bookings') : '#' }}" class="text-gray-6"><i class="isax isax-eye"></i></a>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-4">
                                                <i class="isax isax-calendar-tick fs-48 text-muted mb-3"></i>
                                                <h6 class="text-muted">No Recent Bookings</h6>
                                                <p class="fs-14 text-muted">Recent bookings will appear here</p>
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <!-- /Recent Bookings List -->

                        </div>
                    </div>
                    <!-- /Recent Bookings List -->

                </div>
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->

    <!-- ========================
        End Page Content
    ========================= -->

@endsection

@push('scripts')
<script>
(function () {
    function renderAdminCharts() {
        if (typeof ApexCharts === 'undefined') return;

        // ── Booking Statistics Donut Chart ────────────────────────────────
        var bookingEl = document.querySelector('#admin-booking-chart');
        if (bookingEl) {
            var bookingData = @json($bookingsByType->values());
            var bLabels = bookingData.map(function(d){ return d.type; });
            var bSeries = bookingData.map(function(d){ return parseInt(d.count); });

            new ApexCharts(bookingEl, {
                chart: { height: 180, type: 'donut', toolbar: { show: false } },
                legend: { show: false },
                colors: ['#212E47', '#3538CD', '#0E9384', '#CF3425', '#98AA30', '#F59E0B'],
                series: bSeries.length ? bSeries : [1],
                labels: bLabels.length ? bLabels : ['No Bookings'],
                plotOptions: { pie: { donut: { size: '65%' } } },
                stroke: { width: 3, colors: ['#fff'] },
                dataLabels: { enabled: false },
            }).render();
        }

        // ── Earnings Area Chart ───────────────────────────────────────────
        var earningEl = document.querySelector('#admin-earning-chart');
        if (earningEl) {
            var monthlyData = @json(array_values($monthlyEarnings));

            new ApexCharts(earningEl, {
                chart: { height: 200, type: 'area', toolbar: { show: false }, zoom: { enabled: false } },
                colors: ['#1B84FF'],
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: 2 },
                fill: { type: 'gradient', gradient: { opacityFrom: 0.4, opacityTo: 0.05 } },
                series: [{ name: 'Earnings (KSh)', data: monthlyData }],
                xaxis: {
                    categories: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
                    labels: { style: { fontSize: '11px' } }
                },
                yaxis: {
                    labels: {
                        formatter: function(val) {
                            return 'KSh ' + (val >= 1000 ? (val / 1000).toFixed(1) + 'k' : Math.round(val));
                        }
                    }
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return 'KSh ' + parseFloat(val).toLocaleString('en-KE', { minimumFractionDigits: 2 });
                        }
                    }
                },
                grid: { strokeDashArray: 4 }
            }).render();
        }
    }

    // Run after DOM + scripts are ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', renderAdminCharts);
    } else {
        // DOM already ready — wait a tick for ApexCharts to initialise
        setTimeout(renderAdminCharts, 50);
    }
})();
</script>
@endpush
