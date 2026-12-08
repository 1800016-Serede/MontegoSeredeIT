@extends('layout.mainlayout')

@section('content')
    <div class="content">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                <div>
                    <h4 class="mb-1">Product reviews</h4>
                    <p class="fs-14 text-gray-6 mb-0">Ratings and comments left on marketplace products.</p>
                </div>
            </div>

            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Rating</th>
                                    <th>Title</th>
                                    <th>Comment</th>
                                    <th>Customer</th>
                                    <th>Verified</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($reviews as $review)
                                    <tr>
                                        <td>
                                            <span class="badge bg-warning-transparent text-warning">
                                                {{ (int) $review->rating }} / 5
                                            </span>
                                        </td>
                                        <td class="fw-medium">{{ $review->title ?: '—' }}</td>
                                        <td class="text-gray-6">{{ \Illuminate\Support\Str::limit($review->comment, 70) }}</td>
                                        <td class="text-gray-6">{{ optional($review->user)->name ?? 'Guest' }}</td>
                                        <td>
                                            @if ($review->is_verified)
                                                <span class="badge bg-success">Verified</span>
                                            @else
                                                <span class="badge bg-light text-dark">Unverified</span>
                                            @endif
                                        </td>
                                        <td class="text-gray-6">{{ optional($review->created_at)->format('d M Y') ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5">
                                            <h6 class="mb-1">No reviews yet</h6>
                                            <p class="fs-14 text-gray-6 mb-0">Reviews will appear here as customers leave them.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if (method_exists($reviews, 'links'))
                    <div class="card-footer bg-white">{{ $reviews->links() }}</div>
                @endif
            </div>
        </div>
    </div>
@endsection
