<?php $page = "admin-events"; $pageTitle = "Events Revenue"; ?>
@extends('layout.mainlayout')

@section('content')
<div class="content">
    <div class="container">
        <div class="row">
            <div class="col-xl-3 col-lg-4 theiaStickySidebar">
                @include('admin-settings-sidebar')
            </div>
            <div class="col-xl-9 col-lg-8">
                <h4 class="mb-4">Events Revenue Dashboard</h4>

                <!-- Summary cards -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <div class="text-muted small mb-1">Total Revenue</div>
                                <div class="fw-bold fs-4 text-warning">KES {{ number_format($totalRevenue) }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <div class="text-muted small mb-1">Tickets Sold</div>
                                <div class="fw-bold fs-4 text-success">{{ number_format($totalTickets) }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <div class="text-muted small mb-1">Events</div>
                                <div class="fw-bold fs-4">{{ $byEvent->count() }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Revenue by event -->
                <div class="card mb-4">
                    <div class="card-header fw-semibold">Revenue by Event</div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr><th>Event</th><th>Tickets Sold</th><th>Revenue (KES)</th></tr>
                                </thead>
                                <tbody>
                                    @forelse($byEvent as $row)
                                    <tr>
                                        <td>{{ $row->event->name ?? '—' }}</td>
                                        <td>{{ number_format($row->tickets) }}</td>
                                        <td class="fw-semibold text-warning">{{ number_format($row->revenue) }}</td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="3" class="text-center text-muted py-3">No confirmed bookings yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Revenue by tier -->
                <div class="card">
                    <div class="card-header fw-semibold">Revenue by Ticket Tier</div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr><th>Event</th><th>Tier</th><th>Tickets</th><th>Revenue (KES)</th></tr>
                                </thead>
                                <tbody>
                                    @forelse($byTier as $row)
                                    <tr>
                                        <td>{{ $row->ticketTier->event->name ?? '—' }}</td>
                                        <td>{{ $row->ticketTier->name ?? '—' }}</td>
                                        <td>{{ number_format($row->tickets) }}</td>
                                        <td class="fw-semibold text-warning">{{ number_format($row->revenue) }}</td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="4" class="text-center text-muted py-3">No data.</td></tr>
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
@endsection
