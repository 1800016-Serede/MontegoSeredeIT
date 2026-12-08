<?php $page="agent-earnings";?>
@extends('layout.mainlayout')

@section('content')

    <!-- Page Wrapper -->
    <div class="content">
        <div class="container">

            <div class="row">

                <!-- Sidebar -->
                @include('layout.partials.agent-sidebar', ['activePage' => 'earnings'])
                <!-- /Sidebar -->

                <div class="col-xl-9 col-lg-8">
                    <!-- Earnings Summary -->
                    <div class="row">
                        <div class="col-xl-3 col-sm-6 d-flex">
                            <div class="card shadow-none flex-fill">
                                <div class="card-body text-center">
                                    <span class="avatar avatar rounded-circle bg-success mb-2">
                                        <i class="isax isax-money-send5 fs-24"></i>
                                    </span>
                                    <p class="mb-1">Total Earnings</p>
                                    <h5 class="mb-2">${{ number_format($totalEarnings, 2) }}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-sm-6 d-flex">
                            <div class="card shadow-none flex-fill">
                                <div class="card-body text-center">
                                    <span class="avatar avatar rounded-circle bg-info mb-2">
                                        <i class="isax isax-calendar-15 fs-24"></i>
                                    </span>
                                    <p class="mb-1">This Month</p>
                                    <h5 class="mb-2">${{ number_format($monthlyEarnings, 2) }}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-sm-6 d-flex">
                            <div class="card shadow-none flex-fill">
                                <div class="card-body text-center">
                                    <span class="avatar avatar rounded-circle bg-warning mb-2">
                                        <i class="isax isax-calendar-tick5 fs-24"></i>
                                    </span>
                                    <p class="mb-1">This Year</p>
                                    <h5 class="mb-2">${{ number_format($yearlyEarnings, 2) }}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-sm-6 d-flex">
                            <div class="card shadow-none flex-fill">
                                <div class="card-body text-center">
                                    <span class="avatar avatar rounded-circle bg-indigo mb-2">
                                        <i class="isax isax-trend-up5 fs-24"></i>
                                    </span>
                                    <p class="mb-1">Average per Booking</p>
                                    <h5 class="mb-2">${{ $totalEarnings > 0 ? number_format($totalEarnings / max($totalBookings, 1), 2) : '0.00' }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Monthly Earnings Chart -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Monthly Earnings ({{ date('Y') }})</h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="earningsChart" width="400" height="200"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Earnings History -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Earnings History</h5>
                                </div>
                                <div class="card-body">
                                    <div class="text-center py-4">
                                        <i class="isax isax-money-send5 fs-48 text-muted mb-3"></i>
                                        <h6 class="text-muted">No Earnings History Available</h6>
                                        <p class="fs-14 text-muted">Your earnings history will appear here once you start receiving commissions.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->

    <!-- ========================
        End Page Content
    ========================= -->

@endsection

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('earningsChart').getContext('2d');

    // Monthly earnings data from PHP
    const monthlyData = @json($monthlyData);

    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Monthly Earnings ($)',
                data: Object.values(monthlyData),
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value, index, values) {
                            return '$' + value.toFixed(2);
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return '$' + context.parsed.y.toFixed(2);
                        }
                    }
                }
            }
        }
    });
});
</script>
