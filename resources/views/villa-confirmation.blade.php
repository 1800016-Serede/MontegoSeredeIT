<?php $page="stays";?>
@extends('layout.mainlayout')
@section('content')

    <!-- Breadcrumb -->
    <div class="breadcrumb-bar breadcrumb-bg-01 text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-12">
                    <h2 class="breadcrumb-title mb-2">Booking Confirmed!</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="{{ url('index') }}"><i class="isax isax-home5"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{ route('stays.index') }}">Stays</a></li>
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
            
            <!-- Success Message -->
            <div class="row justify-content-center mb-4">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0 text-center py-5">
                        <div class="card-body">
                            <div class="mb-4">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success-subtle" style="width: 100px; height: 100px;">
                                    <i class="isax isax-tick-circle text-success" style="font-size: 50px;"></i>
                                </div>
                            </div>
                            <h3 class="mb-2">Your booking is confirmed!</h3>
                            <p class="text-muted mb-4">A confirmation email has been sent to <strong>{{ $details['contact_email'] ?? 'your email' }}</strong></p>
                            
                            <div class="bg-light rounded-3 p-4 d-inline-block">
                                <span class="d-block text-muted fs-12 mb-1">Booking Reference</span>
                                <h4 class="mb-0 text-primary">{{ $bookingRef }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <!-- Booking Details -->
                <div class="col-xl-8">
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0"><i class="isax isax-building me-2 text-primary"></i>Property Details</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    @php
                                        $images = $villa->images;
                                        if (is_string($images)) {
                                            $images = json_decode($images, true);
                                        }
                                        $firstImage = is_array($images) && !empty($images) ? $images[0] : null;
                                    @endphp
                                    @if($firstImage)
                                        <img src="{{ $firstImage }}" alt="{{ $villa->name }}" 
                                             class="img-fluid rounded-3 w-100" style="height: 180px; object-fit: cover;">
                                    @else
                                        <div class="bg-light rounded-3 d-flex align-items-center justify-content-center w-100" 
                                             style="height: 180px;">
                                            <i class="isax isax-image text-muted fs-40"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-8">
                                    <h5 class="mb-2">{{ $villa->name }}</h5>
                                    <p class="text-muted mb-2">
                                        <i class="isax isax-location me-1"></i>
                                        {{ $villa->address ?? $villa->city . ', ' . $villa->country }}
                                    </p>
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="isax isax-star-15 text-warning me-1"></i>
                                        <span>{{ number_format($villa->rating ?? 0, 1) }}</span>
                                        <span class="text-muted ms-1">({{ number_format($villa->review_count) }} reviews)</span>
                                    </div>
                                    <a href="{{ route('stays.show', $villa) }}" class="btn btn-outline-primary btn-sm">
                                        <i class="isax isax-eye me-1"></i>View Property
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0"><i class="isax isax-calendar me-2 text-primary"></i>Reservation Details</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-4">
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="bg-primary-subtle rounded-3 p-3">
                                                <i class="isax isax-login text-primary fs-20"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <span class="text-muted d-block fs-12">Check-in</span>
                                            <strong>{{ \Carbon\Carbon::parse($booking->check_in)->format('D, M d, Y') }}</strong>
                                            <span class="d-block fs-12 text-muted">After 3:00 PM</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="bg-danger-subtle rounded-3 p-3">
                                                <i class="isax isax-logout text-danger fs-20"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <span class="text-muted d-block fs-12">Check-out</span>
                                            <strong>{{ \Carbon\Carbon::parse($booking->check_out)->format('D, M d, Y') }}</strong>
                                            <span class="d-block fs-12 text-muted">Before 11:00 AM</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="bg-success-subtle rounded-3 p-3">
                                                <i class="isax isax-profile-2user text-success fs-20"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <span class="text-muted d-block fs-12">Guests</span>
                                            <strong>{{ $details['guests'] ?? 1 }} {{ ($details['guests'] ?? 1) === 1 ? 'Guest' : 'Guests' }}</strong>
                                            <span class="d-block fs-12 text-muted">{{ $priceBreakdown['nights'] ?? 1 }} nights</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0"><i class="isax isax-user me-2 text-primary"></i>Guest Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <span class="text-muted d-block fs-12">Guest Name</span>
                                    <strong>{{ $details['contact_name'] ?? 'N/A' }}</strong>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <span class="text-muted d-block fs-12">Email</span>
                                    <strong>{{ $details['contact_email'] ?? 'N/A' }}</strong>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <span class="text-muted d-block fs-12">Phone</span>
                                    <strong>{{ $details['contact_phone'] ?? 'N/A' }}</strong>
                                </div>
                                @if(!empty($details['billing_address']))
                                <div class="col-md-6 mb-3">
                                    <span class="text-muted d-block fs-12">Billing Address</span>
                                    <strong>{{ $details['billing_address'] }}</strong>
                                </div>
                                @endif
                            </div>
                            @if(!empty($details['special_requests']))
                            <div class="mt-2">
                                <span class="text-muted d-block fs-12">Special Requests</span>
                                <p class="mb-0">{{ $details['special_requests'] }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                    
                    <!-- What's Next -->
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0"><i class="isax isax-info-circle me-2 text-primary"></i>What's Next?</h5>
                        </div>
                        <div class="card-body">
                            <div class="timeline">
                                <div class="d-flex mb-4">
                                    <div class="flex-shrink-0 me-3">
                                        <span class="badge bg-success rounded-circle p-2">
                                            <i class="isax isax-tick text-white"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">Confirmation email sent</h6>
                                        <p class="text-muted mb-0 fs-14">Check your inbox for booking details and receipt</p>
                                    </div>
                                </div>
                                <div class="d-flex mb-4">
                                    <div class="flex-shrink-0 me-3">
                                        <span class="badge bg-primary rounded-circle p-2">
                                            <i class="isax isax-message text-white"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">Host contact info</h6>
                                        <p class="text-muted mb-0 fs-14">You'll receive host contact details 24 hours before check-in</p>
                                    </div>
                                </div>
                                <div class="d-flex mb-4">
                                    <div class="flex-shrink-0 me-3">
                                        <span class="badge bg-info rounded-circle p-2">
                                            <i class="isax isax-key text-white"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">Check-in instructions</h6>
                                        <p class="text-muted mb-0 fs-14">Access codes and directions will be sent before arrival</p>
                                    </div>
                                </div>
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-3">
                                        <span class="badge bg-warning rounded-circle p-2">
                                            <i class="isax isax-star text-white"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">Leave a review</h6>
                                        <p class="text-muted mb-0 fs-14">After your stay, share your experience with other travelers</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Payment Summary Sidebar -->
                <div class="col-xl-4">
                    <div class="card shadow-sm border-0 sticky-sidebar mb-4">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0"><i class="isax isax-receipt-2 me-2 text-primary"></i>Payment Summary</h5>
                        </div>
                        <div class="card-body">
                            @if(!empty($priceBreakdown))
                            <div class="d-flex justify-content-between mb-2 fs-14">
                                <span>{{ $currencySymbol }}{{ number_format($priceBreakdown['per_night'] ?? 0) }} × {{ $priceBreakdown['nights'] ?? 1 }} nights</span>
                                <span>{{ $currencySymbol }}{{ number_format($priceBreakdown['subtotal'] ?? 0) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 fs-14 text-muted">
                                <span>Cleaning fee</span>
                                <span>{{ $currencySymbol }}{{ number_format($priceBreakdown['cleaning_fee'] ?? 0) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 fs-14 text-muted">
                                <span>Service fee</span>
                                <span>{{ $currencySymbol }}{{ number_format($priceBreakdown['service_fee'] ?? 0) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 fs-14 text-muted">
                                <span>Taxes</span>
                                <span>{{ $currencySymbol }}{{ number_format($priceBreakdown['taxes'] ?? 0) }}</span>
                            </div>
                            
                            <hr>
                            
                            <div class="d-flex justify-content-between mb-3">
                                <strong>Total Paid</strong>
                                <strong class="text-success fs-18">{{ $currencySymbol }}{{ number_format($priceBreakdown['total'] ?? $booking->total_price) }}</strong>
                            </div>
                            @else
                            <div class="d-flex justify-content-between mb-3">
                                <strong>Total Paid</strong>
                                <strong class="text-success fs-18">{{ $currencySymbol }}{{ number_format($booking->total_price) }}</strong>
                            </div>
                            @endif
                            
                            <div class="d-flex align-items-center justify-content-center text-success">
                                <i class="isax isax-tick-circle me-2"></i>
                                <span>Payment Confirmed</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h6 class="mb-3">Quick Actions</h6>
                            <div class="d-grid gap-2">
                                <a href="#" class="btn btn-outline-primary" onclick="window.print(); return false;">
                                    <i class="isax isax-printer me-2"></i>Print Confirmation
                                </a>
                                <a href="{{ route('stays.index') }}" class="btn btn-outline-secondary">
                                    <i class="isax isax-search-normal me-2"></i>Browse More Stays
                                </a>
                                <a href="mailto:support@milestour.com?subject=Question about booking {{ $bookingRef }}" class="btn btn-outline-secondary">
                                    <i class="isax isax-message-question me-2"></i>Need Help?
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->

@endsection

@section('scripts')
<style>
.sticky-sidebar {
    position: sticky;
    top: 100px;
}
@media print {
    .breadcrumb-bar, .btn, footer, header, nav {
        display: none !important;
    }
    .card {
        border: 1px solid #ddd !important;
        box-shadow: none !important;
    }
}
</style>
@endsection
