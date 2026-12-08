<?php $page="flight-booking-confirmation";?>
@extends('layout.mainlayout')
@section('content')

    <!-- ========================
        Start Page Content
    ========================= -->

	<!-- Breadcrumb -->
	<div class="breadcrumb-bar breadcrumb-bg-05 text-center">
		<div class="container">
			<div class="row">
				<div class="col-md-12 col-12">
					<h2 class="breadcrumb-title mb-2">Flight Booking Confirmation</h2>
					<nav aria-label="breadcrumb">
						<ol class="breadcrumb justify-content-center mb-0">
							<li class="breadcrumb-item"><a href="{{url('index')}}"><i class="isax isax-home5"></i></a></li>
							<li class="breadcrumb-item">Flight</li>
							<li class="breadcrumb-item active" aria-current="page">Booking Confirmation</li>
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

			<!-- Booking Confirmation -->
			<div class="row justify-content-center">
				<div class="col-lg-10">
					<div class="card booking-confirmation mb-0">
						<div class="card-body">
							<div class="bg-light-200 border border-light p-3 rounded-2 mb-4">
								<div class="d-flex flex-wrap align-items-center justify-content-between ">
									<div class="d-flex flex-wrap align-items-center booking-hotels">
										<a href="#" class="avatar avatar-lg me-2">
											<img src="{{ $flight['images'][0] ?? URL::asset('build/img/flight/flight-large-01.jpg') }}" alt="flight" class="img-fluid rounded-circle">
										</a>
										<div class="booking-details">
											<h6 class="mb-1">{{ $flight['airline_name'] }} - {{ ucwords(str_replace('_', ' ', $flight['cabin_class'] ?? 'economy')) }}</h6>
											<div class="d-flex flex-wrap align-items-center booking-items">
												<p class="fs-14 text-gray-6 pe-2 border-end border-light d-flex align-items-center me-2 ">
													<i class="isax isax-airplane5 me-2"></i>{{ $flight['aircraft_type'] }}
												</p>
												<p class="fs-14 text-gray-6 pe-2 border-end border-light d-flex align-items-center me-2 ">
													<i class="isax isax-location5 me-1"></i>{{ $flight['origin_code'] }} to {{ $flight['destination_code'] }}
												</p>
												<p class="fs-14 text-gray-6 pe-2 border-end border-light d-flex align-items-center me-2 ">
													<span class="badge badge-warning text-gray-9 me-1">{{ $flight['rating'] }}</span>(400 Reviews)
												</p>
											</div>
										</div>
									</div>
									<div>
										<span class="badge badge-info status rounded-pill p-2 fs-10 d-flex align-items-center">{{ $booking->status === 'confirmed' ? 'Confirmed' : 'Pending' }}</span>
									</div>
								</div>
							</div>

							<div class="pb-4 border-bottom mb-4">
								<h6 class="mb-2">Flight Info</h6>
								<div class="row g-3">
									<div class="col-lg-3">
										<h6 class="fs-14">Airline</h6>
										<p class="text-gray-6 fs-16">{{ $flight['airline_name'] }}</p>
									</div>
									<div class="col-lg-3">
										<h6 class="fs-14">Flight Number</h6>
										<p class="text-gray-6 fs-16">{{ $flight['airline_code'] ?? 'N/A' }}</p>
									</div>
									<div class="col-lg-3">
										<h6 class="fs-14">From</h6>
										<p class="text-gray-6 fs-16">{{ $flight['origin_code'] }}</p>
									</div>
									<div class="col-lg-3">
										<h6 class="fs-14">To</h6>
										<p class="text-gray-6 fs-16">{{ $flight['destination_code'] }}</p>
									</div>
									<div class="col-lg-3">
										<h6 class="fs-14">Departure</h6>
										<p class="text-gray-6 fs-16">{{ $flight['departure_time'] ? date('d M Y, H:i', strtotime($flight['departure_time'])) : 'N/A' }}</p>
									</div>
									<div class="col-lg-3">
										<h6 class="fs-14">Arrival</h6>
										<p class="text-gray-6 fs-16">{{ $flight['arrival_time'] ? date('d M Y, H:i', strtotime($flight['arrival_time'])) : 'N/A' }}</p>
									</div>
									<div class="col-lg-3">
										<h6 class="fs-14">Duration</h6>
										<p class="text-gray-6 fs-16">{{ $flight['duration'] ?? 'N/A' }}</p>
									</div>
									<div class="col-lg-3">
										<h6 class="fs-14">Class</h6>
										<p class="text-gray-6 fs-16">{{ ucwords(str_replace('_', ' ', $flight['cabin_class'] ?? 'economy')) }}</p>
									</div>
								</div>
							</div>

							<div class="pb-4 border-bottom mb-4">
								<h6 class="mb-2">Passenger Information</h6>
								@foreach($bookingData['passengers'] as $index => $passenger)
								<div class="border rounded p-3 mb-3">
									<h6 class="mb-2">Passenger {{ $index + 1 }} - {{ ucfirst($passenger['passenger_type']) }}</h6>
									<div class="row g-3">
										<div class="col-md-3">
											<h6 class="fs-14">Name</h6>
											<p class="text-gray-6 fs-16">{{ $passenger['first_name'] }} {{ $passenger['last_name'] }}</p>
										</div>
										<div class="col-md-2">
											<h6 class="fs-14">Age</h6>
											<p class="text-gray-6 fs-16">{{ $passenger['age'] }}</p>
										</div>
										<div class="col-md-2">
											<h6 class="fs-14">Gender</h6>
											<p class="text-gray-6 fs-16">{{ ucfirst($passenger['gender'] ?? 'N/A') }}</p>
										</div>
										<div class="col-md-3">
											<h6 class="fs-14">Passport</h6>
											<p class="text-gray-6 fs-16">{{ $passenger['passport_number'] ?? 'N/A' }}</p>
										</div>
										<div class="col-md-2">
											<h6 class="fs-14">Nationality</h6>
											<p class="text-gray-6 fs-16">{{ $passenger['nationality'] ?? 'N/A' }}</p>
										</div>
									</div>
								</div>
								@endforeach
							</div>

							<div class="pb-4 border-bottom mb-4">
								<h6 class="mb-2">Billing Information</h6>
								<div class="row g-3">
									<div class="col-lg-3">
										<h6 class="fs-14">Email</h6>
										<p class="text-gray-6 fs-16">{{ $bookingData['email'] ?? 'N/A' }}</p>
									</div>
									<div class="col-lg-3">
										<h6 class="fs-14">Phone</h6>
										<p class="text-gray-6 fs-16">{{ $bookingData['phone'] ?? 'N/A' }}</p>
									</div>
									<div class="col-lg-3">
										<h6 class="fs-14">Country</h6>
										<p class="text-gray-6 fs-16">{{ $bookingData['country'] ?? 'N/A' }}</p>
									</div>
									<div class="col-lg-3">
										<h6 class="fs-14">Address</h6>
										<p class="text-gray-6 fs-16">{{ $bookingData['address_line_1'] ?? 'N/A' }}</p>
									</div>
								</div>
							</div>

							@if(isset($bookingData['mpesa_initiated']) && $bookingData['mpesa_initiated'])
							<div class="alert alert-success mb-4">
								<h6 class="mb-2">✅ M-Pesa Payment Initiated</h6>
								<p class="mb-0">{{ $bookingData['mpesa_message'] ?? 'An STK Push has been sent to your phone. Please complete the prompt to finish payment.' }}</p>
							</div>
							@elseif(isset($bookingData['payment_error']))
							<div class="alert alert-danger mb-4">
								<h6 class="mb-2">❌ Payment Error</h6>
								<p class="mb-0">{{ $bookingData['payment_error'] }}</p>
							</div>
							@endif

							<div>
								<h6 class="mb-2">Order Information</h6>
								<div class="row g-3">
									<div class="col-lg-3">
										<h6 class="fs-14">Booking ID</h6>
										<p class="text-primary fs-16">#{{ $booking->id }}</p>
									</div>
									@if($booking->pnr)
									<div class="col-lg-3">
										<h6 class="fs-14">PNR / Booking Reference</h6>
										<p class="text-success fs-16 fw-bold">{{ $booking->pnr }}</p>
									</div>
									@endif
									<div class="col-lg-3">
										<h6 class="fs-14">Payment Method</h6>
										<p class="text-gray-6 fs-16">{{ ucfirst(str_replace('_', ' ', $bookingData['payment_method'] ?? $bookingData['Radio'] ?? 'unknown')) }}</p>
									</div>
									<div class="col-lg-3">
										<h6 class="fs-14">Status</h6>
										<p class="text-{{ $booking->status === 'confirmed' ? 'success' : 'warning' }} fs-16">{{ ucfirst($booking->status) }}</p>
									</div>
									<div class="col-lg-3">
										<h6 class="fs-14">Booked On</h6>
										<p class="text-gray-6 fs-16">{{ $booking->created_at ? $booking->created_at->format('d M Y, H:i') : 'N/A' }}</p>
									</div>
									<div class="col-lg-3">
										<h6 class="fs-14">Subtotal</h6>
										<p class="text-gray-6 fs-16">${{ number_format($bookingData['pricing']['subtotal'] ?? 0, 2) }}</p>
									</div>
									<div class="col-lg-3">
										<h6 class="fs-14">Service Fee</h6>
										<p class="text-gray-6 fs-16">${{ number_format($bookingData['pricing']['fees'] ?? 0, 2) }}</p>
									</div>
									<div class="col-lg-3">
										<h6 class="fs-14">Total Amount</h6>
										<p class="text-primary fs-16 fw-bold">${{ number_format($bookingData['pricing']['total'] ?? 0, 2) }}</p>
									</div>
								</div>

								@if($booking->status === 'confirmed' && $booking->order_id)
								<div class="mt-4 pt-4 border-top">
									<h6 class="mb-3"><i class="isax isax-ticket me-2"></i>Boarding Pass</h6>
									<div class="alert alert-light border">
										<div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
											<div>
												<p class="mb-1"><strong>Your flight is confirmed!</strong></p>
												<p class="text-muted mb-0 fs-14">Boarding passes typically become available 24-48 hours before departure.</p>
											</div>
											<a href="{{ route('flight.boarding-passes', $booking->id) }}" class="btn btn-primary">
												<i class="isax isax-document-download me-2"></i>Download Boarding Pass
											</a>
										</div>
									</div>
								</div>
								@elseif($booking->status === 'confirmed' && !$booking->order_id)
								<div class="mt-4 pt-4 border-top">
									<div class="alert alert-warning">
										<i class="isax isax-info-circle me-2"></i>
										<strong>Airline Booking Processing</strong>
										<p class="mb-0 mt-2">Your payment was successful! Our system is processing your airline booking. You will receive your PNR and boarding pass via email shortly. If you don't receive it within 1 hour, please contact support.</p>
									</div>
								</div>
								@elseif($booking->status === 'pending')
								<div class="mt-4 pt-4 border-top">
									<div class="alert alert-info">
										<i class="isax isax-clock me-2"></i>
										<strong>Payment Pending</strong>
										<p class="mb-0 mt-2">Your booking is awaiting payment confirmation. Once payment is confirmed, your airline booking will be processed and you'll receive your PNR and boarding pass.</p>
									</div>
								</div>
								@endif
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- / Booking Confirmation -->

		</div>
	</div>
	<!-- /Page Wrapper -->

    <!-- ========================
        End Page Content
    ========================= -->

@endsection
