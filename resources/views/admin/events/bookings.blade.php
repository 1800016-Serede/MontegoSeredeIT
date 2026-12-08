<?php $page = "admin-events"; $pageTitle = "Event Bookings"; ?>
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
                    <h4 class="mb-0">Event Bookings</h4>
                    <a href="{{ route('admin.events.bookings.export', request()->query()) }}" class="btn btn-sm btn-outline-success">
                        ⬇ Export CSV
                    </a>
                </div>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                @endif

                <!-- Filters -->
                <form method="GET" class="card mb-4">
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-3">
                                <select name="event_id" class="form-select form-select-sm">
                                    <option value="">All Events</option>
                                    @foreach($events as $ev)
                                    <option value="{{ $ev->id }}" {{ request('event_id') == $ev->id ? 'selected' : '' }}>{{ $ev->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select name="status" class="form-select form-select-sm">
                                    <option value="">All Status</option>
                                    @foreach(['pending','confirmed','cancelled','refunded'] as $s)
                                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select name="method" class="form-select form-select-sm">
                                    <option value="">All Methods</option>
                                    @foreach(['mpesa','equity','card'] as $m)
                                    <option value="{{ $m }}" {{ request('method') === $m ? 'selected' : '' }}>{{ strtoupper($m) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="q" class="form-control form-control-sm"
                                       placeholder="Search ref, email, name…" value="{{ request('q') }}">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-sm btn-primary w-100">Filter</button>
                            </div>
                        </div>
                    </div>
                </form>

                <div class="card">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Ref</th>
                                        <th>Event / Tier</th>
                                        <th>Attendee</th>
                                        <th>Qty</th>
                                        <th>Total</th>
                                        <th>Method</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($bookings as $booking)
                                    <tr>
                                        <td><code class="text-warning">{{ $booking->booking_ref }}</code></td>
                                        <td>
                                            <div class="fw-semibold small">{{ $booking->event->name ?? '—' }}</div>
                                            <small class="text-muted">{{ $booking->ticketTier->name ?? '—' }}</small>
                                        </td>
                                        <td>
                                            <div class="small">{{ $booking->full_name }}</div>
                                            <small class="text-muted">{{ $booking->email }}</small>
                                        </td>
                                        <td>{{ $booking->quantity }}</td>
                                        <td class="fw-semibold">{{ $booking->currency }} {{ number_format($booking->total_amount) }}</td>
                                        <td><span class="badge bg-secondary">{{ strtoupper($booking->payment_method ?? '—') }}</span></td>
                                        <td>
                                            <span class="badge bg-{{ $booking->status_badge_class }}">{{ ucfirst($booking->status) }}</span>
                                            @if($booking->ticket_used)
                                            <span class="badge bg-info ms-1">Used</span>
                                            @endif
                                        </td>
                                        <td><small>{{ $booking->created_at->format('d M Y') }}</small></td>
                                        <td>
                                            @if($booking->status === 'confirmed')
                                            <div class="d-flex flex-wrap gap-1">
                                                <a href="{{ route('admin.events.bookings.ticket', $booking) }}"
                                                   class="btn btn-sm btn-outline-secondary">🎫 View</a>
                                                <form method="POST" action="{{ route('admin.events.bookings.resend', $booking) }}"
                                                      id="resend-form-{{ $booking->id }}">
                                                    @csrf
                                                    <button type="button" class="btn btn-sm btn-outline-primary"
                                                            onclick="confirmResend('{{ $booking->id }}', '{{ addslashes($booking->email) }}')">
                                                        ✉ Resend
                                                    </button>
                                                </form>
                                                @if(!$booking->refund_requested)
                                                <form method="POST" action="{{ route('admin.events.bookings.refund', $booking) }}"
                                                      id="refund-form-{{ $booking->id }}">
                                                    @csrf
                                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                                            onclick="confirmAction('refund-form-{{ $booking->id }}', 'Mark as refunded and release capacity for booking {{ $booking->booking_ref }}?')">
                                                        Refund
                                                    </button>
                                                </form>
                                                @else
                                                <span class="text-muted small">Refunded</span>
                                                @endif
                                            </div>
                                            @elseif($booking->status === 'pending')
                                            <form method="POST" action="{{ route('admin.events.bookings.confirm', $booking) }}"
                                                  id="confirm-form-{{ $booking->id }}">
                                                @csrf
                                                <input type="hidden" name="payment_reference" value="MANUAL-{{ strtoupper(substr(md5($booking->booking_ref), 0, 8)) }}">
                                                <button type="button" class="btn btn-sm btn-outline-success"
                                                        onclick="confirmAction('confirm-form-{{ $booking->id }}', 'Manually confirm booking {{ $booking->booking_ref }} and send ticket email?')">
                                                    ✓ Confirm
                                                </button>
                                            </form>
                                            @else
                                            <span class="text-muted small">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="9" class="text-center text-muted py-4">No bookings found.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="mt-3">{{ $bookings->links() }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Inline confirmation modal (replaces browser confirm() dialogs) -->
<div class="modal fade" id="actionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-body text-center py-4 px-4">
                <div style="font-size:2rem;margin-bottom:10px;">&#x26A0;&#xFE0F;</div>
                <p class="mb-0" id="modalMessage" style="font-size:.95rem;color:#333;"></p>
            </div>
            <div class="modal-footer border-0 justify-content-center gap-2 pt-0">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-sm btn-primary" id="modalConfirmBtn">Yes, proceed</button>
            </div>
        </div>
    </div>
</div>

<script>
let _pendingFormId = null;

function confirmResend(bookingId, email) {
    document.getElementById('modalMessage').innerHTML =
        'Resend ticket confirmation email to <strong>' + email + '</strong>?';
    document.getElementById('modalConfirmBtn').className = 'btn btn-sm btn-primary';
    _pendingFormId = 'resend-form-' + bookingId;
    new bootstrap.Modal(document.getElementById('actionModal')).show();
}

function confirmAction(formId, message) {
    document.getElementById('modalMessage').textContent = message;
    document.getElementById('modalConfirmBtn').className = 'btn btn-sm btn-danger';
    _pendingFormId = formId;
    new bootstrap.Modal(document.getElementById('actionModal')).show();
}

document.getElementById('modalConfirmBtn').addEventListener('click', function () {
    if (_pendingFormId) {
        document.getElementById(_pendingFormId).submit();
    }
});
</script>
@endsection
