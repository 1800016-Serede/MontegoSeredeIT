<?php $page = "admin-deals"; ?>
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
                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div>
                                    <h4 class="mb-1">Travel Deals</h4>
                                    <p class="text-muted mb-0">Manage the deals shown on the homepage and the public deals pages.</p>
                                </div>
                                <a href="{{ route('admin.deals.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Add Deal
                                </a>
                            </div>

                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            @if(session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body py-3">
                                            <div class="text-muted small text-uppercase">Total deals</div>
                                            <div class="h4 mb-0">{{ number_format($stats['total']) }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body py-3">
                                            <div class="text-muted small text-uppercase">Active</div>
                                            <div class="h4 mb-0">{{ number_format($stats['active']) }}</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body py-3">
                                            <div class="text-muted small text-uppercase">Featured</div>
                                            <div class="h4 mb-0">{{ number_format($stats['featured']) }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-body">
                                    <form method="GET" action="{{ route('admin.deals.index') }}" class="row g-2 mb-3">
                                        <div class="col-md-6">
                                            <input type="text" name="q" value="{{ request('q') }}"
                                                   class="form-control" placeholder="Search destination, country or route">
                                        </div>
                                        <div class="col-md-3">
                                            <select name="status" class="form-select">
                                                <option value="">All statuses</option>
                                                <option value="active" @selected(request('status') === 'active')>Active only</option>
                                                <option value="inactive" @selected(request('status') === 'inactive')>Inactive only</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 d-flex gap-2">
                                            <button type="submit" class="btn btn-outline-primary w-100">Filter</button>
                                            <a href="{{ route('admin.deals.index') }}" class="btn btn-outline-secondary">Reset</a>
                                        </div>
                                    </form>

                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover align-middle">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Destination</th>
                                                    <th>Route</th>
                                                    <th>Price</th>
                                                    <th>Status</th>
                                                    <th>Order</th>
                                                    <th class="text-end">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($deals as $deal)
                                                    <tr>
                                                        <td>{{ $deal->id }}</td>
                                                        <td>
                                                            <strong>{{ $deal->destination }}</strong>
                                                            <div class="text-muted small">{{ $deal->country }}</div>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-light text-dark">{{ $deal->from_code }}</span>
                                                            <i class="fas fa-arrow-right mx-1 text-muted small"></i>
                                                            <span class="badge bg-light text-dark">{{ $deal->to_code }}</span>
                                                        </td>
                                                        <td>{{ $deal->currency }} {{ number_format((float) $deal->price, 2) }}</td>
                                                        <td>
                                                            @if($deal->is_active)
                                                                <span class="badge bg-success">Active</span>
                                                            @else
                                                                <span class="badge bg-secondary">Inactive</span>
                                                            @endif
                                                            @if($deal->is_featured)
                                                                <span class="badge bg-warning text-dark">Featured</span>
                                                            @endif
                                                        </td>
                                                        <td>{{ $deal->display_order }}</td>
                                                        <td class="text-end">
                                                            <a href="{{ route('deals.show', $deal->id) }}" target="_blank"
                                                               class="btn btn-sm btn-outline-secondary" title="View on site">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="{{ route('admin.deals.edit', $deal->id) }}"
                                                               class="btn btn-sm btn-outline-primary" title="Edit">
                                                                <i class="fas fa-pen"></i>
                                                            </a>
                                                            <form method="POST" action="{{ route('admin.deals.destroy', $deal->id) }}"
                                                                  class="d-inline"
                                                                  onsubmit="return confirm('Delete the deal to {{ $deal->destination }}?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="7" class="text-center text-muted py-4">
                                                            No deals match this filter yet.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="mt-3">
                                        {{ $deals->links() }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- /Page Wrapper -->
@endsection
