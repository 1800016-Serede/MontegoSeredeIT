<?php $page="admin-providers";?>
@extends('layout.mainlayout')
@section('content')

    <!-- ========================
        Start Page Content
    ========================= -->

    <!-- Page Wrapper -->
    <div class="content">
        <div class="container">

            <div class="row">

                <!-- Sidebar -->
                <div class="col-xl-3 col-lg-4 theiaStickySidebar">
                    @include('admin-settings-sidebar')
                </div>
                <!-- /Sidebar -->

                <div class="col-xl-9 col-lg-8">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">Add New API Provider</h4>
                            <a href="{{ route('admin.providers.index') }}" class="btn btn-secondary">Back to List</a>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.providers.store') }}" method="POST">
                                @csrf

                                <div class="form-group mb-3">
                                    <label for="name">Provider Name</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="type">Type</label>
                                    <select class="form-control" id="type" name="type" required>
                                        <option value="flights">Flights</option>
                                        <option value="hotels">Hotels</option>
                                        <option value="cars">Cars</option>
                                        <option value="villas">Villas</option>
                                        <option value="tours">Tours</option>
                                        <option value="cruises">Cruises</option>
                                    </select>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="api_key">API Key</label>
                                    <input type="text" class="form-control" id="api_key" name="api_key">
                                </div>

                                <div class="form-group mb-3">
                                    <label for="api_secret">API Secret</label>
                                    <input type="text" class="form-control" id="api_secret" name="api_secret">
                                </div>

                                <div class="form-group mb-3">
                                    <label for="endpoint">API Endpoint</label>
                                    <input type="url" class="form-control" id="endpoint" name="endpoint">
                                </div>

                                <div class="form-group mb-3">
                                    <label for="additional_config">Additional Configuration (JSON)</label>
                                    <textarea class="form-control" id="additional_config" name="additional_config" rows="3" placeholder='{"key": "value"}'></textarea>
                                </div>

                                <div class="form-check mb-3">
                                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" checked>
                                    <label class="form-check-label" for="is_active">Active</label>
                                </div>

                                <button type="submit" class="btn btn-primary">Create Provider</button>
                            </form>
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
