<?php $page = "admin-events"; $pageTitle = "Ticket Preview"; ?>
@extends('layout.mainlayout')

@section('content')
<div class="content">
    <div class="container">
        <div class="row">
            <div class="col-xl-3 col-lg-4 theiaStickySidebar">
                @include('admin-settings-sidebar')
            </div>
            <div class="col-xl-9 col-lg-8">

                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <a href="{{ route('admin.events.bookings') }}" class="text-muted small">← Back to Bookings</a>
                        <h4 class="mb-0 mt-1">Ticket Preview</h4>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.events.bookings.ticket.download', $booking) }}"
                           class="btn btn-sm btn-outline-primary">
                            ⬇ Download PDF
                        </a>
                        <form method="POST" action="{{ route('admin.events.bookings.resend', $booking) }}">
                            @csrf
                            <button type="submit"
                                    class="btn btn-sm btn-success"
                                    onclick="return confirm('Resend ticket email to {{ $booking->email }}?')">
                                ✉ Resend to {{ $booking->email }}
                            </button>
                        </form>
                    </div>
                </div>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                {{-- Ticket card --}}
                <div class="card shadow-sm" style="max-width:640px;margin:0 auto;">
                    <div class="card-header text-white d-flex align-items-center justify-content-between"
                         style="background:#1a1a2e;">
                        <div>
                            <div class="fw-bold fs-5">{{ $booking->event->name }}</div>
                            <small class="opacity-75">
                                {{ $booking->event->start_date->format('D, d M Y · g:i A') }} &nbsp;·&nbsp;
                                {{ $booking->event->venue }}@if($booking->event->city), {{ $booking->event->city }}@endif
                            </small>
                        </div>
                        <span class="badge bg-success fs-6">{{ ucfirst($booking->status) }}</span>
                    </div>

                    <div class="card-body">
                        <div class="row g-3 align-items-start">
                            {{-- QR Code --}}
                            <div class="col-auto text-center" style="width:160px;flex-shrink:0;">
                                @if($qrSvg)
                                    <div style="width:140px;height:140px;border:2px solid #e9ebf0;border-radius:10px;padding:8px;background:#fff;overflow:hidden;">
                                        <div style="width:124px;height:124px;display:block;">
                                            {!! preg_replace('/<svg([^>]*)>/', '<svg$1 width="124" height="124" style="display:block;width:124px;height:124px;">', $qrSvg) !!}
                                        </div>
                                    </div>
                                @else
                                    <div class="text-muted small" style="width:140px;height:140px;display:flex;align-items:center;justify-content:center;border:2px dashed #ccc;border-radius:10px;">
                                        No QR
                                    </div>
                                @endif
                                <div class="mt-1" style="font-size:.7rem;font-family:monospace;color:#666;word-break:break-all;">
                                    {{ $booking->booking_ref }}
                                </div>
                            </div>

                            {{-- Details --}}
                            <div class="col" style="min-width:0;">
                                <table class="table table-sm table-borderless mb-0">
                                    <tr>
                                        <td class="text-muted small fw-semibold" style="width:110px;">Attendee</td>
                                        <td class="small fw-bold">{{ $booking->full_name }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted small fw-semibold">Email</td>
                                        <td class="small">{{ $booking->email }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted small fw-semibold">Phone</td>
                                        <td class="small">{{ $booking->phone }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted small fw-semibold">Tier</td>
                                        <td class="small">{{ $booking->ticketTier->name }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted small fw-semibold">Quantity</td>
                                        <td class="small">{{ $booking->quantity }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted small fw-semibold">Total Paid</td>
                                        <td class="small fw-bold text-success">
                                            {{ $booking->currency }} {{ number_format($booking->total_amount) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted small fw-semibold">Payment Ref</td>
                                        <td class="small" style="font-family:monospace;">{{ $booking->payment_reference ?? '—' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted small fw-semibold">Booked</td>
                                        <td class="small">{{ $booking->created_at->format('d M Y, g:i A') }}</td>
                                    </tr>
                                    @if($booking->ticket_used)
                                    <tr>
                                        <td class="text-muted small fw-semibold">Checked In</td>
                                        <td class="small text-info">{{ $booking->checked_in_at?->format('d M Y, g:i A') }}</td>
                                    </tr>
                                    @endif
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer text-center text-muted small">
                        PDF ticket attached when emailed &nbsp;·&nbsp; QR scanned at gate for check-in
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
