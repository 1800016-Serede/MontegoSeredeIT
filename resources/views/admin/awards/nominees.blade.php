<?php $page = "admin-awards"; ?>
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
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h4 class="mb-1">{{ $category->name }}</h4>
                            <p class="text-muted mb-0">
                                {{ $category->event?->name }} &middot; nominations {{ $category->nominationsOpen() ? 'open' : 'closed' }}
                                &middot; voting {{ $category->votingOpen() ? 'open' : 'closed' }}
                            </p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.awards.votes.export', $category->id) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-file-export"></i> Export votes
                            </a>
                            <a href="{{ route('admin.awards.index', ['event_id' => $category->event_id]) }}"
                               class="btn btn-outline-secondary">Back</a>
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row g-3 mb-4">
                        <div class="col-6 col-md-3">
                            <div class="card"><div class="card-body py-3">
                                <div class="text-muted small text-uppercase">Nominees</div>
                                <div class="h4 mb-0">{{ $stats['total'] }}</div>
                            </div></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="card"><div class="card-body py-3">
                                <div class="text-muted small text-uppercase">Pending</div>
                                <div class="h4 mb-0">{{ $stats['pending'] }}</div>
                            </div></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="card"><div class="card-body py-3">
                                <div class="text-muted small text-uppercase">Votes cast</div>
                                <div class="h4 mb-0">{{ number_format($stats['votes']) }}</div>
                            </div></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="card"><div class="card-body py-3">
                                <div class="text-muted small text-uppercase">Vote revenue</div>
                                <div class="h4 mb-0">{{ $category->currency }} {{ number_format($stats['revenue'], 0) }}</div>
                            </div></div>
                        </div>
                    </div>

                    <!-- Add a nominee by hand (shortlist, walk-in entry) -->
                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">Add a nominee</h6>
                            <small class="text-muted">Added nominees are approved straight away and appear on the ballot.</small>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('admin.awards.nominees.store', $category->id) }}"
                                  enctype="multipart/form-data" class="row g-3">
                                @csrf
                                <div class="col-md-4">
                                    <label class="form-label">Name *</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                                    @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Organisation</label>
                                    <input type="text" name="organisation" class="form-control" value="{{ old('organisation') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Role / title</label>
                                    <input type="text" name="role_title" class="form-control" value="{{ old('role_title') }}">
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label">Bio</label>
                                    <textarea name="bio" class="form-control" rows="2" maxlength="2000">{{ old('bio') }}</textarea>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Photo <small class="text-muted">(max 4MB)</small></label>
                                    <input type="file" name="image" class="form-control" accept="image/*">
                                </div>
                                <div class="col-12 d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-plus"></i> Add nominee
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Nominees -->
                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">Nominees</h6>
                            <div class="btn-group btn-group-sm">
                                @foreach(['all' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $key => $label)
                                    <a href="{{ route('admin.awards.nominees', ['category' => $category->id, 'status' => $key]) }}"
                                       class="btn btn-outline-secondary {{ $status === $key ? 'active' : '' }}">{{ $label }}</a>
                                @endforeach
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>Nominee</th>
                                            <th>Nominated by</th>
                                            <th>Votes</th>
                                            <th>Fee</th>
                                            <th>Status</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($nominees as $nominee)
                                            <tr>
                                                <td>
                                                    <strong>{{ $nominee->name }}</strong>
                                                    @if($nominee->organisation)
                                                        <div class="text-muted small">{{ $nominee->organisation }}</div>
                                                    @endif
                                                    @if($nominee->bio)
                                                        <div class="text-muted small">{{ \Illuminate\Support\Str::limit($nominee->bio, 90) }}</div>
                                                    @endif
                                                </td>
                                                <td class="small">
                                                    {{ $nominee->nominator_name ?: '—' }}
                                                    @if($nominee->nominator_email)
                                                        <div class="text-muted">{{ $nominee->nominator_email }}</div>
                                                    @endif
                                                </td>
                                                <td class="fw-semibold">{{ number_format($nominee->votes_count) }}</td>
                                                <td class="small">
                                                    @if((float) $category->nomination_fee <= 0)
                                                        <span class="text-muted">No fee</span>
                                                    @elseif($nominee->is_paid)
                                                        <span class="badge bg-success">Paid</span>
                                                    @else
                                                        <span class="badge bg-warning text-dark">{{ ucfirst($nominee->payment_status) }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @switch($nominee->status)
                                                        @case('approved')
                                                            <span class="badge bg-success">Approved</span>
                                                            @break
                                                        @case('rejected')
                                                            <span class="badge bg-danger">Rejected</span>
                                                            @break
                                                        @default
                                                            <span class="badge bg-warning text-dark">Pending</span>
                                                    @endswitch
                                                </td>
                                                <td class="text-end">
                                                    @if($nominee->status !== 'approved')
                                                        <form method="POST" action="{{ route('admin.awards.nominees.approve', $nominee->id) }}" class="d-inline">
                                                            @csrf
                                                            <button class="btn btn-sm btn-outline-success" type="submit">Approve</button>
                                                        </form>
                                                    @endif
                                                    @if($nominee->status !== 'rejected')
                                                        <form method="POST" action="{{ route('admin.awards.nominees.reject', $nominee->id) }}" class="d-inline">
                                                            @csrf
                                                            <input type="hidden" name="reason" value="Rejected by admin">
                                                            <button class="btn btn-sm btn-outline-warning" type="submit">Reject</button>
                                                        </form>
                                                    @endif
                                                    <form method="POST" action="{{ route('admin.awards.nominees.destroy', $nominee->id) }}"
                                                          class="d-inline" onsubmit="return confirm('Remove {{ $nominee->name }} from the ballot?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center text-muted py-4">No nominees in this view.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-3">{{ $nominees->links() }}</div>
                        </div>
                    </div>

                    <!-- Vote bundles -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h6 class="mb-0">Vote bundles</h6>
                        </div>
                        <div class="card-body">
                            <p class="text-muted small">
                                Bundles replace per-vote pricing on the ballot. With no bundles, voters buy
                                {{ $category->currency }} {{ number_format((float) $category->vote_price, 0) }} per vote.
                            </p>

                            @if($packages->isNotEmpty())
                                <div class="table-responsive mb-3">
                                    <table class="table table-sm align-middle">
                                        <thead>
                                            <tr><th>Name</th><th>Votes</th><th>Price</th><th>Per vote</th><th></th></tr>
                                        </thead>
                                        <tbody>
                                            @foreach($packages as $package)
                                                <tr>
                                                    <td>{{ $package->name }}</td>
                                                    <td>{{ $package->votes }}</td>
                                                    <td>{{ $package->currency }} {{ number_format((float) $package->price, 0) }}</td>
                                                    <td>{{ $package->currency }} {{ number_format($package->unit_price, 2) }}</td>
                                                    <td class="text-end">
                                                        <form method="POST" action="{{ route('admin.awards.packages.destroy', $package->id) }}"
                                                              onsubmit="return confirm('Remove this bundle?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="btn btn-sm btn-outline-danger" type="submit">Remove</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('admin.awards.packages.store', $category->id) }}" class="row g-2">
                                @csrf
                                <div class="col-md-4">
                                    <input type="text" name="name" class="form-control" placeholder="Bundle name (e.g. 10 votes)" required maxlength="120">
                                </div>
                                <div class="col-md-2">
                                    <input type="number" name="votes" class="form-control" placeholder="Votes" min="1" required>
                                </div>
                                <div class="col-md-3">
                                    <input type="number" name="price" step="0.01" min="0" class="form-control" placeholder="Price" required>
                                </div>
                                <div class="col-md-2">
                                    <input type="number" name="sort_order" min="0" class="form-control" placeholder="Order">
                                </div>
                                <div class="col-md-1">
                                    <button class="btn btn-primary w-100" type="submit">Add</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Recent votes -->
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">Recent votes</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm align-middle">
                                    <thead>
                                        <tr>
                                            <th>Ref</th><th>Nominee</th><th>Votes</th><th>Amount</th>
                                            <th>Method</th><th>Payment</th><th>Referral</th><th>When</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentVotes as $vote)
                                            <tr>
                                                <td class="small font-monospace">{{ $vote->vote_ref }}</td>
                                                <td class="small">{{ $vote->nominee?->name }}</td>
                                                <td class="small">{{ $vote->votes }}</td>
                                                <td class="small">{{ $vote->currency }} {{ number_format((float) $vote->amount, 0) }}</td>
                                                <td class="small text-uppercase">{{ $vote->payment_method }}</td>
                                                <td class="small">
                                                    @if($vote->payment_status === 'paid')
                                                        <span class="badge bg-success">Paid</span>
                                                    @elseif($vote->payment_status === 'failed')
                                                        <span class="badge bg-danger">Failed</span>
                                                    @else
                                                        <span class="badge bg-secondary">Pending</span>
                                                    @endif
                                                </td>
                                                <td class="small font-monospace">
                                                    {{ $vote->referral_code ?: '—' }}
                                                </td>
                                                <td class="small text-muted">{{ $vote->created_at?->format('d M H:i') }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="8" class="text-center text-muted py-3">No votes yet.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- /Page Wrapper -->
@endsection
