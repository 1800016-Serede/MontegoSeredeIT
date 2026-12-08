@extends('layout.mainlayout')

<?php $page = 'admin-events'; $pageTitle = 'Generic Tickets'; ?>

@section('content')
<div class="content">
    <div class="container">
        <div class="row">
            <div class="col-xl-3 col-lg-4 theiaStickySidebar">
                @include('admin-settings-sidebar')
            </div>

            <div class="col-xl-9 col-lg-8"> 
                <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">{{ $ticket->ticket_code }}</h1>
            <p class="text-muted small mt-2">{{ $event->name }} • {{ $ticket->label }}</p>
        </div>
        <div class="gap-2 d-flex">
            <a href="{{ route('admin.events.generic-tickets.downloadPdf', [$event, $ticket]) }}" class="btn btn-info">
                <i class="bi bi-download me-2"></i> Download PDF (1 per page)
            </a>
            <div class="btn-group">
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-printer me-2"></i> Print Options
                </button>
                <ul class="dropdown-menu">
                    <li>
                        <a class="dropdown-item" href="{{ route('admin.events.generic-tickets.downloadMultiPdf', [$event, $ticket]) }}?per_page=2">
                            2 per page
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('admin.events.generic-tickets.downloadMultiPdf', [$event, $ticket]) }}?per_page=4">
                            4 per page
                        </a>
                    </li>
                </ul>
            </div>
            <a href="{{ route('admin.events.generic-tickets.index', $event) }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i> Back
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row mb-4">
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="card-title text-muted mb-3">Usage Statistics</h6>
                    <div class="mb-3">
                        <small class="text-muted">Scanned</small>
                        <div class="h4 mb-0">{{ $ticket->used_count }}<span class="text-muted h6"> / {{ $ticket->max_uses }}</span></div>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Remaining</small>
                        <div class="h4 mb-0">{{ $ticket->remaining }}</div>
                    </div>
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar {{ $ticket->is_exhausted ? 'bg-danger' : 'bg-success' }}"
                             role="progressbar"
                             style="width: {{ $ticket->progress_percentage }}%;">
                            {{ round($ticket->progress_percentage) }}%
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="card-title text-muted mb-3">Ticket Details</h6>
                    <dl class="row mb-0">
                        <dt class="col-sm-6 small">Tier</dt>
                        <dd class="col-sm-6 small"><strong>{{ $ticket->tier->name }}</strong></dd>

                        <dt class="col-sm-6 small">Status</dt>
                        <dd class="col-sm-6 small">
                            @if ($ticket->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">
                                    @if ($ticket->is_exhausted)
                                        Exhausted
                                    @else
                                        Inactive
                                    @endif
                                </span>
                            @endif
                        </dd>

                        <dt class="col-sm-6 small">Created</dt>
                        <dd class="col-sm-6 small">{{ $ticket->created_at->format('M d, Y') }}</dd>

                        <dt class="col-sm-6 small">Last Scan</dt>
                        <dd class="col-sm-6 small">
                            @if ($scanHistory->isNotEmpty())
                                {{ $scanHistory->first()->scanned_at->format('M d, Y H:i') }}
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="card-title text-muted mb-3">Actions</h6>
                    <div class="d-grid gap-2">
                        @if ($ticket->is_active)
                            <form method="POST" action="{{ route('admin.events.generic-tickets.deactivate', [$event, $ticket]) }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-warning btn-sm w-100">
                                    <i class="bi bi-pause-circle me-2"></i> Deactivate
                                </button>
                            </form>
                        @endif

                        @if ($ticket->is_exhausted || !$ticket->is_active)
                            <a href="{{ route('admin.events.generic-tickets.edit', [$event, $ticket]) }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-pencil me-2"></i> Edit Max Uses
                            </a>
                        @endif

                        <form method="POST" action="{{ route('admin.events.generic-tickets.destroy', [$event, $ticket]) }}" onsubmit="return confirm('Delete this ticket?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                <i class="bi bi-trash me-2"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (!empty($ticket->notes))
        <div class="alert alert-info mb-4">
            <strong>Internal Notes:</strong> {{ $ticket->notes }}
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h6 class="mb-0">Scan History</h6>
        </div>
        @if ($scanHistory->isEmpty())
            <div class="card-body text-center text-muted py-5">
                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                <p class="mt-3">No scans recorded yet</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Scanned At</th>
                            <th>Scanned By</th>
                            <th>Location</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($scanHistory as $scan)
                            <tr>
                                <td>
                                    <small>{{ $scan->scanned_at->format('M d, Y · H:i:s') }}</small>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $scan->scanned_by ?? '—' }}</small>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $scan->location ?? '—' }}</small>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
            </div>
        </div>
    </div>
@endsection
