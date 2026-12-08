<?php $page="hotel-booking";?>
@extends('layout.mainlayout')
@section('content')	

    <!-- ========================
        Start Page Content
    ========================= -->

    <!-- Breadcrumb -->
    <div class="breadcrumb-bar breadcrumb-bg-02 text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-12">
                    <h2 class="breadcrumb-title mb-2">Hotel Booking</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="{{url('index')}}"><i class="isax isax-home5"></i></a></li>
                            <li class="breadcrumb-item active" aria-current="page">Hotel Booking</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    <!-- Page Wrapper -->
    <div class="content content-two">
        <div class="container">          
            <div class="row">

                <!-- Checkout -->
                <div class="col-lg-8">
                    <form action="{{ route('hotel-booking.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="hotel_id" value="{{ $hotel['id'] ?? '' }}">
                        <input type="hidden" name="checkin" value="{{ $checkin ?? '' }}">
                        <input type="hidden" name="checkout" value="{{ $checkout ?? '' }}">
                        <input type="hidden" name="adults" value="{{ $adults ?? 1 }}">
                        <input type="hidden" name="children" value="{{ $children ?? 0 }}">
                        <input type="hidden" name="rooms" value="{{ $rooms ?? 1 }}">
                        <input type="hidden" name="total_amount" value="{{ $total ?? 2000 }}">

                        <div class="card checkout-card">
                            <div class="card-header">
                                <h5>Secure Checkout</h5>
                            </div>
                            <div class="card-body">
                                <div>
                                    <div class="checkout-title">
                                        <h6 class="mb-2">Contact Info</h6>
                                    </div>
                                    <div class="checkout-details pb-2 border-bottom mb-4">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Email</label>
                                                    <input type="email" name="email" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Phone</label>
                                                    <input type="text" name="phone" class="form-control" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <div class="checkout-title">
                                        <h6 class="mb-2">Traveler info</h6>
                                    </div>
                                    <div class="checkout-details">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label class="form-label">First Name</label>
                                                    <input type="text" name="first_name" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Last Name</label>
                                                    <input type="text" name="last_name" class="form-control" required>
                                                </div>
                                            </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">Age</label>
                                                <select class="select">
                                                    <option>Select</option>
                                                    <option>27</option>
                                                    <option>25</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label">Country</label>
                                                <select class="select">
                                                    <option>Select</option>
                                                    <option>Barcelona</option>
                                                    <option>London</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="mb-3">
                                                <label class="form-label">Address line 1</label>
                                                <input type="text" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="mb-3">
                                                <label class="form-label">Address line 2</label>
                                                <input type="text" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label class="form-label">City</label>
                                                <input type="text" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label class="form-label">State</label>
                                                <input type="text" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="mb-3">
                                                <label class="form-label">Zip Code</label>
                                                <input type="text" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="mb-0">
                                                <label class="form-label">Additional Info</label>
                                                <textarea class="form-control" rows="4"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card coupoun">
                        <div class="card-header">
                            <h5>Coupon</h5>
                        </div>
                        <div class="card-body">
                            <div>
                                <div class="d-flex align-items-center mb-3">
                                    <input type="text" class="form-control me-2" placeholder="Coupon Code">
                                    <a href="#" class="btn btn-primary flex-shrink-0">Apply Coupon</a>
                                </div>
                                <div>
                                    <div class="coupoun-list mb-3">
                                        <p class="text-center">Coupon Code <span class="text-gray-9"> Dreams25 ($50) </span> has been applied successfully <a href="#" class=" ms-2 text-primary text-decoration-underline">Remove</a> </p>
                                    </div>
                                    <div class="coupoun-list-two">
                                        <p class="text-center">Code Invalid <a href="#" class=" ms-2 text-primary text-decoration-underline">Close</a> </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card payment-details">
                        <div class="card-header">
                            <h5>Payment Details</h5>
                        </div>
                        <div class="card-body">
                            @php
                                $bookingRef = 'HB-' . strtoupper(uniqid());
                                $totalAmount = $total ?? 2000;
                                $currencySymbol = '$';
                                $currencyCode = $currency ?? 'USD';
                                // Get KES exchange rate for M-Pesa
                                $exchangeRateService = new \App\Services\ExchangeRateService();
                                $kesRate = $exchangeRateService->getKesRate($currencyCode);
                                $kesAmount = round($totalAmount * $kesRate);
                            @endphp
                            <input type="hidden" name="booking_reference" value="{{ $bookingRef }}">
                            
                            @include('partials.payment-methods', [
                                'bookingRef' => $bookingRef,
                                'totalAmount' => $totalAmount,
                                'currencySymbol' => $currencySymbol,
                                'currencyCode' => $currencyCode,
                                'kesRate' => $kesRate,
                            ])

                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="isax isax-card me-2"></i>Confirm & Pay {{ $currencySymbol }}{{ number_format($totalAmount) }}
                            </button>
                        </div>
                    </div>
                    </form>
                </div>
                <!-- /Checkout -->

                <!-- Review Order Details -->
                <div class="col-lg-4 theiaStickySidebar">
                    <div class="card order-details">
                        <div class="card-header">
                            <div class="d-flex align-items-center justify-content-between header-content">
                                <h5>Review Order Details</h5>
                                <a href="{{url('hotel-details')}}" class="rounded-circle p-2 btn btn-light d-flex align-items-center justify-content-center"><span class="fs-16 d-flex align-items-center justify-content-center"><i class="isax isax-edit-2"></i></span></a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="pb-3 border-bottom">
                                <div class="mb-3 review-img">
                                    @php
                                        $hotelImage = $hotel['images'][0]['url'] ?? $hotel['images'][0]['large_url'] ?? URL::asset('build/img/hotels/hotel-large-02.jpg');
                                    @endphp
                                    <img src="{{ $hotelImage }}" alt="{{ $hotel['name'] ?? 'Hotel Image' }}" class="img-fluid">
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <h6 class="mb-2">{{ $hotel['name'] ?? 'Hotel Name' }}</h6>
                                        <p class="fs-14 "><span class="badge badge-warning text-gray-9 fs-13 fw-medium me-2">{{ $hotel['rating'] ?? 'N/A' }}</span>({{ $hotel['review_count'] ?? 0 }} Reviews)</p>
                                    </div>
                                    <h6 class="fs-14 fw-normal text-gray-9">{{ $hotel['currency'] ?? 'USD' }} {{ $hotel['price_per_night'] ?? 'N/A' }}</h6>
                                </div>
                            </div>
                            <div class="mt-3 border-bottom">
                                <h6 class="text-primary mb-3">Order Info</h6>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="fs-16">Check In</h6>
                                    <p class="fs-16">{{ isset($checkin) && $checkin ? \Carbon\Carbon::createFromFormat('Y-m-d', $checkin)->format('d M Y') : 'Not set' }} at 10:10 AM</p>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="fs-16">Check Out</h6>
                                    <p class="fs-16">{{ isset($checkout) && $checkout ? \Carbon\Carbon::createFromFormat('Y-m-d', $checkout)->format('d M Y') : 'Not set' }} at 09:15 AM</p>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="fs-16">Adults</h6>
                                    <p class="fs-16">{{ $adults ?? 1 }}</p>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="fs-16">Children</h6>
                                    <p class="fs-16">{{ $children ?? 0 }}</p>
                                </div>
                            </div>
                            <div class="mt-3 border-bottom">
                                <h6 class="text-primary mb-3">Payment Info</h6>
                                @php
    // Redirect if no hotel data is available (shouldn't happen with proper routing, but safety check)
    if (!isset($hotel) || empty($hotel)) {
        header('Location: ' . route('hotel-grid'));
        exit;
    }

    $pricePerNight = $hotel['price_per_night'] ?? 2000;
    $currency = $hotel['currency'] ?? 'USD';
    $nights = 0;
    if (isset($checkin) && isset($checkout) && $checkin && $checkout) {
        $checkinDate = \Carbon\Carbon::createFromFormat('Y-m-d', $checkin);
        $checkoutDate = \Carbon\Carbon::createFromFormat('Y-m-d', $checkout);
        $nights = $checkinDate->diffInDays($checkoutDate);
    }
    $subtotal = $pricePerNight * max($nights, 1); // Minimum 1 night
    $tax = $subtotal * 0.10; // 10% tax
    $bookingFees = 89;
    $baseDiscount = 0; // No hardcoded discount - promo codes will apply here
    $total = $subtotal + $tax + $bookingFees - $baseDiscount;
@endphp
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="fs-16">Sub Total ({{ $nights }} nights)</h6>
                                    <p class="fs-16" id="display-subtotal">{{ $currency }} {{ number_format($subtotal, 0) }}</p>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="fs-16">Tax (10%)</h6>
                                    <p class="fs-16" id="display-tax">{{ $currency }} {{ number_format($tax, 0) }}</p>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="fs-16">Booking Fees</h6>
                                    <p class="fs-16">{{ $currency }} {{ number_format($bookingFees, 0) }}</p>
                                </div>
                                
                                <!-- Promo Code Section -->
                                <div class="promo-code-section mb-3">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <h6 class="fs-16">Promo Code</h6>
                                        <a href="#" class="small text-primary toggle-promo-input" id="toggle-promo-link">
                                            <i class="isax isax-ticket-discount me-1"></i>Have a code?
                                        </a>
                                    </div>
                                    <div class="promo-input-wrapper" id="promo-input-wrapper" style="display: none;">
                                        <div class="input-group">
                                            <input type="text" class="form-control" id="promo-code-input" placeholder="Enter promo code" maxlength="20">
                                            <button class="btn btn-outline-primary" type="button" id="apply-promo-btn">Apply</button>
                                        </div>
                                        <div id="promo-feedback" class="mt-1"></div>
                                    </div>
                                </div>
                                
                                <!-- Applied Promo Display (hidden by default) -->
                                <div class="d-flex align-items-center justify-content-between mb-3" id="promo-discount-row" style="display: none !important;">
                                    <h6 class="fs-16 text-success">
                                        <i class="isax isax-ticket-discount me-1"></i>
                                        <span id="promo-discount-label">Promo Discount</span>
                                    </h6>
                                    <div class="d-flex align-items-center">
                                        <p class="fs-16 text-success me-2" id="promo-discount-amount">-{{ $currency }} 0</p>
                                        <button type="button" class="btn btn-sm p-0 text-danger remove-promo-btn" id="remove-promo-btn" title="Remove promo">
                                            <i class="isax isax-close-circle"></i>
                                        </button>
                                    </div>
                                </div>
                                <input type="hidden" name="promo_code" id="applied-promo-code" value="">
                                <input type="hidden" name="promo_discount" id="applied-promo-discount" value="0">
                            </div>
                            <div class="mt-3">
                                <div class="d-flex align-items-center justify-content-between">
                                    <h6>Amount to Pay</h6>
                                    <h6 class="text-primary" id="display-total">{{ $currency }} {{ number_format($total, 0) }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Review Order Details -->

        </div>
    </div>
    <!-- /Page Wrapper -->
    
    <!-- ========================
        End Page Content
    ========================= -->

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Price calculation values
    const priceData = {
        subtotal: {{ $subtotal }},
        tax: {{ $tax }},
        bookingFees: {{ $bookingFees }},
        currency: '{{ $currency }}',
        currentPromoDiscount: 0,
        appliedPromoCode: ''
    };
    
    // Toggle promo code input visibility
    const toggleLink = document.getElementById('toggle-promo-link');
    const promoWrapper = document.getElementById('promo-input-wrapper');
    
    if (toggleLink && promoWrapper) {
        toggleLink.addEventListener('click', function(e) {
            e.preventDefault();
            if (promoWrapper.style.display === 'none') {
                promoWrapper.style.display = 'block';
                toggleLink.innerHTML = '<i class="isax isax-minus-square me-1"></i>Hide';
                document.getElementById('promo-code-input').focus();
            } else {
                promoWrapper.style.display = 'none';
                toggleLink.innerHTML = '<i class="isax isax-ticket-discount me-1"></i>Have a code?';
            }
        });
    }
    
    // Apply promo code
    const applyBtn = document.getElementById('apply-promo-btn');
    const promoInput = document.getElementById('promo-code-input');
    const promoFeedback = document.getElementById('promo-feedback');
    
    if (applyBtn && promoInput) {
        applyBtn.addEventListener('click', function() {
            applyPromoCode();
        });
        
        promoInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                applyPromoCode();
            }
        });
    }
    
    function applyPromoCode() {
        const code = promoInput.value.trim().toUpperCase();
        if (!code) {
            showPromoFeedback('Please enter a promo code.', 'warning');
            return;
        }
        
        applyBtn.disabled = true;
        applyBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
        
        fetch('{{ url("/api/promotions/validate") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                code: code,
                amount: priceData.subtotal,
                service_type: 'hotels'
            })
        })
        .then(response => response.json())
        .then(data => {
            applyBtn.disabled = false;
            applyBtn.innerHTML = 'Apply';
            
            if (data.success && data.valid) {
                // Apply the discount
                priceData.currentPromoDiscount = data.discount;
                priceData.appliedPromoCode = code;
                
                // Update hidden inputs
                document.getElementById('applied-promo-code').value = code;
                document.getElementById('applied-promo-discount').value = data.discount;
                
                // Show discount row
                const discountRow = document.getElementById('promo-discount-row');
                discountRow.style.display = 'flex !important';
                discountRow.setAttribute('style', 'display: flex !important');
                
                document.getElementById('promo-discount-label').textContent = data.promotion.title + ' (' + code + ')';
                document.getElementById('promo-discount-amount').textContent = '-' + priceData.currency + ' ' + formatNumber(data.discount);
                
                // Update total
                updateTotal();
                
                // Show success feedback
                showPromoFeedback('Promo code applied! You save ' + priceData.currency + ' ' + formatNumber(data.discount), 'success');
                
                // Hide input after success
                setTimeout(() => {
                    promoWrapper.style.display = 'none';
                    toggleLink.innerHTML = '<i class="isax isax-tick-circle me-1 text-success"></i><span class="text-success">Code applied</span>';
                }, 1500);
            } else {
                showPromoFeedback(data.message || 'Invalid promo code.', 'danger');
            }
        })
        .catch(error => {
            console.error('Promo validation error:', error);
            applyBtn.disabled = false;
            applyBtn.innerHTML = 'Apply';
            showPromoFeedback('Error validating code. Please try again.', 'danger');
        });
    }
    
    function showPromoFeedback(message, type) {
        promoFeedback.innerHTML = '<small class="text-' + type + '">' + message + '</small>';
        if (type === 'success') {
            setTimeout(() => {
                promoFeedback.innerHTML = '';
            }, 3000);
        }
    }
    
    function updateTotal() {
        const newTotal = priceData.subtotal + priceData.tax + priceData.bookingFees - priceData.currentPromoDiscount;
        document.getElementById('display-total').textContent = priceData.currency + ' ' + formatNumber(newTotal);
        
        // Update the submit button text
        const submitBtn = document.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.textContent = 'Confirm & Pay ' + priceData.currency + ' ' + formatNumber(newTotal);
        }
        
        // Update hidden total if exists
        const totalInput = document.querySelector('input[name="total_amount"]');
        if (totalInput) {
            totalInput.value = newTotal;
        }
    }
    
    function formatNumber(num) {
        return Math.round(num).toLocaleString();
    }
    
    // Remove promo code
    const removeBtn = document.getElementById('remove-promo-btn');
    if (removeBtn) {
        removeBtn.addEventListener('click', function() {
            priceData.currentPromoDiscount = 0;
            priceData.appliedPromoCode = '';
            
            // Clear hidden inputs
            document.getElementById('applied-promo-code').value = '';
            document.getElementById('applied-promo-discount').value = '0';
            
            // Hide discount row
            document.getElementById('promo-discount-row').style.display = 'none';
            
            // Reset toggle link
            toggleLink.innerHTML = '<i class="isax isax-ticket-discount me-1"></i>Have a code?';
            
            // Clear input
            promoInput.value = '';
            promoFeedback.innerHTML = '';
            
            // Update total
            updateTotal();
        });
    }
});
</script>

@include('partials.payment-methods-js', [
    'kesAmount' => $kesAmount ?? 0,
    'bookingRef' => $bookingRef ?? '',
    'totalAmount' => $total ?? 0,
])

@endpush