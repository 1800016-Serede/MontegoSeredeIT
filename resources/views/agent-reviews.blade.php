<?php $page="agent-reviews";?>
@extends('layout.mainlayout')

@section('content')

    <!-- Page Wrapper -->
    <div class="content">
        <div class="container">

            <div class="row">

                <!-- Sidebar -->
                @include('layout.partials.agent-sidebar', ['activePage' => 'reviews'])
                <!-- /Sidebar -->

                <div class="col-xl-9 col-lg-8">
                    <!-- Reviews Header -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                                <div>
                                    <h5 class="mb-1">Reviews</h5>
                                    <p class="text-muted mb-0">Manage reviews for your listings</p>
                                </div>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="text-center px-3 border-end">
                                        <h4 class="mb-0 text-primary">{{ $totalReviews }}</h4>
                                        <small class="text-muted">Total Reviews</small>
                                    </div>
                                    <div class="text-center px-3">
                                        <h4 class="mb-0 text-warning">
                                            <i class="isax isax-star-15"></i> {{ number_format($averageRating, 1) }}
                                        </h4>
                                        <small class="text-muted">Average Rating</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Reviews List -->
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">All Reviews</h6>
                            <div class="d-flex gap-2">
                                <select class="form-select form-select-sm" style="width: auto;">
                                    <option value="">All Ratings</option>
                                    <option value="5">5 Stars</option>
                                    <option value="4">4 Stars</option>
                                    <option value="3">3 Stars</option>
                                    <option value="2">2 Stars</option>
                                    <option value="1">1 Star</option>
                                </select>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            @forelse($reviews as $review)
                            <div class="review-item p-3 border-bottom">
                                <div class="d-flex gap-3">
                                    <div class="flex-shrink-0">
                                        @if($review->user && $review->user->profile_image)
                                            <img src="{{ asset('storage/' . $review->user->profile_image) }}" alt="{{ $review->user->name }}" class="rounded-circle" width="48" height="48">
                                        @else
                                            <div class="avatar avatar-md rounded-circle bg-primary d-flex align-items-center justify-content-center">
                                                <span class="text-white fw-bold">{{ $review->user ? strtoupper(substr($review->user->name, 0, 1)) : 'G' }}</span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <h6 class="mb-1">{{ $review->user ? $review->user->name : 'Guest' }}</h6>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="rating-stars">
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <i class="isax isax-star-1{{ $i <= $review->rating ? '5 text-warning' : ' text-muted' }} fs-14"></i>
                                                        @endfor
                                                    </div>
                                                    <span class="badge bg-light text-dark">{{ number_format($review->rating, 1) }}</span>
                                                    @if($review->is_verified)
                                                        <span class="badge bg-success-subtle text-success"><i class="isax isax-tick-circle5 me-1"></i>Verified</span>
                                                    @endif
                                                </div>
                                            </div>
                                            <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                                        </div>
                                        
                                        @if($review->title)
                                            <h6 class="fs-14 mb-1">{{ $review->title }}</h6>
                                        @endif
                                        <p class="text-muted mb-2">{{ $review->comment }}</p>
                                        
                                        <!-- Reviewed Item -->
                                        @if($review->reviewable)
                                        <div class="bg-light rounded p-2 d-inline-flex align-items-center gap-2">
                                            @php
                                                $typeIcon = match(class_basename($review->reviewable_type)) {
                                                    'Hotel' => 'isax-building-45',
                                                    'Car' => 'isax-car5',
                                                    'Cruise' => 'isax-ship5',
                                                    'Tour' => 'isax-map-15',
                                                    'Flight' => 'isax-airplane5',
                                                    'Bus' => 'isax-bus5',
                                                    default => 'isax-archive-15'
                                                };
                                            @endphp
                                            <i class="{{ $typeIcon }} text-primary"></i>
                                            <span class="fs-12">
                                                <strong>{{ class_basename($review->reviewable_type) }}:</strong>
                                                {{ $review->reviewable->name ?? $review->reviewable->title ?? 'Listing #' . $review->reviewable_id }}
                                            </span>
                                        </div>
                                        @endif
                                        
                                        @if($review->helpful_votes > 0)
                                        <div class="mt-2">
                                            <small class="text-muted"><i class="isax isax-like-15 me-1"></i>{{ $review->helpful_votes }} people found this helpful</small>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-5">
                                <div class="mb-3">
                                    <span class="avatar avatar-xl rounded-circle bg-light">
                                        <i class="isax isax-magic-star5 fs-32 text-muted"></i>
                                    </span>
                                </div>
                                <h6 class="text-muted">No Reviews Yet</h6>
                                <p class="text-muted mb-0 fs-14">Reviews from your customers will appear here.</p>
                            </div>
                            @endforelse
                        </div>
                        @if($reviews->hasPages())
                        <div class="card-footer">
                            {{ $reviews->links() }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->

@endsection
