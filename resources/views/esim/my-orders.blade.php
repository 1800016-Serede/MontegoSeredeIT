<?php $page="esim";?>
@extends('layout.mainlayout')

@section('content')

    <!-- Breadcrumb -->
    <div class="breadcrumb-bar breadcrumb-bg-01 text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-12">
                    <h2 class="breadcrumb-title mb-2">My eSIM Orders</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="{{url('index')}}"><i class="isax isax-home5"></i></a></li>
                            <li class="breadcrumb-item"><a href="{{ route('esim.index') }}">eSIM</a></li>
                            <li class="breadcrumb-item active" aria-current="page">My Orders</li>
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
            <div class="row">
                <div class="col-lg-10 mx-auto">

                    @if($orders->count() > 0)
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-primary text-white py-3 border-0 rounded-top-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><i class="isax isax-receipt me-2"></i>Your eSIM Orders</h5>
                                <span class="badge bg-white text-primary">{{ $orders->total() }} orders</span>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="py-3 px-4">Order Reference</th>
                                            <th class="py-3">Bundle</th>
                                            <th class="py-3">Amount</th>
                                            <th class="py-3">Status</th>
                                            <th class="py-3">Date</th>
                                            <th class="py-3 text-end px-4">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($orders as $order)
                                        <tr>
                                            <td class="py-3 px-4">
                                                <strong>{{ $order->order_reference }}</strong>
                                            </td>
                                            <td class="py-3">
                                                <div>
                                                    <strong>{{ $order->bundle_name }}</strong>
                                                    @if($order->bundle)
                                                    <br>
                                                    <small class="text-muted">{{ $order->bundle->formatted_data ?? '' }} / {{ $order->bundle->formatted_validity ?? '' }}</small>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="py-3">
                                                <strong class="text-primary">{{ $order->formatted_amount }}</strong>
                                            </td>
                                            <td class="py-3">
                                                <span class="badge bg-{{ $order->status_color }}">
                                                    {{ ucfirst($order->status) }}
                                                </span>
                                                @if($order->esim_status && $order->status === 'completed')
                                                <br>
                                                <small class="text-muted">eSIM: {{ ucfirst($order->esim_status) }}</small>
                                                @endif
                                            </td>
                                            <td class="py-3">
                                                <div>{{ $order->created_at->format('M d, Y') }}</div>
                                                <small class="text-muted">{{ $order->created_at->format('H:i') }}</small>
                                            </td>
                                            <td class="py-3 text-end px-4">
                                                <a href="{{ route('esim.order', $order) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="isax isax-eye me-1"></i>View
                                                </a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @if($orders->hasPages())
                        <div class="card-footer bg-light border-0 py-3">
                            {{ $orders->links() }}
                        </div>
                        @endif
                    </div>
                    @else
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body text-center py-5">
                            <i class="isax isax-box-remove fs-1 text-muted mb-4"></i>
                            <h4 class="fw-bold mb-3">No Orders Yet</h4>
                            <p class="text-muted mb-4">You haven't purchased any eSIMs yet. Browse our destinations to get started!</p>
                            <a href="{{ route('esim.index') }}" class="btn btn-primary btn-lg">
                                <i class="isax isax-global me-2"></i>Browse eSIM Destinations
                            </a>
                        </div>
                    </div>
                    @endif

                    <!-- Quick Actions -->
                    <div class="row mt-4">
                        <div class="col-md-6 mb-3">
                            <div class="card border-0 shadow-sm rounded-4 h-100">
                                <div class="card-body d-flex align-items-center">
                                    <div class="bg-primary-transparent rounded-circle p-3 me-3">
                                        <i class="isax isax-global fs-4 text-primary"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="fw-bold mb-1">Need Another eSIM?</h6>
                                        <p class="text-muted small mb-0">Browse 200+ destinations</p>
                                    </div>
                                    <a href="{{ route('esim.index') }}" class="btn btn-outline-primary btn-sm">Browse</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card border-0 shadow-sm rounded-4 h-100">
                                <div class="card-body d-flex align-items-center">
                                    <div class="bg-success-transparent rounded-circle p-3 me-3">
                                        <i class="isax isax-support fs-4 text-success"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="fw-bold mb-1">Need Help?</h6>
                                        <p class="text-muted small mb-0">Our support team is here 24/7</p>
                                    </div>
                                    <a href="{{ route('contact') ?? '#' }}" class="btn btn-outline-success btn-sm">Contact</a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection

@push('styles')
<style>
.bg-primary-transparent {
    background-color: rgba(13, 110, 253, 0.1);
}
.bg-success-transparent {
    background-color: rgba(25, 135, 84, 0.1);
}
</style>
@endpush
