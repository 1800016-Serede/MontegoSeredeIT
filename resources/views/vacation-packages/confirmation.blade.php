<?php $page="vacation-package-confirmation";?>
@extends('layout.mainlayout')
@section('content')

<!-- Breadcrumb -->
<div class="breadcrumb-bar breadcrumb-bg-05 text-center">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-12">
                <h2 class="breadcrumb-title mb-2">Booking Confirmation</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}"><i class="isax isax-home5"></i></a></li>
                        <li class="breadcrumb-item">Vacation Packages</li>
                        <li class="breadcrumb-item active" aria-current="page">Confirmation</li>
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
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Success Message -->
                <div class="card bg-success-light border-0 mb-4">
                    <div class="card-body text-center py-5">
                        <div class="mb-3">
                            <i class="ti ti-circle-check text-success" style="font-size: 64px;"></i>
                        </div>
                        <h3 class="text-success mb-2">Booking Confirmed!</h3>
                        <p class="mb-0 text-muted">Your vacation package has been successfully booked.</p>
                        <p class="mb-0"><strong>Booking Reference: #{{ $booking['booking_id'] ?? 'N/A' }}</strong></p>
                    </div>
                </div>

                <!-- Booking Details Card -->
                <div class="card booking-confirmation mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="ti ti-package me-2"></i>Vacation Package Details</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $details = $booking['details'] ?? [];
                            $flight = $details['flight'] ?? [];
                            $hotel = $details['hotel'] ?? [];
                            $travelers = $details['travelers'] ?? [];
                            $address = $details['address'] ?? [];
                        @endphp

                        <!-- Trip Summary -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-primary-light rounded-circle p-3 me-3">
                                        <i class="ti ti-plane-departure text-primary fs-4"></i>
                                    </div>
                                    <div>
                                        <span class="text-muted fs-14">Departure</span>
                                        <h6 class="mb-0">{{ $details['origin'] ?? 'N/A' }} → {{ $details['destination'] ?? 'N/A' }}</h6>
                                        <small class="text-muted">{{ isset($booking['departure_date']) ? \Carbon\Carbon::parse($booking['departure_date'])->format('D, M d, Y') : 'N/A' }}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-secondary-light rounded-circle p-3 me-3">
                                        <i class="ti ti-plane-arrival text-secondary fs-4"></i>
                                    </div>
                                    <div>
                                        <span class="text-muted fs-14">Return</span>
                                        <h6 class="mb-0">{{ $details['destination'] ?? 'N/A' }} → {{ $details['origin'] ?? 'N/A' }}</h6>
                                        <small class="text-muted">{{ isset($booking['return_date']) ? \Carbon\Carbon::parse($booking['return_date'])->format('D, M d, Y') : 'N/A' }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Flight Details -->
                        @if(!empty($flight))
                        <div class="border-bottom pb-4 mb-4">
                            <h6 class="mb-3"><i class="ti ti-plane me-2"></i>Flight Information</h6>
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <span class="text-muted fs-14">Airline</span>
                                    <p class="mb-0 fw-medium">{{ $flight['airline'] ?? $flight['airline_name'] ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-3">
                                    <span class="text-muted fs-14">Flight Number</span>
                                    <p class="mb-0 fw-medium">{{ $flight['flight_number'] ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-3">
                                    <span class="text-muted fs-14">Cabin Class</span>
                                    <p class="mb-0 fw-medium">{{ ucwords(str_replace('_', ' ', $flight['cabin_class'] ?? 'economy')) }}</p>
                                </div>
                                <div class="col-md-3">
                                    <span class="text-muted fs-14">Passengers</span>
                                    <p class="mb-0 fw-medium">{{ ($details['adults'] ?? 0) + ($details['children'] ?? 0) }} Travelers</p>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Hotel Details -->
                        @if(!empty($hotel))
                        <div class="border-bottom pb-4 mb-4">
                            <h6 class="mb-3"><i class="ti ti-building me-2"></i>Hotel Information</h6>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <span class="text-muted fs-14">Hotel Name</span>
                                    <p class="mb-0 fw-medium">{{ $hotel['name'] ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-4">
                                    <span class="text-muted fs-14">Room Type</span>
                                    <p class="mb-0 fw-medium">{{ ucwords($details['room_type'] ?? 'Standard Room') }}</p>
                                </div>
                                <div class="col-md-4">
                                    <span class="text-muted fs-14">Rooms</span>
                                    <p class="mb-0 fw-medium">{{ $details['rooms'] ?? 1 }} Room(s)</p>
                                </div>
                                @if(!empty($hotel['address']))
                                <div class="col-md-12">
                                    <span class="text-muted fs-14">Location</span>
                                    <p class="mb-0 fw-medium">{{ $hotel['address'] }}</p>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif

                        <!-- Traveler Information -->
                        @if(!empty($travelers))
                        <div class="border-bottom pb-4 mb-4">
                            <h6 class="mb-3"><i class="ti ti-users me-2"></i>Traveler Information</h6>
                            @foreach($travelers as $index => $traveler)
                            <div class="bg-light rounded p-3 mb-2">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <span class="text-muted fs-14">Traveler {{ $index + 1 }}</span>
                                        <p class="mb-0 fw-medium">{{ $traveler['first_name'] ?? '' }} {{ $traveler['last_name'] ?? '' }}</p>
                                    </div>
                                    <div class="col-md-3">
                                        <span class="text-muted fs-14">Email</span>
                                        <p class="mb-0 fw-medium">{{ $traveler['email'] ?? 'N/A' }}</p>
                                    </div>
                                    <div class="col-md-3">
                                        <span class="text-muted fs-14">Phone</span>
                                        <p class="mb-0 fw-medium">{{ $traveler['phone'] ?? 'N/A' }}</p>
                                    </div>
                                    <div class="col-md-3">
                                        <span class="text-muted fs-14">Date of Birth</span>
                                        <p class="mb-0 fw-medium">{{ isset($traveler['dob']) ? \Carbon\Carbon::parse($traveler['dob'])->format('M d, Y') : 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif

                        <!-- Billing Address -->
                        @if(!empty($address))
                        <div class="border-bottom pb-4 mb-4">
                            <h6 class="mb-3"><i class="ti ti-map-pin me-2"></i>Billing Address</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <span class="text-muted fs-14">Street Address</span>
                                    <p class="mb-0 fw-medium">{{ $address['street'] ?? 'N/A' }}</p>
                                </div>
                                <div class="col-md-6">
                                    <span class="text-muted fs-14">City, State, ZIP</span>
                                    <p class="mb-0 fw-medium">
                                        {{ $address['city'] ?? '' }}{{ !empty($address['state']) ? ', ' . $address['state'] : '' }}{{ !empty($address['zip']) ? ' ' . $address['zip'] : '' }}
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <span class="text-muted fs-14">Country</span>
                                    <p class="mb-0 fw-medium">{{ $address['country'] ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Price Summary -->
                        <div class="mb-4">
                            <h6 class="mb-3"><i class="ti ti-receipt me-2"></i>Price Summary</h6>
                            <div class="bg-light rounded p-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Vacation Package (Flight + Hotel)</span>
                                    <span class="fw-medium">${{ number_format($booking['total_price'] ?? 0, 2) }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Taxes & Fees</span>
                                    <span class="text-success">Included</span>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <span class="fs-5 fw-bold">Total Amount Paid</span>
                                    <span class="fs-5 fw-bold text-primary">${{ number_format($booking['total_price'] ?? 0, 2) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Status Badge -->
                        <div class="text-center">
                            @php
                                $status = $booking['status'] ?? 'pending';
                                $statusClass = match($status) {
                                    'confirmed' => 'success',
                                    'pending' => 'warning',
                                    'cancelled' => 'danger',
                                    default => 'secondary'
                                };
                            @endphp
                            <span class="badge bg-{{ $statusClass }} fs-14 px-4 py-2">
                                <i class="ti ti-circle-check me-1"></i>Status: {{ ucfirst($status) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Important Information -->
                <div class="card border-warning mb-4">
                    <div class="card-header bg-warning-light">
                        <h5 class="mb-0 text-warning"><i class="ti ti-alert-circle me-2"></i>Important Information</h5>
                    </div>
                    <div class="card-body">
                        <ul class="mb-0">
                            <li class="mb-2">A confirmation email has been sent to the primary traveler's email address.</li>
                            <li class="mb-2">Please arrive at the airport at least 2 hours before your domestic flight or 3 hours before international flights.</li>
                            <li class="mb-2">Check-in at the hotel is typically after 3:00 PM, and check-out is before 11:00 AM.</li>
                            <li class="mb-2">Carry a valid government-issued photo ID and your booking confirmation.</li>
                            <li>For any changes or cancellations, please contact our customer support.</li>
                        </ul>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ route('vacation-packages.search') }}" class="btn btn-outline-primary">
                        <i class="ti ti-search me-2"></i>Search More Packages
                    </a>
                    <a href="{{ url('/') }}" class="btn btn-primary">
                        <i class="ti ti-home me-2"></i>Return to Home
                    </a>
                    <button onclick="window.print()" class="btn btn-secondary">
                        <i class="ti ti-printer me-2"></i>Print Confirmation
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /Page Wrapper -->

@endsection

@push('styles')
<style>
    .bg-success-light {
        background-color: rgba(40, 167, 69, 0.1);
    }
    .bg-primary-light {
        background-color: rgba(0, 123, 255, 0.1);
    }
    .bg-secondary-light {
        background-color: rgba(108, 117, 125, 0.1);
    }
    .bg-warning-light {
        background-color: rgba(255, 193, 7, 0.1);
    }
    
    @media print {
        .breadcrumb-bar,
        .btn,
        .navbar,
        footer {
            display: none !important;
        }
        .card {
            border: 1px solid #dee2e6 !important;
            box-shadow: none !important;
        }
    }
</style>
@endpush
