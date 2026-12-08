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
            <h1 class="h3 mb-0">Generic Tickets</h1>
            <p class="text-muted small mt-2">{{ $event->name }} • {{ $event->venue }}</p>
        </div>
        <div class="gap-2 d-flex">
            <a href="{{ route('admin.events.generic-tickets.create', $event) }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i> Generate Ticket
            </a>
            <a href="{{ route('admin.events.generic-tickets.export', $event) }}" class="btn btn-outline-secondary">
                <i class="bi bi-download me-2"></i> Export CSV
            </a>
            <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i> Back to Event
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($tickets->isEmpty())
        <div class="card text-center py-5">
            <div class="card-body">
                <i class="bi bi-ticket text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">No generic tickets generated yet.</p>
                <a href="{{ route('admin.events.generic-tickets.create', $event) }}" class="btn btn-primary btn-sm">
                    Generate First Ticket
                </a>
            </div>
        </div>
    @else
        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 180px;">Ticket Code</th>
                            <th style="width: 150px;">Label</th>
                            <th style="width: 100px;">Tier</th>
                            <th style="width: 150px;">Usage</th>
                            <th style="width: 120px;">Progress</th>
                            <th style="width: 100px;">Status</th>
                            <th style="width: 150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tickets as $ticket)
                            <tr>
                                <td>
                                    <code class="text-primary">{{ $ticket->ticket_code }}</code>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $ticket->label }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark">{{ $ticket->tier->name }}</span>
                                </td>
                                <td>
                                    <strong>{{ $ticket->used_count }}/{{ $ticket->max_uses }}</strong>
                                </td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar {{ $ticket->is_exhausted ? 'bg-danger' : 'bg-success' }}"
                                             role="progressbar"
                                             style="width: {{ $ticket->progress_percentage }}%;"
                                             aria-valuenow="{{ $ticket->used_count }}"
                                             aria-valuemin="0"
                                             aria-valuemax="{{ $ticket->max_uses }}">
                                            {{ round($ticket->progress_percentage) }}%
                                        </div>
                                    </div>
                                </td>
                                <td>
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
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('admin.events.generic-tickets.show', [$event, $ticket]) }}"
                                           class="btn btn-outline-primary"
                                           title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.events.generic-tickets.downloadPdf', [$event, $ticket]) }}"
                                           class="btn btn-outline-info"
                                           title="Download PDF">
                                            <i class="bi bi-download"></i>
                                        </a>
                                        @if (!$ticket->is_active || $ticket->is_exhausted)
                                            <a href="{{ route('admin.events.generic-tickets.edit', [$event, $ticket]) }}"
                                               class="btn btn-outline-warning"
                                               title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endif
                                        <form method="POST"
                                              action="{{ route('admin.events.generic-tickets.destroy', [$event, $ticket]) }}"
                                              style="display: inline;"
                                              onsubmit="return confirm('Delete this ticket?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if ($tickets->hasPages())
            <div class="mt-4">
                {{ $tickets->links() }}
            </div>
        @endif
    @endif
</div>
            </div>
        </div>
    </div>
@endsection
