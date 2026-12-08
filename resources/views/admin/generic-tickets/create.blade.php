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
                <div class="col-lg-6">
            <h1 class="h3 mb-4">Generate Generic Ticket</h1>
            <p class="text-muted small mb-4">{{ $event->name }} • {{ $event->venue }}</p>

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.events.generic-tickets.store', $event) }}">
                        @csrf

                        <div class="mb-3">
                            <label for="label" class="form-label">Label <span class="text-danger">*</span></label>
                            <input type="text"
                                   class="form-control @error('label') is-invalid @enderror"
                                   id="label"
                                   name="label"
                                   placeholder="e.g. Sponsor Batch, Walk-in Regular, Press Pass"
                                   value="{{ old('label') }}"
                                   required>
                            @error('label')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Displayed on the ticket — identifies the batch</small>
                        </div>

                        <div class="mb-3">
                            <label for="tier_id" class="form-label">Ticket Tier <span class="text-danger">*</span></label>
                            <select class="form-select @error('tier_id') is-invalid @enderror"
                                    id="tier_id"
                                    name="tier_id"
                                    required>
                                <option value="">— Select a tier —</option>
                                @foreach ($tiers as $tier)
                                    <option value="{{ $tier->id }}" {{ old('tier_id') == $tier->id ? 'selected' : '' }}>
                                        {{ $tier->name }} ({{ $tier->currency }}{{ number_format($tier->price, 2) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('tier_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Entry level for this ticket</small>
                        </div>

                        <div class="mb-3">
                            <label for="max_uses" class="form-label">Max Uses <span class="text-danger">*</span></label>
                            <input type="number"
                                   class="form-control @error('max_uses') is-invalid @enderror"
                                   id="max_uses"
                                   name="max_uses"
                                   placeholder="e.g. 50"
                                   value="{{ old('max_uses') }}"
                                   min="1"
                                   max="100000"
                                   required>
                            @error('max_uses')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Number of people who can use this code</small>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Internal Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror"
                                      id="notes"
                                      name="notes"
                                      rows="3"
                                      placeholder="e.g. Reserved for ACME Corporation sponsors">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Admin notes only, not printed on ticket</small>
                        </div>

                        <div class="d-grid gap-2 d-flex">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-2"></i> Generate & Download
                            </button>
                            <a href="{{ route('admin.events.generic-tickets.index', $event) }}" class="btn btn-outline-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card bg-light border-0">
                <div class="card-body">
                    <h5 class="card-title mb-3">💡 How Generic Tickets Work</h5>
                    <ul class="small">
                        <li><strong>One QR Code, Many Uses:</strong> A single QR code can be scanned multiple times up to your quota.</li>
                        <li><strong>Perfect for:</strong> Sponsor allocations, walk-in sales, staff passes, press passes, printed batch tickets.</li>
                        <li><strong>Auto-Deactivate:</strong> When the quota is reached, the ticket automatically becomes inactive.</li>
                        <li><strong>Unique Code:</strong> Each ticket gets a unique code like <code>MM-GEN-4F9A2B1C</code></li>
                        <li><strong>Audit Trail:</strong> Every scan is logged with timestamp and staff name.</li>
                    </ul>

                    <hr class="my-3">

                    <h6 class="card-subtitle mb-2">Example Use Cases</h6>
                    <ul class="small mb-0">
                        <li>
                            <strong>Sponsor Batch:</strong><br>
                            Create 1 ticket with 50 uses for your ACME sponsor batch. Print 1 QR code, give to sponsor. Any 50 of their guests can scan it.
                        </li>
                        <li>
                            <strong>Walk-in Gate:</strong><br>
                            Create 1 ticket with 200 uses for your walk-in line. Staff at gate scans each person with the same QR until limit reached.
                        </li>
                        <li>
                            <strong>Staff Passes:</strong><br>
                            Create tickets for crew, media, VIPs with custom quotas. Easy to print in bulk.
                        </li>
                    </ul>
                </div>
            </div>
        </div>
</div>
                </div>
        </div>
    </div>
@endsection
