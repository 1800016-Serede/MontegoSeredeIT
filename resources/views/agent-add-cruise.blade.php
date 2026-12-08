<?php $page="agent-add-cruise";?>
@extends('layout.mainlayout')

@section('content')

    <!-- Page Wrapper -->
    <div class="content">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                @include('layout.partials.agent-sidebar', ['activePage' => 'add-cruise'])
                <!-- /Sidebar -->

                <div class="col-xl-9 col-lg-8">
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <div class="mb-4">
                                <i class="isax isax-ship fs-64 text-muted"></i>
                            </div>
                            <h4 class="mb-3">Cruise Management Coming Soon</h4>
                            <p class="text-muted mb-4">
                                We're currently working on implementing cruise booking functionality.
                                This feature will be available in a future update.
                            </p>
                            <a href="{{ route('agent.listings') }}" class="btn btn-primary">
                                <i class="isax isax-arrow-left-2 me-2"></i>Back to Listings
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
