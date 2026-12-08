<?php $page = "my-tickets"; ?>
@extends('layout.mainlayout')

@section('content')
<style>
:root { --gold:#C9A84C; --dark:#0A0A0A; --dark3:#1A1A1A; --dark4:#222; --text:#F5F0E8; --muted:#7A7468; --border:rgba(201,168,76,.18); }
.my-tickets-page { background: var(--dark); min-height: 80vh; padding: 50px 0; }
.page-header { margin-bottom: 36px; }
.page-header h2 { color: var(--text); font-weight: 800; font-size: 1.8rem; }
.page-header p  { color: var(--muted); }

.ticket-card {
    background: var(--dark3);
    border: 1px solid rgba(255,255,255,.07);
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 20px;
    transition: border-color .2s;
}
.ticket-card:hover { border-color: var(--border); }
.ticket-card-body {
    display: flex;
    align-items: stretch;
    gap: 0;
}
.ticket-thumb {
    width: 120px;
    flex-shrink: 0;
    overflow: hidden;
}
.ticket-thumb img { width: 100%; height: 100%; object-fit: cover; }
.ticket-info { flex: 1; padding: 20px 24px; }
.ticket-event-name { font-size: 1rem; font-weight: 700; color: var(--text); margin-bottom: 4px; }
.ticket-meta { font-size: .82rem; color: var(--muted); margin-bottom: 12px; }
.ticket-meta span { margin-right: 14px; }
.ticket-ref {
    font-family: monospace;
    font-size: .85rem;
    color: var(--gold);
    background: rgba(201,168,76,.08);
    border: 1px solid var(--border);
    border-radius: 6px;
    padding: 3px 10px;
    display: inline-block;
    margin-bottom: 10px;
}
.ticket-actions { display: flex; gap: 8px; flex-wrap: wrap; }
.btn-sm-gold {
    background: var(--gold);
    color: #000;
    border: none;
    border-radius: 7px;
    padding: 6px 14px;
    font-size: .78rem;
    font-weight: 700;
    text-decoration: none;
    transition: background .15s;
}
.btn-sm-gold:hover { background: #E8C96A; color: #000; }
.btn-sm-outline {
    background: transparent;
    color: var(--muted);
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 7px;
    padding: 6px 14px;
    font-size: .78rem;
    font-weight: 600;
    cursor: pointer;
    transition: all .15s;
}
.btn-sm-outline:hover { border-color: var(--gold); color: var(--gold); }

.ticket-status {
    padding: 20px;
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    justify-content: space-between;
    border-left: 1px solid rgba(255,255,255,.05);
    min-width: 130px;
}
.status-pill {
    padding: 5px 14px;
    border-radius: 50px;
    font-size: .75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .5px;
}
.status-confirmed { background: rgba(25,135,84,.15); color: #198754; border: 1px solid rgba(25,135,84,.3); }
.status-pending   { background: rgba(255,193,7,.15);  color: #ffc107; border: 1px solid rgba(255,193,7,.3); }
.status-cancelled { background: rgba(108,117,125,.15);color: #6c757d; border: 1px solid rgba(108,117,125,.3); }
.ticket-amount { color: var(--gold); font-weight: 800; font-size: 1rem; }

.empty-state { text-align: center; padding: 80px 20px; color: var(--muted); }
.empty-state i { font-size: 3rem; color: rgba(255,255,255,.1); display: block; margin-bottom: 16px; }

/* Transfer modal */
.modal-dark .modal-content {
    background: var(--dark3);
    border: 1px solid var(--border);
    border-radius: 16px;
    color: var(--text);
}
.modal-dark .modal-header { border-bottom: 1px solid rgba(255,255,255,.07); }
.modal-dark .modal-footer { border-top: 1px solid rgba(255,255,255,.07); }
.modal-dark .btn-close { filter: invert(1); }
</style>

<div class="my-tickets-page">
    <div class="container">
        <div class="page-header">
            <h2>🎟️ My Tickets</h2>
            <p>All your event bookings in one place.</p>
        </div>

        @if(session('success'))
        <div class="alert mb-4" style="background:rgba(25,135,84,.15);border:1px solid rgba(25,135,84,.3);color:#4ade80;border-radius:10px;">
            {{ session('success') }}
        </div>
        @endif

        @if($bookings->isEmpty())
        <div class="empty-state">
            <i class="isax isax-ticket-2"></i>
            <h5 style="color:var(--text)">No tickets yet</h5>
            <p>Browse upcoming events and grab your tickets.</p>
            <a href="{{ route('events.index') }}" class="btn-sm-gold mt-3" style="padding:10px 24px;font-size:.9rem;">
                Browse Events
            </a>
        </div>
        @else

        @foreach($bookings as $booking)
        <div class="ticket-card">
            <div class="ticket-card-body">
                <div class="ticket-thumb">
                    @if($booking->event->thumbnail)
                        <img src="{{ asset('storage/' . $booking->event->thumbnail) }}" alt="{{ $booking->event->name }}">
                    @else
                        <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=200&q=70" alt="Event">
                    @endif
                </div>
                <div class="ticket-info">
                    <div class="ticket-event-name">{{ $booking->event->name }}</div>
                    <div class="ticket-meta">
                        <span>📅 {{ $booking->event->start_date->format('d M Y') }}</span>
                        <span>📍 {{ $booking->event->venue }}</span>
                        <span>🎫 {{ $booking->ticketTier->name }} × {{ $booking->quantity }}</span>
                    </div>
                    <div class="ticket-ref">{{ $booking->booking_ref }}</div>
                    <div class="ticket-actions">
                        @if($booking->status === 'confirmed')
                        <a href="{{ route('events.ticket.download', $booking->booking_ref) }}" class="btn-sm-gold">
                            ⬇ Download PDF
                        </a>
                        <button class="btn-sm-outline" data-bs-toggle="modal"
                                data-bs-target="#transferModal"
                                data-ref="{{ $booking->booking_ref }}">
                            ✉ Transfer
                        </button>
                        @endif
                        <a href="{{ route('events.booking.confirmation', $booking->booking_ref) }}" class="btn-sm-outline">
                            View Details
                        </a>
                    </div>
                </div>
                <div class="ticket-status">
                    <span class="status-pill status-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span>
                    <div class="ticket-amount">{{ $booking->currency }} {{ number_format($booking->total_amount) }}</div>
                </div>
            </div>
        </div>
        @endforeach

        <div class="mt-4">{{ $bookings->links() }}</div>
        @endif
    </div>
</div>

<!-- Transfer Modal -->
<div class="modal fade modal-dark" id="transferModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Transfer Ticket</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="transferForm" method="POST">
                @csrf
                <div class="modal-body">
                    <p style="color:var(--muted);font-size:.9rem;">Enter the email address of the person you want to transfer this ticket to.</p>
                    <label class="form-label" style="color:var(--muted);font-size:.85rem;">Recipient Email</label>
                    <input type="email" name="email" class="form-control" placeholder="recipient@example.com" required
                           style="background:#222;border:1px solid rgba(255,255,255,.1);color:var(--text);border-radius:10px;padding:11px 16px;">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-sm-gold" style="padding:8px 20px;">Transfer Ticket</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('transferModal').addEventListener('show.bs.modal', function (e) {
    const ref  = e.relatedTarget.dataset.ref;
    const form = document.getElementById('transferForm');
    form.action = '/my-tickets/' + ref + '/transfer';
});
</script>
@endsection
