<?php $page="admin-agents";?>
@extends('layout.mainlayout')

@section('content')
    <!-- ========================
        Start Page Content
    ========================= -->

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
                    <!-- Agent Profile -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h5 class="card-title mb-0">Agent Information</h5>
                                        <a href="{{ route('admin.agents.edit', $agent) }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-edit"></i> Edit Agent
                                        </a>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Full Name:</label>
                                                <p class="mb-0">{{ $agent->name }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Email:</label>
                                                <p class="mb-0">{{ $agent->email }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Phone:</label>
                                                <p class="mb-0">{{ $agent->phone ?? 'Not provided' }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Company:</label>
                                                <p class="mb-0">{{ $agent->company ?? 'Not provided' }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Member Since:</label>
                                                <p class="mb-0">{{ $agent->created_at->format('M d, Y') }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Total Bookings:</label>
                                                <p class="mb-0">{{ $agent->bookings->count() }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Address:</label>
                                                <p class="mb-0">{{ $agent->address ?? 'Not provided' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Bookings -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Recent Bookings</h5>
                                </div>
                                <div class="card-body">
                                    @if($agent->bookings->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Type</th>
                                                    <th>Amount</th>
                                                    <th>Status</th>
                                                    <th>Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($agent->bookings->take(10) as $booking)
                                                <tr>
                                                    <td>#{{ $booking->id }}</td>
                                                    <td>{{ class_basename($booking->bookable_type) }}</td>
                                                    <td>${{ number_format($booking->total_amount ?? 0, 2) }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $booking->status === 'confirmed' ? 'success' : ($booking->status === 'pending' ? 'warning' : 'secondary') }}">
                                                            {{ ucfirst($booking->status ?? 'Unknown') }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $booking->created_at->format('M d, Y') }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    @else
                                    <div class="text-center py-4">
                                        <i class="isax isax-calendar-tick fs-48 text-muted mb-3"></i>
                                        <h6 class="text-muted">No Bookings Yet</h6>
                                        <p class="fs-14 text-muted">This agent hasn't made any bookings yet.</p>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('admin.agents.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Back to Agents
                                </a>
                                <div>
                                    <a href="{{ route('admin.agents.edit', $agent) }}" class="btn btn-primary me-2">
                                        <i class="fas fa-edit"></i> Edit Agent
                                    </a>
                                    <form method="POST" action="{{ route('admin.agents.destroy', $agent) }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this agent?')">
                                            <i class="fas fa-trash"></i> Delete Agent
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->

    <!-- ========================
        End Page Content
    ========================= -->

@endsection
