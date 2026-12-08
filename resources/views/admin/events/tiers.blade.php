<?php $page = "admin-events"; $pageTitle = "Ticket Tiers"; ?>
@extends('layout.mainlayout')

@section('content')
<div class="content">
    <div class="container">
        <div class="row">
            <div class="col-xl-3 col-lg-4 theiaStickySidebar">
                @include('admin-settings-sidebar')
            </div>
            <div class="col-xl-9 col-lg-8">
                <div class="d-flex align-items-center mb-4 gap-3">
                    <a href="{{ route('admin.events.index') }}" class="btn btn-sm btn-outline-secondary">← Events</a>
                    <h4 class="mb-0">Tiers: {{ $event->name }}</h4>
                </div>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                @endif
                @if($errors->any())
                <div class="alert alert-danger"><ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                @endif

                <!-- Existing tiers -->
                @forelse($event->ticketTiers as $tier)
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="fw-bold mb-1">{{ $tier->name }}
                                    <span class="badge bg-{{ $tier->is_active ? 'success' : 'secondary' }} ms-1">{{ $tier->is_active ? 'Active' : 'Inactive' }}</span>
                                </h6>
                                <div class="text-muted small">
                                    {{ $tier->currency }} {{ number_format($tier->price) }} &nbsp;·&nbsp;
                                    Capacity: {{ $tier->capacity }} &nbsp;·&nbsp;
                                    Sold: {{ $tier->tickets_sold }} &nbsp;·&nbsp;
                                    Remaining: <strong class="{{ $tier->remaining <= 10 ? 'text-warning' : 'text-success' }}">{{ $tier->remaining }}</strong>
                                </div>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse"
                                        data-bs-target="#editTier{{ $tier->id }}">Edit</button>
                                <form method="POST" action="{{ route('admin.events.tiers.destroy', [$event, $tier]) }}"
                                      onsubmit="return confirm('Delete this tier?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </div>
                        </div>

                        <!-- Edit form (collapsed) -->
                        <div class="collapse mt-3" id="editTier{{ $tier->id }}">
                            <form method="POST" action="{{ route('admin.events.tiers.update', [$event, $tier]) }}">
                                @csrf @method('PUT')
                                @include('admin.events._tier-form', ['tier' => $tier])
                                <button type="submit" class="btn btn-warning btn-sm mt-2">Save Tier</button>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <div class="alert alert-info">No tiers yet. Add one below.</div>
                @endforelse

                <!-- Add new tier -->
                <div class="card mt-4">
                    <div class="card-header fw-semibold">Add New Ticket Tier</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.events.tiers.store', $event) }}">
                            @csrf
                            @include('admin.events._tier-form', ['tier' => null])
                            <button type="submit" class="btn btn-warning fw-bold mt-3">Add Tier</button>
                        </form>
                    </div>
                </div>

                <div class="mt-3">
                    <a href="{{ route('admin.events.index') }}" class="btn btn-outline-secondary">← Back to Events</a>
                    <a href="{{ route('events.show', $event) }}" class="btn btn-outline-primary ms-2" target="_blank">Preview Event →</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
