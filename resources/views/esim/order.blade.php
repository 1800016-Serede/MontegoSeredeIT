<?php $page="esim";?>
@extends('layout.mainlayout')

@section('content')

    <!-- Breadcrumb -->
    <div class="breadcrumb-bar breadcrumb-bg-01 text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-12">
                    <h2 class="breadcrumb-title mb-2">eSIM Order Details</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="{{url('index')}}"><i class="isax isax-home5"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{ route('esim.index') }}">eSIM</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Order #{{ $order->order_reference }}</li>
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

            @if(session('success'))
            <div class="row mb-4">
                <div class="col-lg-8 mx-auto">
                    <div class="alert alert-success d-flex align-items-center">
                        <i class="isax isax-tick-circle fs-3 me-3"></i>
                        <div>
                            <strong>Success!</strong> {{ session('success') }}
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <div class="row">
                <!-- QR Code & Activation -->
                <div class="col-lg-5 mb-4">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-primary text-white py-3 border-0 rounded-top-4">
                            <h5 class="mb-0"><i class="isax isax-scan-barcode me-2"></i>Your eSIM QR Code</h5>
                        </div>
                        <div class="card-body text-center p-4">
                            @if($order->status === 'completed' && $order->qr_code_url)
                            <div class="qr-code-wrapper bg-white p-4 rounded-3 d-inline-block mb-4">
                                <img src="{{ $order->qr_code_url }}" alt="eSIM QR Code" class="img-fluid" style="max-width: 200px;">
                            </div>
                            <p class="text-muted mb-4">Scan this QR code with your phone's camera to install the eSIM</p>
                            
                            <div class="d-grid gap-2">
                                <a href="{{ $order->qr_code_url }}" download="esim-qr-{{ $order->order_reference }}.png" class="btn btn-outline-primary">
                                    <i class="isax isax-import me-2"></i>Download QR Code
                                </a>
                            </div>
                            @elseif($order->status === 'completed' && $order->activation_code)
                            <div class="bg-light rounded-3 p-4 mb-4">
                                <h6 class="fw-bold mb-3">Manual Activation Details</h6>
                                <div class="mb-3">
                                    <small class="text-muted">SM-DP+ Address:</small>
                                    <div class="d-flex align-items-center justify-content-center">
                                        <code class="fs-6">{{ $order->smdp_address }}</code>
                                        <button class="btn btn-sm btn-link" onclick="copyToClipboard('{{ $order->smdp_address }}')">
                                            <i class="isax isax-copy"></i>
                                        </button>
                                    </div>
                                </div>
                                <div>
                                    <small class="text-muted">Activation Code:</small>
                                    <div class="d-flex align-items-center justify-content-center">
                                        <code class="fs-6">{{ $order->activation_code }}</code>
                                        <button class="btn btn-sm btn-link" onclick="copyToClipboard('{{ $order->activation_code }}')">
                                            <i class="isax isax-copy"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            @elseif($order->status === 'pending')
                            <div class="py-5">
                                <i class="isax isax-timer fs-1 text-warning mb-3"></i>
                                <h5 class="fw-bold">Awaiting Payment</h5>
                                <p class="text-muted mb-4">Complete your payment to receive your eSIM QR code.</p>
                                <a href="{{ route('esim.payment', $order) }}" class="btn btn-primary">
                                    <i class="isax isax-card me-2"></i>Complete Payment
                                </a>
                            </div>
                            @elseif($order->status === 'processing')
                            <div class="py-5">
                                <div class="spinner-border text-primary mb-3" role="status">
                                    <span class="visually-hidden">Processing...</span>
                                </div>
                                <h5 class="fw-bold">Processing Your Order</h5>
                                <p class="text-muted">Please wait while we activate your eSIM. This usually takes less than a minute.</p>
                            </div>
                            @elseif($order->status === 'failed')
                            <div class="py-5">
                                <i class="isax isax-close-circle fs-1 text-danger mb-3"></i>
                                <h5 class="fw-bold">Order Failed</h5>
                                <p class="text-muted mb-4">{{ $order->notes ?? 'There was an issue with your order.' }}</p>
                                <a href="{{ route('esim.index') }}" class="btn btn-primary">
                                    <i class="isax isax-refresh me-2"></i>Try Again
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Installation Instructions -->
                    @if($order->status === 'completed')
                    <div class="card border-0 shadow-sm rounded-4 mt-4">
                        <div class="card-header bg-light py-3 border-0 rounded-top-4">
                            <h6 class="mb-0"><i class="isax isax-book me-2"></i>Installation Instructions</h6>
                        </div>
                        <div class="card-body">
                            <div class="accordion" id="installInstructions">
                                <div class="accordion-item border-0">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#iphone">
                                            <i class="fab fa-apple me-2"></i> iPhone
                                        </button>
                                    </h2>
                                    <div id="iphone" class="accordion-collapse collapse show" data-bs-parent="#installInstructions">
                                        <div class="accordion-body">
                                            <ol class="small text-muted mb-0">
                                                <li>Go to Settings → Cellular → Add Cellular Plan</li>
                                                <li>Scan the QR code above</li>
                                                <li>Tap "Add Cellular Plan"</li>
                                                <li>Label your plan (e.g., "Travel eSIM")</li>
                                                <li>Turn on Data Roaming when you arrive</li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item border-0">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#android">
                                            <i class="fab fa-android me-2"></i> Android
                                        </button>
                                    </h2>
                                    <div id="android" class="accordion-collapse collapse" data-bs-parent="#installInstructions">
                                        <div class="accordion-body">
                                            <ol class="small text-muted mb-0">
                                                <li>Go to Settings → Network & Internet → SIM</li>
                                                <li>Tap "+" or "Add eSIM"</li>
                                                <li>Scan the QR code above</li>
                                                <li>Follow the prompts to activate</li>
                                                <li>Enable Data Roaming when you arrive</li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Order Details -->
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-light py-3 border-0 rounded-top-4 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="isax isax-receipt-2 me-2"></i>Order Details</h5>
                            <span class="badge {{ $order->status === 'completed' ? 'bg-success' : ($order->status === 'pending' ? 'bg-warning' : ($order->status === 'failed' ? 'bg-danger' : 'bg-info')) }} fs-6">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                        <div class="card-body">
                            <div class="row mb-4">
                                <div class="col-sm-6 mb-3">
                                    <small class="text-muted">Order Reference</small>
                                    <div class="fw-bold">{{ $order->order_reference }}</div>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <small class="text-muted">Order Date</small>
                                    <div class="fw-bold">{{ $order->created_at->format('M d, Y H:i') }}</div>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <small class="text-muted">Bundle</small>
                                    <div class="fw-bold">{{ $order->bundle_name }}</div>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <small class="text-muted">Quantity</small>
                                    <div class="fw-bold">{{ $order->quantity }}</div>
                                </div>
                                @if($order->bundle)
                                <div class="col-sm-6 mb-3">
                                    <small class="text-muted">Data</small>
                                    <div class="fw-bold">{{ $order->bundle->formatted_data ?? $order->bundle->data_amount_gb . 'GB' }}</div>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <small class="text-muted">Validity</small>
                                    <div class="fw-bold">{{ $order->bundle->formatted_validity ?? $order->bundle->validity_days . ' Days' }}</div>
                                </div>
                                @endif
                                <div class="col-sm-6 mb-3">
                                    <small class="text-muted">Email</small>
                                    <div class="fw-bold">{{ $order->customer_email }}</div>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <small class="text-muted">Total Paid</small>
                                    <div class="fw-bold text-primary fs-5">${{ number_format($order->amount_paid, 2) }}</div>
                                </div>
                            </div>

                            @if($order->iccid)
                            <hr>
                            <h6 class="fw-bold mb-3"><i class="isax isax-simcard me-2"></i>eSIM Details</h6>
                            <div class="row">
                                <div class="col-sm-6 mb-3">
                                    <small class="text-muted">ICCID</small>
                                    <div class="fw-bold">{{ $order->iccid }}</div>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <small class="text-muted">eSIM Status</small>
                                    <div>
                                        <span class="badge {{ $order->esim_status === 'active' ? 'bg-success' : ($order->esim_status === 'created' ? 'bg-info' : 'bg-secondary') }}">
                                            {{ ucfirst($order->esim_status) }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Data Usage (if active) -->
                            @if($order->esim_status === 'active')
                            <div class="mt-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-bold">Data Usage</span>
                                    <button class="btn btn-sm btn-outline-primary" onclick="refreshUsage()">
                                        <i class="isax isax-refresh"></i>
                                    </button>
                                </div>
                                <div id="usage-container">
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-primary" role="progressbar" style="width: 0%" id="usage-bar"></div>
                                    </div>
                                    <small class="text-muted" id="usage-text">Loading usage data...</small>
                                </div>
                            </div>
                            @endif
                            @endif
                        </div>
                    </div>

                    <!-- Need Help -->
                    <div class="card border-0 shadow-sm rounded-4 mt-4">
                        <div class="card-body d-flex align-items-center">
                            <div class="bg-primary-transparent rounded-circle p-3 me-3">
                                <i class="isax isax-support fs-4 text-primary"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-1">Need Help?</h6>
                                <p class="text-muted small mb-0">Our support team is available 24/7</p>
                            </div>
                            <a href="{{ route('contact') ?? '#' }}" class="btn btn-outline-primary">Contact Us</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection

@push('scripts')
<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        alert('Copied to clipboard!');
    });
}

function refreshUsage() {
    fetch('{{ route("esim.usage", $order) }}')
        .then(response => response.json())
        .then(data => {
            if (data.usedMb && data.totalMb) {
                const percentage = (data.usedMb / data.totalMb) * 100;
                document.getElementById('usage-bar').style.width = percentage + '%';
                document.getElementById('usage-text').textContent = 
                    `${data.usedMb.toFixed(2)} MB / ${data.totalMb.toFixed(2)} MB used`;
            }
        })
        .catch(error => {
            document.getElementById('usage-text').textContent = 'Unable to fetch usage data';
        });
}

// Auto-refresh usage on page load if eSIM is active
@if($order->esim_status === 'active')
document.addEventListener('DOMContentLoaded', refreshUsage);
@endif
</script>
@endpush

@push('styles')
<style>
.bg-primary-transparent {
    background-color: rgba(13, 110, 253, 0.1);
}
.qr-code-wrapper {
    box-shadow: 0 0 20px rgba(0,0,0,0.1);
}
</style>
@endpush
