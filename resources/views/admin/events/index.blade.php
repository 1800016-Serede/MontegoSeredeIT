<?php $page = "admin-events"; $pageTitle = "Events"; ?>
@extends('layout.mainlayout')

@section('content')
<div class="content">
    <div class="container">
        <div class="row">
            <div class="col-xl-3 col-lg-4 theiaStickySidebar">
                @include('admin-settings-sidebar')
            </div>
            <div class="col-xl-9 col-lg-8">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0">Events</h4>
                    <a href="{{ route('admin.events.create') }}" class="btn btn-warning btn-sm fw-bold">
                        + New Event
                    </a>
                </div>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                @endif

                <div class="card">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Event</th>
                                        <th>Category</th>
                                        <th>Date</th>
                                        <th>Tiers</th>
                                        <th>Bookings</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($events as $event)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $event->name }}</div>
                                            <small class="text-muted">{{ $event->venue }}</small>
                                        </td>
                                        <td><span class="badge bg-secondary">{{ ucfirst($event->category) }}</span></td>
                                        <td>{{ $event->start_date->format('d M Y') }}</td>
                                        <td>{{ $event->ticket_tiers_count ?? $event->ticketTiers->count() }}</td>
                                        <td>
                                            <span class="text-success fw-semibold">{{ $event->confirmed_bookings_count ?? 0 }}</span>
                                            / {{ $event->bookings_count ?? 0 }}
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $event->is_active ? 'success' : 'secondary' }}">
                                                {{ $event->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                @if($event->has_awards)
                                                    <a href="{{ route('admin.awards.index', ['event_id' => $event->id]) }}"
                                                       class="btn btn-sm btn-outline-dark" title="Awards &amp; nominees">🏆</a>
                                                @endif
                                                <a href="{{ route('admin.events.tiers', $event) }}" class="btn btn-sm btn-outline-warning" title="Tiers">🎫</a>
                                                <a href="{{ route('admin.events.generic-tickets.create', $event) }}" class="btn btn-sm btn-outline-success" title="Generic Tickets">🎟</a>
                                                <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-sm btn-outline-primary" title="Edit">✏️</a>
                                                <a href="{{ route('events.show', $event) }}" class="btn btn-sm btn-outline-secondary" target="_blank" title="View">👁</a>
                                                <form method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('Delete this event?')">
                                                    @csrf @method('DELETE')
                                                    <button class="btn btn-sm btn-outline-danger" title="Delete">🗑</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="7" class="text-center text-muted py-4">No events yet. <a href="{{ route('admin.events.create') }}">Create one</a>.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="mt-3">{{ $events->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
