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
                <div class="row">
                    <div class="col-lg-6">
            <h1 class="h3 mb-4">Edit {{ $ticket->ticket_code }}</h1>

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.events.generic-tickets.update', [$event, $ticket]) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Label</label>
                            <input type="text" class="form-control" value="{{ $ticket->label }}" disabled>
                            <small class="form-text text-muted">Cannot be changed</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tier</label>
                            <input type="text" class="form-control" value="{{ $ticket->tier->name }}" disabled>
                            <small class="form-text text-muted">Cannot be changed</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Currently Used</label>
                            <input type="number" class="form-control" value="{{ $ticket->used_count }}" disabled>
                            <small class="form-text text-muted">Cannot be changed</small>
                        </div>

                        <div class="mb-3">
                            <label for="max_uses" class="form-label">New Max Uses <span class="text-danger">*</span></label>
                            <input type="number"
                                   class="form-control @error('max_uses') is-invalid @enderror"
                                   id="max_uses"
                                   name="max_uses"
                                   value="{{ old('max_uses', $ticket->max_uses) }}"
                                   min="{{ $ticket->used_count + 1 }}"
                                   max="100000"
                                   required>
                            @error('max_uses')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                Must be greater than currently used ({{ $ticket->used_count }})
                            </small>
                        </div>

                        <div class="alert alert-info small mb-3">
                            <strong>Note:</strong> Increasing the max_uses will:
                            <ul class="mb-0 mt-2">
                                <li>Allow more scans to go through</li>
                                <li>Re-activate the ticket if it was auto-deactivated</li>
                                <li>Update the remaining count
                            </ul>
                        </div>

                        <div class="d-grid gap-2 d-flex">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-2"></i> Update
                            </button>
                            <a href="{{ route('admin.events.generic-tickets.show', [$event, $ticket]) }}" class="btn btn-outline-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
