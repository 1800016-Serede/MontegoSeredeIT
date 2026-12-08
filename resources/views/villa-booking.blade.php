<?php $page="stays";?>
@extends('layout.mainlayout')
@section('content')

    <!-- Breadcrumb -->
    <div class="breadcrumb-bar breadcrumb-bg-01 text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-12">
                    <h2 class="breadcrumb-title mb-2">Book Your Stay</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="{{ url('index') }}"><i class="isax isax-home5"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{ route('stays.index') }}">Stays</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('stays.show', $villa) }}">{{ Str::limit($villa->name, 20) }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Book</li>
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

            @if(!$isAvailable)
            <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
                <i class="isax isax-warning-2 me-2"></i>
                <strong>Not Available!</strong> This property is not available for your selected dates. Please choose different dates.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <div class="row">

                <!-- Booking Form -->
                <div class="col-xl-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-bottom">
                            <h5 class="mb-0"><i class="isax isax-calendar-tick me-2 text-primary"></i>Confirm Your Booking</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('stays.book', $villa) }}" method="POST" id="booking-form">
                                @csrf
                                
                                <!-- Hidden fields for dates and guests -->
                                <input type="hidden" name="check_in" value="{{ $checkIn->format('Y-m-d') }}">
                                <input type="hidden" name="check_out" value="{{ $checkOut->format('Y-m-d') }}">
                                <input type="hidden" name="guests" value="{{ $guests }}">
                                
                                @if($errors->any())
                                <div class="alert alert-danger mb-4">
                                    <ul class="mb-0 ps-3">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                @endif
                                
                                <!-- Trip Summary -->
                                <div class="bg-light rounded-3 p-3 mb-4">
                                    <h6 class="mb-3"><i class="isax isax-calendar me-2"></i>Your Trip</h6>
                                    <div class="row">
                                        <div class="col-md-4 mb-2">
                                            <span class="text-muted d-block fs-12">Check-in</span>
                                            <strong>{{ $checkIn->format('D, M d, Y') }}</strong>
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <span class="text-muted d-block fs-12">Check-out</span>
                                            <strong>{{ $checkOut->format('D, M d, Y') }}</strong>
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <span class="text-muted d-block fs-12">Guests</span>
                                            <strong>{{ $guests }} {{ $guests === 1 ? 'Guest' : 'Guests' }}</strong>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <a href="{{ route('stays.show', $villa) }}" class="fs-14 text-primary">
                                            <i class="isax isax-edit-2 me-1"></i>Change dates
                                        </a>
                                    </div>
                                </div>
                                
                                <!-- Guest Information -->
                                <h6 class="mb-3"><i class="isax isax-user me-2"></i>Guest Information</h6>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label">First Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('first_name') is-invalid @enderror" 
                                               name="first_name" value="{{ old('first_name', auth()->user()?->name) }}" required>
                                        @error('first_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('last_name') is-invalid @enderror" 
                                               name="last_name" value="{{ old('last_name') }}" required>
                                        @error('last_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                               name="email" value="{{ old('email', auth()->user()?->email) }}" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Phone <span class="text-danger">*</span></label>
                                        <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                               name="phone" value="{{ old('phone', auth()->user()?->phone) }}" required>
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <!-- Billing Address -->
                                <h6 class="mb-3"><i class="isax isax-location me-2"></i>Billing Address</h6>
                                <div class="row g-3 mb-4">
                                    <div class="col-12">
                                        <label class="form-label">Address</label>
                                        <textarea class="form-control @error('billing_address') is-invalid @enderror" 
                                                  name="billing_address" rows="2" placeholder="Street address, City, Country">{{ old('billing_address', $billingAddress) }}</textarea>
                                        @error('billing_address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                
                                <!-- Special Requests -->
                                <h6 class="mb-3"><i class="isax isax-message-text me-2"></i>Special Requests <span class="text-muted fs-12">(optional)</span></h6>
                                <div class="mb-4">
                                    <textarea class="form-control" name="special_requests" rows="3" 
                                              placeholder="Any special requests or notes for the host...">{{ old('special_requests') }}</textarea>
                                </div>
                                
                                <!-- Policies -->
                                <div class="bg-light rounded-3 p-3 mb-4">
                                    <h6 class="mb-3"><i class="isax isax-document-text me-2"></i>Booking Policies</h6>
                                    <ul class="mb-0 ps-3">
                                        <li class="mb-2"><span class="text-success"><i class="isax isax-tick-circle me-1"></i></span>Free cancellation up to 24 hours before check-in</li>
                                        <li class="mb-2"><span class="text-info"><i class="isax isax-clock me-1"></i></span>Check-in: After 3:00 PM | Check-out: Before 11:00 AM</li>
                                        <li><span class="text-warning"><i class="isax isax-warning-2 me-1"></i></span>No smoking | No pets unless specified</li>
                                    </ul>
                                </div>
                                
                                <!-- Terms -->
                                <div class="form-check mb-4">
                                    <input class="form-check-input" type="checkbox" id="terms" required>
                                    <label class="form-check-label" for="terms">
                                        I agree to the <a href="#" class="text-primary">Terms of Service</a> and <a href="#" class="text-primary">Cancellation Policy</a>
                                    </label>
                                </div>
                                
                                <button type="submit" class="btn btn-primary btn-lg w-100" {{ !$isAvailable ? 'disabled' : '' }}>
                                    <i class="isax isax-card me-2"></i>Continue to Payment
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Price Summary Sidebar -->
                <div class="col-xl-4">
                    <div class="card shadow-sm border-0 sticky-sidebar">
                        <div class="card-body">
                            <!-- Property Preview -->
                            <div class="d-flex mb-4">
                                @php
                                    $images = $villa->images;
                                    if (is_string($images)) {
                                        $images = json_decode($images, true);
                                    }
                                    $firstImage = is_array($images) && !empty($images) ? $images[0] : null;
                                @endphp
                                <div class="flex-shrink-0 me-3">
                                    @if($firstImage)
                                        <img src="{{ $firstImage }}" alt="{{ $villa->name }}" 
                                             class="rounded-3" style="width: 100px; height: 80px; object-fit: cover;">
                                    @else
                                        <div class="bg-light rounded-3 d-flex align-items-center justify-content-center" 
                                             style="width: 100px; height: 80px;">
                                            <i class="isax isax-image text-muted fs-24"></i>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <h6 class="mb-1">{{ Str::limit($villa->name, 30) }}</h6>
                                    <p class="fs-12 text-muted mb-1">
                                        <i class="isax isax-location me-1"></i>
                                        {{ $villa->city }}, {{ $villa->country }}
                                    </p>
                                    <div class="d-flex align-items-center">
                                        <i class="isax isax-star-15 text-warning me-1"></i>
                                        <span class="fs-12">{{ number_format($villa->rating ?? 0, 1) }}</span>
                                        <span class="fs-12 text-muted ms-1">({{ number_format($villa->review_count) }})</span>
                                    </div>
                                </div>
                            </div>
                            
                            <hr>
                            
                            <!-- Price Details -->
                            <h6 class="mb-3">Price Details</h6>
                            <div class="d-flex justify-content-between mb-2">
                                <span>{{ $currencySymbol }}{{ number_format($pricePerNight) }} × {{ $nights }} {{ $nights === 1 ? 'night' : 'nights' }}</span>
                                <span>{{ $currencySymbol }}{{ number_format($subtotal) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 text-muted fs-14">
                                <span>Cleaning fee</span>
                                <span>{{ $currencySymbol }}{{ number_format($cleaningFee) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 text-muted fs-14">
                                <span>Service fee</span>
                                <span>{{ $currencySymbol }}{{ number_format($serviceFee) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 text-muted fs-14">
                                <span>Taxes</span>
                                <span>{{ $currencySymbol }}{{ number_format($taxes) }}</span>
                            </div>
                            
                            <hr>
                            
                            <div class="d-flex justify-content-between mb-0">
                                <strong>Total ({{ $currencyCode }})</strong>
                                <strong class="text-primary fs-18">{{ $currencySymbol }}{{ number_format($total) }}</strong>
                            </div>
                            
                            <hr>
                            
                            <!-- Security Notice -->
                            <div class="text-center">
                                <i class="isax isax-shield-tick text-success fs-24 mb-2"></i>
                                <p class="fs-12 text-muted mb-0">Your payment is secured with SSL encryption</p>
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
</style>
@endsection
